
@extends('user.layouts.app')

@section('title', 'Investment Packages')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="mb-1">Investment Packages</h3>
            <p class="text-secondary mb-0">Choose a package to start investing.</p>
        </div>

        <a href="{{ route('user.investments.index') }}" class="btn btn-outline-gold">
            <i class="bi bi-graph-up me-1"></i> My Investments
        </a>
    </div>

    <div class="row g-4">
        @forelse ($packages as $package)
            <div class="col-md-6 col-xl-4">
                <div class="card h-100 border shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="mb-3 text-center">{{ $package->name }}</h5>

                        <h2 class="fw-bold mb-3 text-center">
                            {{ number_format((float) $package->price, 2) }}
                            <small class="fs-6 text-secondary">USDT</small>
                        </h2>

                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-secondary">ROI Rate</span>
                            <strong>{{ $package->interest_rate }}%</strong>
                        </div>

                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-secondary">Duration</span>
                            <strong>{{ $package->duration }} days</strong>
                        </div>

                        <div class="d-flex justify-content-between py-2">
                            <span class="text-secondary">Return Type</span>
                            <strong>{{ ucfirst($package->return_type) }}</strong>
                        </div>

                        <form action="{{ route('user.packages.purchase') }}"
                            method="POST"
                            class="mt-4"
                            data-confirm="Are you sure you want to purchase this package? The amount will be deducted from your Deposit Wallet."
                            data-confirm-title="Confirm package purchase"
                            data-confirm-button="Purchase now"
                            data-confirm-variant="success">
                            @csrf
                            <input type="hidden" name="package_id" value="{{ $package->id }}">

                            <button type="submit" class="btn btn-gold w-100">
                                Purchase Package
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-box-seam fs-1 text-secondary"></i>
                        <h5 class="mt-3">No packages available</h5>
                        <p class="text-secondary mb-0">Please check back later.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    {{-- <div class="mt-4">
        {{ $packages->links() }}
    </div> --}}
</div>
@endsection
