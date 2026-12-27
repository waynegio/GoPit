@extends('layouts.app')

@section('title', 'Admin Overview - GoPit')

@push('styles')
<style>
    .gopit-summary-link {
        display: block;
        height: 100%;
        padding: 1.25rem;
        color: inherit;
        text-decoration: none;
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.85rem;
    }

    .gopit-summary-link:hover,
    .gopit-summary-link:active {
        color: inherit;
        border-color: var(--gopit-ink);
        background-color: var(--gopit-surface);
    }

    .gopit-summary-link:focus-visible {
        outline: 2px solid var(--gopit-red);
        outline-offset: 2px;
    }

    .gopit-summary-link__label {
        color: var(--gopit-muted);
        font-size: 0.84rem;
        font-weight: 600;
    }

    .gopit-summary-link__value {
        color: var(--gopit-ink);
        font-size: 1.75rem;
        font-weight: 800;
        line-height: 1.2;
    }
</style>
@endpush

@section('content')
    <div class="mb-4">
        <h1 class="h3 fw-bold gopit-text-ink mb-1">Admin Overview</h1>
        <p class="small gopit-text-muted mb-0">Current workshop records and links to each administration list.</p>
    </div>

    <div class="row g-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <a class="gopit-summary-link" href="{{ route('admin.mechanics.index') }}">
                <div class="gopit-summary-link__label mb-2">Mechanics</div>
                <div class="gopit-summary-link__value">{{ $mechanicCount }}</div>
                <div class="small gopit-text-muted mt-2">Manage mechanic accounts</div>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <a class="gopit-summary-link" href="{{ route('admin.spareparts.index') }}">
                <div class="gopit-summary-link__label mb-2">Spareparts</div>
                <div class="gopit-summary-link__value">{{ $sparepartCount }}</div>
                <div class="small gopit-text-muted mt-2">Maintain the catalog</div>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <a class="gopit-summary-link" href="{{ route('admin.customers.index') }}">
                <div class="gopit-summary-link__label mb-2">Customers</div>
                <div class="gopit-summary-link__value">{{ $customerCount }}</div>
                <div class="small gopit-text-muted mt-2">View registered customers</div>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <a class="gopit-summary-link" href="{{ route('admin.bookings.index') }}">
                <div class="gopit-summary-link__label mb-2">Bookings</div>
                <div class="gopit-summary-link__value">{{ $bookingCount }}</div>
                <div class="small gopit-text-muted mt-2">Review booking history</div>
            </a>
        </div>
    </div>
@endsection
