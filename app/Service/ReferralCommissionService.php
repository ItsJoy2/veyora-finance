<?php

namespace App\Service;

use App\Models\Investor;
use App\Models\LevelCommission;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReferralCommissionService
{
    public function __construct(
        protected TransactionService $transactionService
    ) {}

    public function distribute(User $buyer, float $purchaseAmount): void
    {
        $levels = LevelCommission::query()
            ->where('is_active', true)
            ->where('commission', '>', 0)
            ->orderBy('level')
            ->get()
            ->keyBy('level');

        if ($levels->isEmpty()) {
            return;
        }

        $referrerId = $buyer->refer_by;

        $maxLevel = (int) $levels->keys()->max();

        for ($currentLevel = 1; $currentLevel <= $maxLevel; $currentLevel++) {

            if (!$referrerId) {
                break;
            }

            $referrer = User::query()
                ->whereKey($referrerId)
                ->lockForUpdate()
                ->first();

            if (!$referrer) {
                break;
            }

            $levelConfig = $levels->get($currentLevel);

            if ($levelConfig) {

                // Check minimum investment requirement.
                $totalInvestment = Investor::query()
                    ->where('user_id', $referrer->id)
                    ->where('status', 1)
                    ->sum('investment');

                // Check direct referral requirement.
                $directReferralCount = User::query()
                    ->where('refer_by', $referrer->id)
                    ->count();

                $eligible =
                    (float) $totalInvestment >= (float) $levelConfig->min_invest
                    && $directReferralCount >= (int) $levelConfig->direct_referral;

                if ($eligible) {

                    $commission = round(
                        $purchaseAmount
                        * ((float) $levelConfig->commission / 100),
                        8
                    );

                    if ($commission > 0) {

                        $referrer->increment('profit_wallet', $commission);

                        $this->transactionService->addNewTransaction(
                            $referrer->id,
                            $commission,
                            'referral_commission',
                            '+',
                            "Level {$currentLevel} ({$levelConfig->level_name}) referral commission from {$buyer->name}",
                            'Completed',
                            'USDT'
                        );
                    }
                }
            }

            // Next upline.
            $referrerId = $referrer->refer_by;
        }
    }
}