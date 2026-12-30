@extends('user.layouts.app')

@section('title', 'My Investments')

@section('content')
<div class="container-fluid">

    {{-- PAGE HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="mb-1">My Investments</h3>
            <p class="text-secondary mb-0">
                Track your purchased investment packages.
            </p>
        </div>

        <a href="{{ route('user.packages.index') }}" class="btn btn-gold">
            <i class="bi bi-plus-lg me-1"></i>
            Buy Package
        </a>
    </div>

    {{-- INVESTMENT HISTORY --}}
    <div class="card border-0 shadow-sm">

        {{-- TABLE HEADER --}}
        <div class="card-header bg-transparent border-0 py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="mb-0">Investment History</h5>
            </div>
        </div>

        {{-- TABLE --}}
        <div class="table-responsive">
            <table class="table align-middle mb-0">

                <thead>
                    <tr>
                        <th>Package</th>
                        <th>Investment</th>
                        <th>ROI Rate</th>
                        <th>Return Type</th>
                        <th>ROI</th>
                        <th>Start Date</th>
                        <th >Next ROI</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($investments as $investment)
                        @php
                            $rate = (float) ($investment->package?->interest_rate ?? 0);
                            $amount = (float) $investment->investment;
                            $dailyRoi = $amount * $rate / 100;
                        @endphp

                        <tr>
                            {{-- PACKAGE --}}
                            <td class="text-nowrap">
                                <div class="fw-semibold">
                                    {{ $investment->package_name }}
                                </div>
                            </td>

                            {{-- INVESTMENT --}}
                            <td class="text-nowrap">
                                <span class="fw-semibold">
                                    {{ number_format($amount, 2) }}
                                </span>
                                <small class="text-secondary">USDT</small>
                            </td>

                            {{-- ROI RATE --}}
                            <td class="text-nowrap">
                                {{ number_format($rate, 2) }}%
                            </td>

                            <td class="text-nowarp text-capitalize">{{ $investment->return_type }}</td>
                            {{-- DAILY ROI --}}
                            <td class="text-nowrap">
                                <span class="fw-semibold">
                                    {{ number_format($dailyRoi, 4) }}
                                </span>
                                <small class="text-secondary">USDT</small>
                            </td>

                            {{-- START DATE --}}
                            <td class="text-nowrap">
                                @if ($investment->start_date)
                                    <span 
                                        data-local-time="{{ \Illuminate\Support\Carbon::parse($investment->start_date)->toIso8601String() }}"
                                        data-time-format="date">
                                    </span>
                                @else
                                    <span class="text-secondary">—</span>
                                @endif
                            </td>

                            {{-- NEXT ROI --}}
                            <td class="text-nowrap">
                                @if ($investment->next_cron)
                                    <span
                                        data-local-time="{{ \Illuminate\Support\Carbon::parse($investment->next_cron)->toIso8601String() }}"
                                        data-time-format="date">
                                    </span>
                                @else
                                    <span class="text-secondary">—</span>
                                @endif
                            </td>

                            {{-- STATUS --}}
                            <td class="text-nowrap">
                                @if ((int) $investment->status === 1)
                                    <span class="badge bg-success">
                                        Running
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Cancelled
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="text-secondary">
                                    <i class="bi bi-wallet2 fs-2 d-block mb-2"></i>
                                    No investment history found.
                                </div>

                                <a href="{{ route('user.packages.index') }}"
                                   class="btn btn-sm btn-gold mt-3">
                                    Buy Your First Package
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- BOTTOM PAGINATION --}}
        @if ($investments->hasPages())
            <div class="card-footer bg-transparent border-0 py-3">
                <div class="d-flex justify-content-end">
                    @include('user.layouts.components.__paginations', [ 'paginator' => $investments,])
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
