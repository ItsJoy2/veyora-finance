<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Investor;
use App\Models\Package;
use App\Models\Transactions;
use App\Models\User;
use App\Service\ReferralCommissionService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class PackageController extends Controller
{
    public function __construct(
        protected ReferralCommissionService $referralCommissionService
    ) {}

    /**
     * Display active investment packages.
     */
    public function index(): View
    {
        $packages = Package::query()
            ->where('active', true)
            ->latest('id')
            ->paginate(12);

        return view('user.pages.packages.index', compact('packages'));
    }

    /**
     * Purchase an investment package.
     */
    public function purchase(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'package_id' => [
                'required',
                'integer',
                'exists:package,id',
            ],
        ]);

        try {
            DB::transaction(function () use ($request, $validated) {

                // Lock buyer to prevent concurrent wallet deductions.
                $user = User::query()
                    ->whereKey($request->user()->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!$user->is_active || $user->is_blocked) {
                    throw ValidationException::withMessages([
                        'package' => 'Your account is not eligible to purchase a package.',
                    ]);
                }

                // Only active packages can be purchased.
                $package = Package::query()
                    ->whereKey($validated['package_id'])
                    ->where('active', true)
                    ->first();

                if (!$package) {
                    throw ValidationException::withMessages([
                        'package' => 'This package is currently unavailable.',
                    ]);
                }

                $investment = (float) $package->price;

                if ($investment <= 0) {
                    throw ValidationException::withMessages([
                        'package' => 'Invalid package investment amount.',
                    ]);
                }

                // Check deposit wallet balance.
                $balance = (float) $user->deposit_wallet;

                if ($balance < $investment) {
                    throw ValidationException::withMessages([
                        'package' => 'Insufficient deposit wallet balance.',
                    ]);
                }

                // Deduct package amount.
                $user->deposit_wallet = $balance - $investment;
                $user->save();

                // Set investment dates.
                $startDate = now();

                $nextRoiDate = $this->getNextRoiDate(
                    $package->return_type,
                    $startDate
                );

                // Create investment record.
                Investor::create([
                    'user_id'       => $user->id,
                    'package_name'  => $package->name,
                    'return_type'   => $package->return_type,
                    'package_id'    => $package->id,
                    'investment'    => $investment,
                    'duration'      => $package->duration,
                    'total_due_day' => $package->duration,
                    'start_date'    => $startDate,
                    'next_cron'     => $nextRoiDate,
                    'last_cron'     => $startDate,
                    'status'        => 1,
                ]);

                // Record package purchase transaction.
                Transactions::create([
                    'transaction_id' => Transactions::generateTransactionId(),
                    'user_id'        => $user->id,
                    'amount'         => $investment,
                    'type'           => '-',
                    'remark'         => 'package_purchased',
                    'details'        => 'Package purchased: ' . $package->name,
                    'status'         => 'Completed',
                    'currency'       => 'USDT',
                    'wallet_type'    => 'deposit',
                ]);

                /*
                 * Direct Referral Bonus.
                 * Percentage comes from referrals_settings.invest_level_1.
                 * Only the buyer's direct referrer receives this bonus.
                 */
                $this->distributeDirectReferralBonus(
                    $user,
                    $investment
                );

                /*
                 * Generation Commission.
                 * Multi-level commission comes separately from level_commissions.
                 */
                $this->referralCommissionService->distribute(
                    $user,
                    $investment
                );
            }, 3);

            return redirect()
                ->route('user.investments.index')
                ->with('success', 'Package purchased successfully.');

        } catch (ValidationException $exception) {
            throw $exception;

        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Unable to purchase package. Please try again.');
        }
    }

    /**
     * Distribute direct referral bonus from referrals_settings.
     */
    private function distributeDirectReferralBonus(
        User $buyer,
        float $purchaseAmount
    ): void {
        // No direct referrer, no referral bonus.
        if (!$buyer->refer_by) {
            return;
        }

        // Get direct referral percentage from settings table.
        $percentage = (float) (
            DB::table('referrals_settings')->value('invest_level_1') ?? 0
        );

        if ($percentage <= 0) {
            return;
        }

        if ($percentage > 100) {
            throw ValidationException::withMessages([
                'package' => 'Invalid direct referral commission setting.',
            ]);
        }

        // Lock direct referrer wallet.
        $referrer = User::query()
            ->whereKey($buyer->refer_by)
            ->lockForUpdate()
            ->first();

        if (!$referrer) {
            return;
        }

        // Calculate referral bonus.
        $commission = round(
            $purchaseAmount * ($percentage / 100),
            8
        );

        if ($commission <= 0) {
            return;
        }

        // Credit direct referrer's profit wallet.
        $referrer->profit_wallet =
            (float) $referrer->profit_wallet + $commission;

        $referrer->save();

        // Record direct referral bonus transaction.
        Transactions::create([
            'transaction_id' => Transactions::generateTransactionId(),
            'user_id'        => $referrer->id,
            'amount'         => $commission,
            'type'           => '+',
            'remark'         => 'referral_commission',
            'details'        => "Referral bonus receved from {$buyer->email}",
            'status'         => 'Completed',
            'currency'       => 'USDT',
            'wallet_type'    => 'profit',
        ]);
    }

    /**
     * Display authenticated user's investment history.
     */
    public function history(Request $request): View
    {
        $investments = Investor::query()
            ->with([
                'package:id,name,interest_rate,return_type',
            ])
            ->where('user_id', $request->user()->id)
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view(
            'user.pages.investments.index',
            compact('investments')
        );
    }

    /**
     * Calculate next ROI date using fixed-day intervals.
     */
    private function getNextRoiDate(
        string $returnType,
        Carbon $startDate
    ): Carbon {
        $days = match ($returnType) {
            'daily'   => 1,
            'weekly'  => 7,
            'monthly' => 30,
            'yearly'  => 365,

            default => throw ValidationException::withMessages([
                'package' => 'Invalid package return type.',
            ]),
        };

        return $startDate->copy()->addDays($days);
    }
}
