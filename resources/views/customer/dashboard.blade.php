@extends('layouts.app')

@section('title', 'Dashboard - GoPit')

@push('styles')
<style>
    .gopit-hero-card {
        position: relative;
        overflow: hidden;
        background-color: var(--gopit-ink);
        border: 1px solid var(--gopit-label);
        border-radius: 0.75rem;
        color: #ffffff;
        padding: 1.75rem;
        margin-bottom: 1.75rem;
    }

    .gopit-hero-card::after {
        content: "";
        position: absolute;
        inset: 0;
        background-color: rgba(20, 21, 26, 0.72);
        z-index: 1;
        pointer-events: none;
    }

    .gopit-hero-card__bg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        z-index: 0;
        pointer-events: none;
    }

    .gopit-hero-card__content {
        position: relative;
        z-index: 2;
    }

    .gopit-hero-title {
        font-size: clamp(1.5rem, 2.5vw, 2rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.2;
        color: #ffffff;
    }

    .gopit-hero-copy {
        color: var(--gopit-hero-muted);
        max-width: 36rem;
    }

    .gopit-hero-summary {
        background-color: #1c1e26;
        border: 1px solid var(--gopit-label);
        border-radius: 0.6rem;
        padding: 1.1rem 1.25rem;
    }

    .gopit-hero-summary__row + .gopit-hero-summary__row {
        margin-top: 0.75rem;
        padding-top: 0.75rem;
        border-top: 1px solid var(--gopit-label);
    }

    .gopit-hero-summary__label {
        font-size: 0.85rem;
        color: var(--gopit-hero-muted);
    }

    .gopit-hero-summary__value {
        font-size: 0.95rem;
        font-weight: 700;
        color: #ffffff;
    }

    .gopit-hero-card .gopit-cta-btn:focus-visible {
        outline: 2px solid #ffffff;
        outline-offset: 2px;
    }

    .gopit-section-heading {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--gopit-ink);
    }

    .gopit-vehicle-card {
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-left-width: 4px;
        border-radius: 0.6rem;
        overflow: hidden;
        transition: border-color 0.15s ease;
    }

    .gopit-vehicle-card:hover {
        border-top-color: var(--gopit-ink);
        border-right-color: var(--gopit-ink);
        border-bottom-color: var(--gopit-ink);
    }

    .gopit-vehicle-card--attention {
        border-left-color: var(--gopit-red);
    }

    .gopit-vehicle-card--ready {
        border-left-color: var(--gopit-ink);
    }

    .gopit-vehicle-card--neutral {
        border-left-color: var(--gopit-border);
    }

    .gopit-card-left {
        background-color: var(--gopit-surface);
        padding: 1.35rem 1.5rem;
        border-bottom: 1px solid var(--gopit-border);
    }

    .gopit-card-right {
        padding: 1.35rem 1.5rem;
    }

    .gopit-plate {
        font-size: clamp(1.35rem, 2vw, 1.65rem);
        font-weight: 800;
        letter-spacing: 0.02em;
        line-height: 1.2;
        color: var(--gopit-ink);
    }

    .gopit-plate::after {
        content: "";
        display: block;
        width: 2rem;
        height: 3px;
        background-color: var(--gopit-red);
        margin-top: 0.45rem;
    }

    .gopit-vehicle-type {
        font-size: 0.95rem;
        font-weight: 500;
        color: var(--gopit-muted);
        margin-top: 0.5rem;
    }

    .gopit-vehicle-status {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.8rem;
        font-weight: 700;
        margin-top: 0.65rem;
    }

    .gopit-vehicle-status__dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .gopit-vehicle-status--attention {
        color: var(--gopit-red-dark);
    }

    .gopit-vehicle-status--attention .gopit-vehicle-status__dot {
        background-color: var(--gopit-red);
    }

    .gopit-vehicle-status--ready {
        color: var(--gopit-ink);
    }

    .gopit-vehicle-status--ready .gopit-vehicle-status__dot {
        background-color: var(--gopit-ink);
    }

    .gopit-vehicle-status--neutral {
        color: var(--gopit-muted);
    }

    .gopit-vehicle-status--neutral .gopit-vehicle-status__dot {
        background-color: var(--gopit-muted);
    }

    .gopit-stat-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--gopit-muted);
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 0.2rem;
    }

    .gopit-stat-value {
        font-size: 0.98rem;
        font-weight: 600;
        color: var(--gopit-ink);
    }

    .gopit-empty-state {
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.75rem;
        padding: 3rem 1.5rem;
    }

    .gopit-empty-state__copy {
        max-width: 30rem;
        color: var(--gopit-muted);
    }

    @media (min-width: 768px) {
        .gopit-hero-card {
            padding: 2.25rem;
        }

        .gopit-card-left {
            border-bottom: 0;
            border-right: 1px solid var(--gopit-border);
            padding: 1.5rem 1.75rem;
        }

        .gopit-card-right {
            padding: 1.5rem 1.75rem;
        }
    }
</style>
@endpush

@section('content')
    @php
        $activeBookingsCount = $bookings->whereIn('status', ['pending', 'confirmed', 'in_progress'])->count();
        $nextServiceDates = $motorcycles
            ->map(fn ($m) => $m->latestCompletedBooking?->next_service_date)
            ->filter()
            ->sort();
        $earliestNextService = $nextServiceDates->first();
    @endphp

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show border-0 mb-4" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <section class="gopit-hero-card" aria-labelledby="hero-heading">
        <img
            src="{{ asset('images/cust-hero-header.jpeg') }}"
            alt=""
            width="817"
            height="350"
            fetchpriority="high"
            class="gopit-hero-card__bg"
        >
        <div class="row g-4 align-items-center gopit-hero-card__content">
            <div class="col-12 col-lg-8">
                <h1 class="gopit-hero-title mb-2" id="hero-heading">
                    {{ $motorcycles->isEmpty() ? 'Set up your GoPit garage' : 'Keep every bike ready for the road' }}
                </h1>
                <p class="gopit-hero-copy mb-0">
                    Track service dates, odometer readings, and upcoming maintenance schedules for all your registered vehicles.
                </p>

                @if ($motorcycles->isNotEmpty())
                    <div class="mt-4">
                        <button
                            type="button"
                            class="btn gopit-cta-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#addMotorcycleModal"
                        >
                            Add New Motorcycle
                        </button>
                    </div>
                @endif
            </div>

            <div class="col-12 col-lg-4">
                <div class="gopit-hero-summary">
                    <div class="gopit-hero-summary__row d-flex justify-content-between align-items-center gap-2">
                        <span class="gopit-hero-summary__label">Registered Vehicles</span>
                        <span class="gopit-hero-summary__value">{{ $motorcycles->count() }}</span>
                    </div>
                    <div class="gopit-hero-summary__row d-flex justify-content-between align-items-center gap-2">
                        <span class="gopit-hero-summary__label">Active Bookings</span>
                        <span class="gopit-hero-summary__value">{{ $activeBookingsCount }}</span>
                    </div>
                    <div class="gopit-hero-summary__row d-flex justify-content-between align-items-center gap-2">
                        <span class="gopit-hero-summary__label">Next Service</span>
                        <span class="gopit-hero-summary__value">
                            {{ $earliestNextService ? $earliestNextService->format('d M Y') : 'Not scheduled' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($motorcycles->isEmpty())
        <section class="gopit-empty-state text-center" aria-labelledby="empty-garage-heading">
            <h2 class="h4 fw-bold gopit-text-ink mb-2" id="empty-garage-heading">
                You have not registered a motorcycle yet
            </h2>
            <p class="gopit-empty-state__copy mx-auto mb-4">
                Add your motorcycle first so you can book a workshop slot and track your service records here.
            </p>
            <button
                type="button"
                class="btn gopit-cta-btn"
                data-bs-toggle="modal"
                data-bs-target="#addMotorcycleModal"
            >
                Add New Motorcycle
            </button>
        </section>
    @else
        <section aria-labelledby="registered-vehicles-heading">
            <h2 class="gopit-section-heading mb-3" id="registered-vehicles-heading">Your Motorcycles</h2>

            <div class="d-flex flex-column gap-3">
                @foreach ($motorcycles as $motorcycle)
                    @php
                        $lastService = $motorcycle->latestCompletedBooking;
                        $lastServiceDate = $lastService?->completed_at ?? $lastService?->booking_date;
                        $hasActiveBooking = $bookings
                            ->where('motorcycle_id', $motorcycle->id)
                            ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
                            ->isNotEmpty();
                        $isServiceDue = $lastService?->next_service_date
                            && $lastService->next_service_date->lte(now()->addDays(7));

                        if ($hasActiveBooking) {
                            $cardTone = 'attention';
                            $cardStatusLabel = 'Active Booking';
                        } elseif ($isServiceDue) {
                            $cardTone = 'attention';
                            $cardStatusLabel = $lastService->next_service_date->isPast() ? 'Service Overdue' : 'Service Due Soon';
                        } elseif ($lastService) {
                            $cardTone = 'ready';
                            $cardStatusLabel = 'Service Up to Date';
                        } else {
                            $cardTone = 'neutral';
                            $cardStatusLabel = 'No Service History';
                        }
                    @endphp

                    <article class="gopit-vehicle-card gopit-vehicle-card--{{ $cardTone }}">
                        <div class="row g-0 align-items-stretch">
                            <div class="col-12 col-md-5 gopit-card-left d-flex flex-column justify-content-center">
                                <div class="gopit-plate">{{ $motorcycle->plate_number }}</div>
                                <div class="gopit-vehicle-type">
                                    {{ $motorcycle->brand }} {{ $motorcycle->model }}@if ($motorcycle->year) ({{ $motorcycle->year }})@endif
                                </div>
                                <div class="gopit-vehicle-status gopit-vehicle-status--{{ $cardTone }}">
                                    <span class="gopit-vehicle-status__dot" aria-hidden="true"></span>
                                    <span>{{ $cardStatusLabel }}</span>
                                </div>
                            </div>

                            <div class="col-12 col-md-7 gopit-card-right d-flex align-items-center">
                                <div class="row g-3 w-100">
                                    <div class="col-6">
                                        <div class="gopit-stat-label">Last Service</div>
                                        <div class="gopit-stat-value">
                                            {{ $lastServiceDate ? $lastServiceDate->format('d M Y') : '-' }}
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="gopit-stat-label">Odometer</div>
                                        <div class="gopit-stat-value">
                                            {{ $lastService?->odometer !== null ? number_format($lastService->odometer, 0, ',', '.') . ' km' : '-' }}
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="gopit-stat-label">Next Service</div>
                                        <div class="gopit-stat-value">
                                            {{ $lastService?->next_service_date ? $lastService->next_service_date->format('d M Y') : '-' }}
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="gopit-stat-label">Next Service KM</div>
                                        <div class="gopit-stat-value">
                                            {{ $lastService?->next_service_km !== null ? number_format($lastService->next_service_km, 0, ',', '.') . ' km' : '-' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <div class="modal fade" id="addMotorcycleModal" tabindex="-1" aria-labelledby="addMotorcycleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content gopit-modal-content">
                <div class="modal-header gopit-modal-header">
                    <h2 class="modal-title h5 fw-bold gopit-text-ink" id="addMotorcycleModalLabel">Add New Motorcycle</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('customer.motorcycles.store') }}" method="POST" data-loading-form>
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="plate_number" class="form-label gopit-label">Plate Number</label>
                            <input
                                type="text"
                                id="plate_number"
                                name="plate_number"
                                value="{{ old('plate_number') }}"
                                placeholder="e.g. B 4123 KJP"
                                class="form-control gopit-input @if($errors->addMotorcycle->has('plate_number')) is-invalid @endif"
                                required
                            >
                            @if ($errors->addMotorcycle->has('plate_number'))
                                <div class="invalid-feedback">{{ $errors->addMotorcycle->first('plate_number') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="brand" class="form-label gopit-label">Brand</label>
                            <input
                                type="text"
                                id="brand"
                                name="brand"
                                value="{{ old('brand') }}"
                                placeholder="e.g. Honda"
                                class="form-control gopit-input @if($errors->addMotorcycle->has('brand')) is-invalid @endif"
                                required
                            >
                            @if ($errors->addMotorcycle->has('brand'))
                                <div class="invalid-feedback">{{ $errors->addMotorcycle->first('brand') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="model" class="form-label gopit-label">Model</label>
                            <input
                                type="text"
                                id="model"
                                name="model"
                                value="{{ old('model') }}"
                                placeholder="e.g. Vario 160"
                                class="form-control gopit-input @if($errors->addMotorcycle->has('model')) is-invalid @endif"
                                required
                            >
                            @if ($errors->addMotorcycle->has('model'))
                                <div class="invalid-feedback">{{ $errors->addMotorcycle->first('model') }}</div>
                            @endif
                        </div>

                        <div class="mb-0">
                            <label for="year" class="form-label gopit-label">Year <span class="fw-normal gopit-text-muted">(Optional)</span></label>
                            <input
                                type="number"
                                id="year"
                                name="year"
                                min="1950"
                                max="{{ date('Y') + 1 }}"
                                value="{{ old('year') }}"
                                placeholder="e.g. 2023"
                                class="form-control gopit-input @if($errors->addMotorcycle->has('year')) is-invalid @endif"
                            >
                            @if ($errors->addMotorcycle->has('year'))
                                <div class="invalid-feedback">{{ $errors->addMotorcycle->first('year') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="modal-footer gopit-modal-footer">
                        <button type="button" class="btn gopit-outline-btn" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn gopit-cta-btn" data-loading-label="Saving...">Save Motorcycle</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
@if ($errors->addMotorcycle->any())
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const addMotoModalEl = document.getElementById('addMotorcycleModal');
        if (addMotoModalEl) {
            new bootstrap.Modal(addMotoModalEl).show();
        }
    });
</script>
@endif
@endpush


@push('scripts')
@if ($errors->addMotorcycle->any())
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const addMotoModalEl = document.getElementById('addMotorcycleModal');
        if (addMotoModalEl) {
            new bootstrap.Modal(addMotoModalEl).show();
        }
    });
</script>
@endif
@endpush