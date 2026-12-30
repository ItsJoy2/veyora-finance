@extends('user.layouts.app')

@section('title', 'My Referrals')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="mb-1">My Referrals</h3>
            <p class="text-secondary mb-0">
                View your referred members.
            </p>
        </div>
    </div>

    {{-- Referral Table --}}
    <div class="card border-0 shadow-sm">

    {{-- Auto Search --}}
    <div class="card-header bg-transparent border-0 p-3">
        <form action="{{ route('user.referrals.index') }}"
            method="GET"
            id="referralSearchForm"
            class="d-flex flex-wrap justify-content-end align-items-center gap-2">

            <div class="col-12 col-md-5 col-lg-4">
                <div class="input-group">
                    <input type="search"
                        name="search"
                        id="referralSearch"
                        class="form-control"
                        value="{{ $search }}"
                        placeholder="Search by name or email..."
                        autocomplete="off">

                    <span class="input-group-text bg-transparent">
                        <i class="bi bi-search"></i>
                    </span>
                </div>
            </div>

            @if ($search)
                <div class="col-auto">
                    <a href="{{ route('user.referrals.index') }}"
                    class="btn btn-soft">
                        <i class="bi bi-x-circle me-1"></i>
                        Clear
                    </a>
                </div>
            @endif
        </form>
    </div>

        {{-- Referral List --}}
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Account Status</th>
                        <th>Joined Date</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($referrals as $referral)
                        <tr>
                            {{-- Serial --}}
                            <td class="ps-3">
                                {{ $referrals->firstItem() + $loop->index }}
                            </td>

                            {{-- Name --}}
                            <td>
                                <span class="fw-semibold">
                                    {{ $referral->name }}
                                </span>
                            </td>

                            {{-- Email --}}
                            <td>
                                {{ $referral->email }}
                            </td>

                            <td>
                                {{ $referral->mobile }}
                            </td>

                            {{-- Status --}}
                            <td>
                                @if ($referral->is_block)
                                    <span class="badge bg-danger-subtle text-danger">
                                        Blocked
                                    </span>
                                @elseif ($referral->is_active)
                                    <span class="badge bg-success-subtle text-success">
                                        Active
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            {{-- Joined Date --}}
                            <td>
                                <span data-local-time="{{ $referral->created_at?->toIso8601String() }}"
                                      data-time-format="date"></span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-people fs-1 text-secondary"></i>

                                <h6 class="mt-3 mb-1">
                                    {{ $search ? 'No matching referrals found' : 'No referrals yet' }}
                                </h6>

                                <p class="text-secondary small mb-0">
                                    {{ $search
                                        ? 'Try searching with another name or email.'
                                        : 'Your referred members will appear here.' }}
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Global Pagination --}}
        @if ($referrals->hasPages() || $referrals->total() > 0)
            <div class="card-footer bg-transparent border-0 py-3">
                @include('user.layouts.components.__paginations', [
                    'paginator' => $referrals,
                ])
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('referralSearch');
        const form = document.getElementById('referralSearchForm');

        if (!input || !form) return;

        let timer;

        input.addEventListener('input', function () {
            clearTimeout(timer);

            timer = setTimeout(function () {
                form.requestSubmit();
            }, 500);
        });
    });
</script>
@endpush
