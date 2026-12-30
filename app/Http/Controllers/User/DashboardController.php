<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Investor;
use App\Models\Transactions;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $transactions = Transactions::query()
            ->where('user_id', $user->id);

        $successfulStatuses = ['Paid', 'Completed'];

        // Current wallet balances
        $depositWallet = (float) $user->deposit_wallet;
        $profitWallet = (float) $user->profit_wallet;

        $totalDeposit = (clone $transactions)
            ->where('remark', 'deposit')
            ->whereIn('status', $successfulStatuses)
            ->sum('amount');

        $totalWithdraw = (clone $transactions)
            ->where('remark', 'withdrawal')
            ->whereIn('status', $successfulStatuses)
            ->sum('amount');

        $totalInvestment = (clone $transactions)
            ->where('remark', 'package_purchased')
            ->whereIn('status', $successfulStatuses)
            ->sum('amount');

        $totalProfit = (clone $transactions)
            ->whereIn('remark', [
                'referral_commission',
                'interest',
                'generation_income',
            ])
            ->whereIn('status', $successfulStatuses)
            ->sum('amount');

        $pendingWithdraw = (clone $transactions)
            ->where('remark', 'withdrawal')
            ->where('status', 'Pending')
            ->sum('amount');

        $investmentPackageCount = Investor::query()
            ->where('user_id', $user->id)
            ->count();

        $recentTransactions = (clone $transactions)
            ->latest('id')
            ->limit(10)
            ->get();

        return view('user.pages.dashboard', compact(
            'user',
            'depositWallet',
            'profitWallet',
            'totalDeposit',
            'totalWithdraw',
            'totalInvestment',
            'totalProfit',
            'pendingWithdraw',
            'investmentPackageCount',
            'recentTransactions'
        ));
    }
}