
@extends('user.layouts.app')

@section('title', 'Transactions')

@section('content')

@php
    $totals = $totals ?? [
        'deposits' => 0,
        'withdrawals' => 0,
        'profit' => 0,
        'investments' => 0,
    ];

    $formatAmount = fn ($amount) => '$' . number_format((float) $amount, 2);

    $typeMap = [
        'deposit' => 'Deposit',
        'deposit_request' => 'Deposit',
        'withdraw' => 'Withdraw',
        'withdrawal' => 'Withdraw',
        'referral_commission' => 'Profit',
        'roi' => 'Profit',
        'profit' => 'Profit',
        'interest' => 'Profit',
        'package_purchased' => 'Investment',
        'package_cancelled' => 'Investment',
        'transfer' => 'Transfer',
    ];

    $statusClasses = [
        'completed' => 'st-info',
        'pending' => 'st-warning',
        'rejected' => 'st-danger',
        'active' => 'st-success',
        'failed' => 'st-danger',
        'cancelled' => 'st-danger',
    ];
@endphp

{{-- PAGE HEADER --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h2 mb-1">Transactions</h1>
        <p class="text-secondary mb-0">
            View your complete transaction history.
        </p>
    </div>
</div>

{{-- SUMMARY --}}
{{-- <div class="row g-3 mb-3">

    <div class="col-6 col-xl-3">
        <div class="card lift h-100">
            <div class="card-body">
                <div class="text-secondary">Deposits</div>
                <strong class="num fs-4">
                    {{ $formatAmount($totals['deposits']) }}
                </strong>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card lift h-100">
            <div class="card-body">
                <div class="text-secondary">Withdrawals</div>
                <strong class="num fs-4">
                    {{ $formatAmount($totals['withdrawals']) }}
                </strong>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card lift h-100">
            <div class="card-body">
                <div class="text-secondary">Profit</div>
                <strong class="num fs-4">
                    {{ $formatAmount($totals['profit']) }}
                </strong>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="card lift h-100">
            <div class="card-body">
                <div class="text-secondary">Investments</div>
                <strong class="num fs-4">
                    {{ $formatAmount($totals['investments']) }}
                </strong>
            </div>
        </div>
    </div>

</div> --}}

{{-- FILTERS --}}
<div class="card mb-3">
    <div class="card-body">

        <form method="GET"
              action="{{ route('user.transactions.index') }}"
              class="v-form row g-3 align-items-end">
<div class="col-6 col-md-6"></div><div class="col-6 col-md-6"></div>
            <div class="col-12 col-md-6 col-xl">
                <label class="form-label" for="keyword">Search</label>
                <input type="search"
                       class="form-control"
                       id="keyword"
                       name="keyword"
                       value="{{ request('keyword') }}"
                       placeholder="Reference or details">
            </div>

            {{-- <div class="col-6 col-md-3 col-xl">
                <label class="form-label" for="from">From</label>
                <input type="date"
                       class="form-control"
                       id="from"
                       name="from"
                       value="{{ request('from') }}">
            </div>

            <div class="col-6 col-md-3 col-xl">
                <label class="form-label" for="to">To</label>
                <input type="date"
                       class="form-control"
                       id="to"
                       name="to"
                       value="{{ request('to') }}">
            </div> --}}

            <div class="col-6 col-md-3 col-xl">
                <label class="form-label" for="type">Type</label>
                <select class="form-select" id="type" name="type">
                    <option value="">All</option>
                    <option value="deposit" @selected(request('type') === 'deposit')>
                        Deposit
                    </option>
                    <option value="withdrawal" @selected(request('type') === 'withdrawal')>
                        Withdraw
                    </option>
                    <option value="profit" @selected(request('type') === 'profit')>
                        Profit
                    </option>
                    <option value="investment" @selected(request('type') === 'investment')>
                        Investment
                    </option>
                    <option value="transfer" @selected(request('type') === 'transfer')>
                        Transfer
                    </option>
                </select>
            </div>

            <div class="col-6 col-md-3 col-xl">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All</option>

                    @foreach (['Completed', 'Pending', 'Rejected', 'Active'] as $status)
                        <option value="{{ $status }}"
                            @selected(request('status') === $status)>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-xl-auto d-flex gap-2">
                <button type="submit" class="btn btn-gold flex-grow-1">
                    <i class="bi bi-funnel me-1"></i>
                    Filter
                </button>

                <a href="{{ route('user.transactions.index') }}"
                   class="btn btn-soft flex-grow-1">
                    Clear
                </a>
            </div>

        </form>

    </div>
</div>

{{-- TRANSACTION HISTORY --}}
<div class="card">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle nowrap w-100">

                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Type</th>
                        <th>Wallet</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transactions as $transaction)

                        @php
                            $remark = strtolower($transaction->remark ?? '');

                            $transactionType = $typeMap[$remark]
                                ?? ucfirst(str_replace('_', ' ', $remark));

                            $status = ucfirst(strtolower($transaction->status ?? 'Pending'));

                            $statusClass = $statusClasses[strtolower($status)]
                                ?? 'st-warning';

                            $walletLabel = match ($transaction->wallet_type ?? '') {
                                'deposit' => 'Deposit Wallet',
                                'profit' => 'Profit Wallet',
                                default => '—',
                            };

                            $isCredit = $transaction->type === '+';
                        @endphp

                        <tr>
                            <td>
                                <span class="num fw-semibold">
                                    {{ $transaction->transaction_id ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <div class="fw-medium">
                                    {{ $transactionType }}
                                </div>

                                {{-- @if ($transaction->details)
                                    <div class="text-secondary small">
                                        {{ \Illuminate\Support\Str::limit($transaction->details, 55) }}
                                    </div>
                                @endif --}}
                            </td>

                            <td>{{ $walletLabel }}</td>

                            <td class="text-nowrap">
                                <span class="num fw-semibold {{ $isCredit ? 'text-success' : 'text-danger' }}">
                                    {{ $isCredit ? '+' : '-' }}{{ number_format((float) $transaction->amount, 2) }}
                                </span>

                                <small class="text-secondary">
                                    {{ $transaction->currency ?? 'USDT' }}
                                </small>
                            </td>

                            <td class="text-nowrap">
                                <span data-local-time="{{ $transaction->created_at?->toIso8601String() }}" data-time-format="date"></span>

                                <div class="text-secondary small">
                                    <span data-local-time="{{ $transaction->created_at?->toIso8601String() }}" data-time-format="time"></span>
                                </div>
                            </td>

                            <td>
                                <span class="st {{ $statusClass }}">
                                    {{ $status }}
                                </span>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-receipt fs-1 text-secondary d-block mb-2"></i>

                                <h6 class="mb-1">No transactions found</h6>

                                <p class="text-secondary mb-0">
                                    Your transaction history will appear here.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION NAVIGATION --}}
        @if ($transactions->hasPages())
            <div class="d-flex justify-content-end mt-3">
                @include('user.layouts.components.__paginations', [
                'paginator' => $transactions,
            ])
            </div>
        @endif

    </div>
</div>

@endsection
