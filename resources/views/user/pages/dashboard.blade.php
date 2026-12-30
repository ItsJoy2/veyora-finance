@extends('user.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="h2 mb-3">Dashboard overview</h1>

    {{-- Dashboard Statistics --}}
    <div class="row g-3 mb-4">

        {{-- Deposit Wallet --}}
        <div class="col-6 col-xl-3">
            <div class="card lift kpi h-100">
                <div class="card-body d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <p class="text-secondary mb-2">Deposit Wallet</p>
                        <strong class="num">
                            {{ number_format($depositWallet, 2) }}
                        </strong>
                        <small class="text-secondary">USDT</small>
                    </div>
                    <i class="bi bi-wallet2 fs-2 text-primary"></i>
                </div>
            </div>
        </div>

        {{-- Profit Wallet --}}
        <div class="col-6 col-xl-3">
            <div class="card lift kpi h-100">
                <div class="card-body d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <p class="text-secondary mb-2">Profit Wallet</p>
                        <strong class="num">
                            {{ number_format($profitWallet, 2) }}
                        </strong>
                        <small class="text-secondary">USDT</small>
                    </div>
                    <i class="bi bi-cash-stack fs-2 text-success"></i>
                </div>
            </div>
        </div>

        {{-- Total Deposit --}}
        <div class="col-6 col-xl-3">
            <div class="card lift kpi h-100">
                <div class="card-body d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <p class="text-secondary mb-2">Total Deposit</p>
                        <strong class="num">
                            {{ number_format((float) $totalDeposit, 2) }}
                        </strong>
                        <small class="text-secondary">USDT</small>
                    </div>
                    <i class="bi bi-box-arrow-in-down fs-2 text-success"></i>
                </div>
            </div>
        </div>

        {{-- Total Withdraw --}}
        <div class="col-6 col-xl-3">
            <div class="card lift kpi h-100">
                <div class="card-body d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <p class="text-secondary mb-2">Total Withdraw</p>
                        <strong class="num">
                            {{ number_format((float) $totalWithdraw, 2) }}
                        </strong>
                        <small class="text-secondary">USDT</small>
                    </div>
                    <i class="bi bi-box-arrow-up fs-2 text-danger"></i>
                </div>
            </div>
        </div>

        {{-- Total Investment --}}
        <div class="col-6 col-xl-3">
            <div class="card lift kpi h-100">
                <div class="card-body d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <p class="text-secondary mb-2">Total Investment</p>
                        <strong class="num">
                            {{ number_format((float) $totalInvestment, 2) }}
                        </strong>
                        <small class="text-secondary">USDT</small>
                    </div>
                    <i class="bi bi-graph-up-arrow fs-2 text-primary"></i>
                </div>
            </div>
        </div>

        {{-- Total Profit --}}
        <div class="col-6 col-xl-3">
            <div class="card lift kpi h-100">
                <div class="card-body d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <p class="text-secondary mb-2">Total Profit</p>
                        <strong class="num">
                            {{ number_format((float) $totalProfit, 2) }}
                        </strong>
                        <small class="text-secondary">USDT</small>
                    </div>
                    <i class="bi bi-currency-exchange fs-2 text-success"></i>
                </div>
            </div>
        </div>

        {{-- Investment Packages --}}
        <div class="col-6 col-xl-3">
            <div class="card lift kpi h-100">
                <div class="card-body d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <p class="text-secondary mb-2">Investment Packages</p>
                        <strong class="num">
                            {{ number_format($investmentPackageCount) }}
                        </strong>
                    </div>
                    <i class="bi bi-layers fs-2 text-info"></i>
                </div>
            </div>
        </div>

        {{-- Pending Withdraw --}}
        <div class="col-6 col-xl-3">
            <div class="card lift kpi h-100">
                <div class="card-body d-flex justify-content-between align-items-center gap-2">
                    <div>
                        <p class="text-secondary mb-2">Pending Withdraw</p>
                        <strong class="num">
                            {{ number_format((float) $pendingWithdraw, 2) }}
                        </strong>
                        <small class="text-secondary">USDT</small>
                    </div>
                    <i class="bi bi-hourglass-split fs-2 text-warning"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Recent Transactions --}}
    <div class="card mb-3">
        <div class="card-body">
            <h2 class="h4 mb-3">Recent Transactions</h2>

            <div class="table-responsive">
                <table class="table table-hover align-middle nowrap w-100">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Transaction Type</th>
                            <th>Wallet</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($recentTransactions as $transaction)
                            <tr>
                                <td>
                                    <span class="fw-semibold">
                                        {{ $transaction->transaction_id }}
                                    </span>
                                </td>

                                <td>
                                    {{ ucwords(str_replace('_', ' ', $transaction->remark)) }}
                                </td>

                                <td>{{ ucfirst($transaction->wallet_type) }}</td>

                                <td class="text-nowrap">
                                    <span class="{{ $transaction->type === '+' ? 'text-success' : 'text-danger' }}">
                                        {{ $transaction->type }}
                                        {{ number_format((float) $transaction->amount, 2) }}
                                    </span>
                                    <small class="text-secondary">
                                        {{ $transaction->currency }}
                                    </small>
                                </td>

                                <td class="text-nowrap">
                                    <span data-local-time="{{ $transaction->created_at?->toIso8601String() }}"
                                          data-time-format="date"></span>
                                </td>

                                <td>
                                    @switch($transaction->status)
                                        @case('Completed')
                                        @case('Paid')
                                            <span class="st st-success">{{ $transaction->status }}</span>
                                            @break

                                        @case('Pending')
                                            <span class="st st-warning">{{ $transaction->status }}</span>
                                            @break

                                        @case('Rejected')
                                            <span class="st st-danger">{{ $transaction->status }}</span>
                                            @break

                                        @default
                                            <span class="st st-info">{{ $transaction->status }}</span>
                                    @endswitch
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-receipt fs-1 text-secondary"></i>
                                    <h6 class="mt-3 mb-1">No transactions found</h6>
                                    <p class="text-secondary small mb-0">
                                        Your recent transactions will appear here.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection