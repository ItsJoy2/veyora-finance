
<?php

namespace App\Console\Commands;

use App\Models\Investor;
use App\Models\Transactions;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class ProcessInvestmentRoi extends Command
{
    protected $signature = 'investments:process-roi';

    protected $description = 'Process due investment ROI bonuses';

    private int $processed = 0;
    private int $completed = 0;
    private int $failed = 0;

    public function handle(): int
    {
        Investor::query()
            ->where('status', 1)
            ->whereNotNull('next_cron')
            ->where('next_cron', '<=', now())
            ->select('id')
            ->chunkById(100, function ($investments) {
                foreach ($investments as $item) {
                    try {
                        $result = $this->processInvestment($item->id);

                        $this->processed += $result['processed'];

                        if ($result['completed']) {
                            $this->completed++;
                        }
                    } catch (Throwable $exception) {
                        $this->failed++;

                        report($exception);

                        $this->error(
                            "Investment #{$item->id}: {$exception->getMessage()}"
                        );
                    }
                }
            });

        $this->info('ROI processing completed.');
        $this->info("Successful payouts: {$this->processed}");
        $this->info("Completed investments: {$this->completed}");
        $this->info("Failed investments: {$this->failed}");

        return self::SUCCESS;
    }

    private function processInvestment(int $investmentId): array
    {
        return DB::transaction(function () use ($investmentId) {
            $investment = Investor::query()
                ->whereKey($investmentId)
                ->lockForUpdate()
                ->first();

            if (
                !$investment ||
                (int) $investment->status !== 1 ||
                !$investment->next_cron
            ) {
                return [
                    'processed' => 0,
                    'completed' => false,
                ];
            }

            $interval = $this->getIntervalDays(
                $investment->return_type
            );

            if ($interval <= 0) {
                throw new RuntimeException('Invalid return type.');
            }

            $startDate = Carbon::parse($investment->start_date);
            $endDate = $startDate->copy()->addDays(
                (int) $investment->duration
            );

            $now = now();

            $nextCron = Carbon::parse($investment->next_cron);

            if ($nextCron->gt($now)) {
                return [
                    'processed' => 0,
                    'completed' => false,
                ];
            }

            // Stop investment if duration has already expired.
            if ($nextCron->gt($endDate)) {
                $investment->update([
                    'status' => 0,
                ]);

                return [
                    'processed' => 0,
                    'completed' => true,
                ];
            }

            $user = User::query()
                ->whereKey($investment->user_id)
                ->lockForUpdate()
                ->first();

            if (!$user) {
                $investment->update([
                    'status' => 0,
                ]);

                return [
                    'processed' => 0,
                    'completed' => true,
                ];
            }

            $package = $investment->package;

            if (!$package) {
                $investment->update([
                    'status' => 0,
                ]);

                return [
                    'processed' => 0,
                    'completed' => true,
                ];
            }

            $roi = round(
                ((float) $investment->investment *
                    (float) $package->interest_rate) / 100,
                8
            );

            if ($roi <= 0) {
                throw new RuntimeException('Invalid ROI amount.');
            }

            $lastCron = $investment->last_cron
                ? Carbon::parse($investment->last_cron)
                : null;

            $received = (int) $investment->total_receive;
            $receivedDays = (int) $investment->total_receive_day;

            $processed = 0;

            // Process every due ROI cycle within investment duration.
            while (
                $nextCron->lte($now) &&
                $nextCron->lte($endDate)
            ) {
                $received++;

                // Credit profit wallet.
                $user->profit_wallet = round(
                    (float) $user->profit_wallet + $roi,
                    8
                );

                $user->save();

                // Save ROI transaction.
                Transactions::create([
                    'transaction_id' => Transactions::generateTransactionId(),
                    'user_id' => $user->id,
                    'amount' => $roi,
                    'wallet_type' => 'profit',
                    'type' => '+',
                    'remark' => 'interest',
                    'details' => 'ROI bonus for package: '
                        . $investment->package_name
                        . ' | Investment ID: '
                        . $investment->id
                        . ' | ROI number: '
                        . $received,
                    'status' => 'Completed',
                    'currency' => 'USDT',
                ]);

                $receivedDays += $interval;

                $lastCron = $nextCron->copy();

                // Calculate next ROI date based on return type.
                $nextCron = $nextCron->copy()->addDays($interval);

                $processed++;
            }

            $investment->total_receive = $received;
            $investment->total_receive_day = $receivedDays;
            $investment->last_cron = $lastCron;
            $investment->next_cron = $nextCron;

            // Complete only when investment duration has expired
            // and there is no remaining scheduled ROI date.
            $isCompleted = $now->gte($endDate)
                && $nextCron->gt($endDate);

            if ($isCompleted) {
                $investment->status = 0;
            }

            $investment->save();

            return [
                'processed' => $processed,
                'completed' => $isCompleted,
            ];
        }, 3);
    }

    /**
     * Get ROI interval in fixed days.
     */
    private function getIntervalDays(string $returnType): int
    {
        return match (strtolower($returnType)) {
            'daily' => 1,
            'weekly' => 7,
            'monthly' => 30,
            'yearly' => 365,
            default => 0,
        };
    }
}
