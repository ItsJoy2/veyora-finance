<?php

namespace App\Console\Commands;

use App\Models\Investor;
use App\Models\Transactions;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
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
                        $this->processInvestment($item->id);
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

    private function processInvestment(int $investmentId): void
    {
        DB::transaction(function () use ($investmentId) {

            $investment = Investor::query()
                ->whereKey($investmentId)
                ->lockForUpdate()
                ->first();

            if (
                !$investment ||
                (int) $investment->status !== 1 ||
                !$investment->next_cron ||
                $investment->next_cron->gt(now())
            ) {
                return;
            }

            $interval = $this->getIntervalDays(
                $investment->return_type
            );

            if ($interval === 0) {
                throw new \RuntimeException('Invalid return type.');
            }

            $duration = (int) $investment->duration;
            $received = (int) $investment->total_receive;
            $receivedDays = (int) $investment->total_receive_day;

            if ($duration <= 0 || $receivedDays >= $duration) {
                $investment->update(['status' => 0]);
                $this->completed++;

                return;
            }

            // Check whether another complete ROI cycle fits.
            if (($duration - $receivedDays) < $interval) {
                $investment->update(['status' => 0]);
                $this->completed++;

                return;
            }

            $user = User::query()
                ->whereKey($investment->user_id)
                ->lockForUpdate()
                ->first();

            if (!$user) {
                $investment->update(['status' => 0]);
                $this->completed++;

                return;
            }

            $package = $investment->package;

            if (!$package) {
                $investment->update(['status' => 0]);
                $this->completed++;

                return;
            }

            $amount = (float) $investment->investment;
            $rate = (float) $package->interest_rate;

            $roi = round(($amount * $rate) / 100, 8);

            if ($roi <= 0) {
                throw new \RuntimeException('Invalid ROI amount.');
            }

            $nextCron = Carbon::parse($investment->next_cron);
            $lastCron = $investment->last_cron
                ? Carbon::parse($investment->last_cron)
                : null;

            // Process all due and eligible ROI cycles.
            while ($nextCron->lte(now())) {

                $remainingDays = $duration - $receivedDays;

                // Do not pay for an incomplete final cycle.
                if ($remainingDays < $interval) {
                    break;
                }

                // Credit user's profit wallet.
                $user->profit_wallet = round(
                    (float) $user->profit_wallet + $roi,
                    8
                );

                $user->save();

                // Create transaction history.
                Transactions::create([
                    'transaction_id' => Transactions::generateTransactionId(),
                    'user_id' => $user->id,
                    'amount' => $roi,
                    'wallet_type' => 'profit_wallet',
                    'type' => '+',
                    'remark' => 'interest',
                    'details' => 'ROI bonus for package: '
                        . $investment->package_name
                        . ' | Investment ID: '
                        . $investment->id
                        . ' | ROI number: '
                        . ($received + 1),
                    'status' => 'Completed',
                    'currency' => 'USDT',
                ]);

                // Update received counters.
                $received++;
                $receivedDays += $interval;

                $lastCron = $nextCron->copy();

                // Set next ROI date.
                $nextCron = $this->getNextCron(
                    $nextCron,
                    $investment->return_type
                );

                $this->processed++;
            }

            $investment->total_receive = $received;
            $investment->total_receive_day = $receivedDays;
            $investment->last_cron = $lastCron;

            // Stop investment if another complete cycle is not possible.
            if (($duration - $receivedDays) < $interval) {
                $investment->status = 0;
                $this->completed++;
            } else {
                $investment->next_cron = $nextCron;
            }

            $investment->save();

        }, 3);
    }

    /**
     * Get fixed ROI interval in days.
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

    /**
     * Calculate next ROI date using fixed day intervals.
     */
    private function getNextCron(
        Carbon $date,
        string $returnType
    ): Carbon {
        $interval = $this->getIntervalDays($returnType);

        if ($interval === 0) {
            throw new \RuntimeException('Invalid return type.');
        }

        return $date->copy()->addDays($interval);
    }
}