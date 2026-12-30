<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transactions;
use App\Models\TransferSetting;
use App\Models\User;
use App\Models\withdraw_settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    private const WALLETS = [
        'deposit_wallet',
        'profit_wallet',
    ];

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'keyword' => ['nullable', 'string', 'max:60'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'type' => [
                'nullable',
                Rule::in([
                    'deposit',
                    'withdrawal',
                    'profit',
                    'investment',
                    'transfer',
                ]),
            ],
            'status' => [
                'nullable',
                Rule::in(['Completed', 'Pending', 'Rejected', 'Active']),
            ],
            'per_page' => ['nullable', 'integer', 'in:10,15,25,50,100'],
        ]);

        $userId = $request->user()->id;

        $query = Transactions::query()
            ->where('user_id', $userId);

        if (!empty($validated['keyword'])) {
            $query->where(function ($builder) use ($validated) {
                $keyword = $validated['keyword'];

                $builder->where('remark', 'like', "%{$keyword}%")
                    ->orWhere('transaction_id', 'like', "%{$keyword}%")
                    ->orWhere('details', 'like', "%{$keyword}%");
            });
        }

        if (!empty($validated['from'])) {
            $query->whereDate('created_at', '>=', $validated['from']);
        }

        if (!empty($validated['to'])) {
            $query->whereDate('created_at', '<=', $validated['to']);
        }

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        $remarkGroups = [
            'deposit' => ['deposit', 'deposit_request'],
            'withdrawal' => ['withdrawal', 'withdraw'],
            'profit' => [
                'referral_commission',
                'roi',
                'profit',
                'interest',
            ],
            'investment' => ['package_purchased', 'package_cancelled'],
            'transfer' => ['transfer'],
        ];

        if (!empty($validated['type'])) {
            $query->whereIn(
                'remark',
                $remarkGroups[$validated['type']]
            );
        }

        $perPage = (int) ($validated['per_page'] ?? 15);

        $transactions = (clone $query)
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        // User-specific completed transaction summaries.
        $completed = Transactions::query()
            ->where('user_id', $userId)
            ->where('status', 'Completed');

        $totals = [
            'deposits' => (clone $completed)
                ->whereIn('remark', $remarkGroups['deposit'])
                ->sum('amount'),

            'withdrawals' => (clone $completed)
                ->whereIn('remark', $remarkGroups['withdrawal'])
                ->sum('amount'),

            'profit' => (clone $completed)
                ->whereIn('remark', $remarkGroups['profit'])
                ->sum('amount'),

            'investments' => (clone $completed)
                ->where('remark', 'package_purchased')
                ->sum('amount'),
        ];

        return view('user.pages.transactions.index', compact(
            'transactions',
            'totals'
        ));
    }

    public function transfer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'decimal:0,8', 'gt:0'],
            'wallet_type' => [
                'required',
                Rule::in(self::WALLETS),
            ],
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        try {
            DB::transaction(function () use ($request, $validated) {
                $sender = User::query()
                    ->lockForUpdate()
                    ->findOrFail($request->user()->id);

                $receiver = User::query()
                    ->where('email', $validated['email'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($sender->id === $receiver->id) {
                    throw new \DomainException(
                        'You cannot transfer funds to yourself.'
                    );
                }

                if ($sender->is_block || $receiver->is_block) {
                    throw new \DomainException(
                        'Transfer is not allowed for blocked accounts.'
                    );
                }

                $setting = TransferSetting::query()->first();

                if (!$setting || !$setting->status) {
                    throw new \DomainException(
                        'Wallet transfer is currently disabled.'
                    );
                }

                $amount = (float) $validated['amount'];
                $wallet = $validated['wallet_type'];

                if ($amount < (float) $setting->min_transfer) {
                    throw new \DomainException(
                        "Minimum transfer amount is {$setting->min_transfer}."
                    );
                }

                if ($amount > (float) $setting->max_transfer) {
                    throw new \DomainException(
                        "Maximum transfer amount is {$setting->max_transfer}."
                    );
                }

                if ((float) $sender->{$wallet} < $amount) {
                    throw new \DomainException(
                        'Insufficient balance in the selected wallet.'
                    );
                }

                $sender->decrement($wallet, $amount);
                $receiver->increment($wallet, $amount);

                Transactions::create([
                    'transaction_id' => Transactions::generateTransactionId(),
                    'user_id'        => $sender->id,
                    'amount'         => $amount,
                    'wallet_type'    => $wallet,
                    'type'           => '-',
                    'status'         => 'Completed',
                    'remark'         => 'transfer',
                    'details'        => "Transfer to {$receiver->email}",
                    'currency'       => 'USDT',
                    'wallet_type'    => 'deposit',
                ]);

                Transactions::create([
                    'transaction_id' => Transactions::generateTransactionId(),
                    'user_id'        => $receiver->id,
                    'amount'         => $amount,
                    'wallet_type'    => $wallet,
                    'type'           => '+',
                    'status'         => 'Completed',
                    'remark'         => 'transfer',
                    'details'        => "Received from {$sender->email}",
                    'currency'       => 'USDT',
                    'wallet_type'    => 'deposit',
                ]);
            });

            return back()->with('success', 'Wallet transfer completed successfully.');

        } catch (\DomainException $exception) {
            return back()->withInput()->with('error', $exception->getMessage());

        } catch (\Throwable $exception) {
            report($exception);

            return back()->with('error', 'Transfer failed. Please try again.');
        }
    }

    public function withdraw(Request $request): RedirectResponse
    {
        $settings = withdraw_settings::query()->first();

        if (!$settings) {
            return back()->with('error', 'Withdrawal settings are not configured.');
        }

        if (!$settings->status) {
            return back()->with('error', 'Withdrawals are temporarily disabled.');
        }

        $validated = $request->validate([
            'amount' => [
                'required',
                'numeric',
                'decimal:0,8',
                'min:' . $settings->min_withdraw,
                'max:' . $settings->max_withdraw,
            ],
            'wallet' => ['required', 'string', 'min:10', 'max:70'],
            'wallet_type' => [
                'required',
                Rule::in(self::WALLETS),
            ],
        ]);

        try {
            DB::transaction(function () use ($request, $validated, $settings) {
                $user = User::query()
                    ->lockForUpdate()
                    ->findOrFail($request->user()->id);

                if ($user->is_block) {
                    throw new \DomainException(
                        'Withdrawal is not allowed for your account.'
                    );
                }

                $amount = (float) $validated['amount'];
                $charge = (float) $settings->charge;
                $fee = round($amount * $charge / 100, 8);
                $totalAmount = round($amount + $fee, 8);

                $walletType = $validated['wallet_type'];

                if ((float) $user->{$walletType} < $totalAmount) {
                    throw new \DomainException(
                        'Insufficient balance in the selected wallet.'
                    );
                }

                // Reserve amount while withdrawal is pending.
                $user->decrement($walletType, $totalAmount);

                Transactions::create([
                    'transaction_id' => Transactions::generateTransactionId(),
                    'user_id'        => $user->id,
                    'amount'         => $totalAmount,
                    'wallet_type'    => $walletType,
                    'type'           => '-',
                    'status'         => 'Pending',
                    'remark'         => 'withdrawal',
                    'details'        => sprintf(
                        'Withdrawal request. Amount: %s, Fee: %s, Address: %s',
                        $amount,
                        $fee,
                        $validated['wallet']
                    ),
                    'currency'       => 'USDT',
                ]);
            });

            return back()->with(
                'success',
                'Withdrawal request submitted successfully. It is pending admin approval.'
            );

        } catch (\DomainException $exception) {
            return back()->withInput()->with('error', $exception->getMessage());

        } catch (\Throwable $exception) {
            report($exception);

            return back()->with('error', 'Unable to submit withdrawal request.');
        }
    }
}