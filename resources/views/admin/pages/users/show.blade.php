@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="mb-1">User Details</h4>
            <p class="text-muted mb-0">Manage user information, wallets and team statistics.</p>
        </div>

        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Back to Users
        </a>
    </div>

    <div class="row g-4">

        {{-- User Information --}}
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-transparent py-3">
                    <h5 class="mb-0">User Information</h5>
                </div>

                <div class="card-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <small class="text-muted d-block">User ID</small>
                            <strong>#{{ $user->id }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Full Name</small>
                            <strong>{{ $user->name }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Email Address</small>
                            <strong>{{ $user->email }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Mobile Number</small>
                            <strong>{{ $user->mobile ?: 'N/A' }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Account Status</small>
                            <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-danger' }}">
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">Block Status</small>
                            <span class="badge {{ $user->is_block ? 'bg-danger' : 'bg-success' }}">
                                {{ $user->is_block ? 'Blocked' : 'Unblocked' }}
                            </span>
                        </div>

                    </div>
                </div>

                <div class="card-footer bg-transparent d-flex flex-wrap gap-2 py-3">
                    <button type="button"
                            class="btn btn-primary btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#editUserModal">
                        <i class="fas fa-edit me-1"></i> Edit User
                    </button>

                    <form action="{{ route('admin.users.toggleBlock', $user->id) }}"
                          method="POST"
                          class="js-submit-guard">
                        @csrf

                        <button type="submit" class="btn btn-warning btn-sm">
                            <i class="fas {{ $user->is_block ? 'fa-unlock' : 'fa-ban' }} me-1"></i>
                            {{ $user->is_block ? 'Unblock User' : 'Block User' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Wallet Overview --}}
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-transparent py-3">
                    <h5 class="mb-0">Wallet Overview</h5>
                </div>

                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                        <div>
                            <small class="text-muted d-block">Deposit Wallet</small>
                            <strong class="fs-5">
                                {{ number_format((float) $user->deposit_wallet, 2) }}
                            </strong>
                        </div>
                        <i class="fas fa-wallet fs-3 text-primary"></i>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted d-block">Profit Wallet</small>
                            <strong class="fs-5">
                                {{ number_format((float) $user->profit_wallet, 2) }}
                            </strong>
                        </div>
                        <i class="fas fa-chart-line fs-3 text-success"></i>
                    </div>
                </div>

                <div class="card-footer bg-transparent py-3">
                    <button type="button"
                            class="btn btn-success btn-sm w-100"
                            data-bs-toggle="modal"
                            data-bs-target="#walletModal">
                        <i class="fas fa-sliders-h me-1"></i> Manage Wallets
                    </button>
                </div>
            </div>
        </div>

        {{-- Team Statistics --}}
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-transparent py-3">
                    <h5 class="mb-0">Team Statistics</h5>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Level</th>
                                    <th>Total Users</th>
                                    <th>Total Investment</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($teamData as $level => $data)
                                    <tr>
                                        <td class="ps-3">
                                            <span class="badge bg-primary">
                                                {{ $level }}
                                            </span>
                                        </td>
                                        <td>{{ number_format($data['total']) }}</td>
                                        <td>{{ number_format((float) $data['totalInvestment'], 2) }} USDT</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">
                                            No team statistics available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Modals --}}
@include('admin.pages.users.partials.wallet-modal')
@include('admin.pages.users.partials.edit-user-modal')

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-submit-guard').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }

            form.dataset.submitting = 'true';

            const button = form.querySelector('button[type="submit"]');

            if (button) {
                button.disabled = true;
                button.innerHTML = `
                    <span class="spinner-border spinner-border-sm me-1"
                          role="status" aria-hidden="true"></span>
                    Processing...
                `;
            }
        });
    });
});
</script>
@endpush
