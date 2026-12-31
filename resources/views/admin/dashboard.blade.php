@extends('layouts.app')

@section('title', 'Admin Overview - GoPit')

@push('styles')
<style>
    .gopit-admin-hero {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.5rem;
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.85rem;
    }

    .gopit-summary-link {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        padding: 1.25rem;
        color: inherit;
        text-decoration: none;
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.85rem;
        transition: border-color 0.15s ease, background-color 0.15s ease;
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

    .gopit-summary-link__top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }

    .gopit-summary-link__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 0.6rem;
        background-color: var(--gopit-surface);
        border: 1px solid var(--gopit-border);
        color: var(--gopit-ink);
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .gopit-summary-link__icon--accent {
        background-color: #fdecee;
        border-color: #f6c7cc;
        color: var(--gopit-red-dark);
    }

    .gopit-summary-link__label {
        color: var(--gopit-muted);
        font-size: 0.84rem;
        font-weight: 600;
    }

    .gopit-summary-link__value {
        color: var(--gopit-ink);
        font-size: 1.85rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.15;
    }

    .gopit-summary-link__cta {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--gopit-red-dark);
    }

    .gopit-panel {
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.85rem;
        padding: 1.25rem;
        height: 100%;
    }

    .gopit-panel__heading {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--gopit-ink);
    }

    .gopit-status-row + .gopit-status-row {
        margin-top: 1.75rem;
    }

    .gopit-status-bar {
        height: 8px;
        border-radius: 999px;
        background-color: var(--gopit-surface);
        overflow: hidden;
    }

    .gopit-status-bar__fill {
        height: 100%;
        border-radius: 999px;
    }

    .gopit-status-bar__fill--pending { background-color: #6c757d; }
    .gopit-status-bar__fill--confirmed { background-color: #0d6efd; }
    .gopit-status-bar__fill--in_progress { background-color: #d98a00; }
    .gopit-status-bar__fill--completed { background-color: #198754; }

    .gopit-today-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.85rem 1rem;
        border-radius: 0.65rem;
        background-color: var(--gopit-surface);
        border: 1px solid var(--gopit-border);
    }

    .gopit-chip {
        display: inline-flex;
        align-items: center;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.25rem 0.65rem;
        border-radius: 999px;
        white-space: nowrap;
    }

    .gopit-chip--pending {
        background-color: #f4f5f7;
        border: 1px solid #d4d6dc;
        color: #2b2d33;
    }

    .gopit-chip--progress {
        background-color: #fdf2e3;
        border: 1px solid #f3d8a8;
        color: #8a5000;
    }

    .gopit-chip--done {
        background-color: #e7f6ec;
        border: 1px solid #b6e2c5;
        color: #166534;
    }

    .gopit-chip--cancelled {
        background-color: #fdecee;
        border: 1px solid #f6c7cc;
        color: var(--gopit-red-dark);
    }

    .gopit-list-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--gopit-border);
    }

    .gopit-list-row:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .gopit-list-row:first-child {
        padding-top: 0;
    }

    .gopit-plate-tag {
        display: inline-flex;
        align-items: center;
        font-size: 0.76rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        padding: 0.15rem 0.5rem;
        border-radius: 0.35rem;
        background-color: var(--gopit-surface);
        border: 1px solid var(--gopit-border);
        color: var(--gopit-ink);
    }

    .gopit-sec-cta-btn {
        min-height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 1rem;
        background-color: #ffffff;
        border: 1px solid var(--gopit-red);
        border-radius: 0.6rem;
        color: var(--gopit-red-dark);
        font-size: 0.92rem;
        font-weight: 600;
    }

    .gopit-sec-cta-btn:hover,
    .gopit-sec-cta-btn:active {
        background-color: #fdecee;
        border-color: var(--gopit-red-dark);
        color: var(--gopit-red-dark);
    }

    .gopit-sec-cta-btn:focus-visible {
        outline: 2px solid var(--gopit-red);
        outline-offset: 2px;
    }

    .gopit-empty-box {
        background-color: var(--gopit-surface);
        border: 1px dashed var(--gopit-border);
        border-radius: 0.75rem;
        padding: 1.5rem;
        text-align: center;
    }

    @media (min-width: 768px) {
        .gopit-panel,
        .gopit-admin-hero {
            padding: 1.5rem 1.75rem;
        }
    }
</style>
@endpush

@section('content')
    <section class="gopit-admin-hero mb-4" aria-labelledby="admin-overview-heading">
        <div>
            <h1 class="h3 fw-bold gopit-text-ink mb-1" id="admin-overview-heading">Admin Overview</h1>
            <p class="small gopit-text-muted mb-0">Workshop summary across mechanics, spareparts, customers, and service bookings.</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.mechanics.index') }}" class="btn gopit-sec-cta-btn">
                <i class="bi bi-person-plus me-2" aria-hidden="true"></i>Manage Mechanics
            </a>
            <a href="{{ route('admin.spareparts.index') }}" class="btn gopit-cta-btn">
                <i class="bi bi-box-seam me-2" aria-hidden="true"></i>Manage Spareparts
            </a>
        </div>
    </section>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <a class="gopit-summary-link" href="{{ route('admin.mechanics.index') }}" aria-label="Mechanics">
                <div class="gopit-summary-link__top mb-3">
                    <span class="gopit-summary-link__label">Mechanics</span>
                    <span class="gopit-summary-link__icon gopit-summary-link__icon--accent" aria-hidden="true">
                        <i class="bi bi-wrench-adjustable"></i>
                    </span>
                </div>
                <div class="gopit-summary-link__value mb-2">{{ $mechanicCount }}</div>
                <span class="gopit-summary-link__cta">Manage mechanic accounts <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <a class="gopit-summary-link" href="{{ route('admin.spareparts.index') }}" aria-label="Spareparts">
                <div class="gopit-summary-link__top mb-3">
                    <span class="gopit-summary-link__label">Spareparts</span>
                    <span class="gopit-summary-link__icon gopit-summary-link__icon--accent" aria-hidden="true">
                        <i class="bi bi-box-seam"></i>
                    </span>
                </div>
                <div class="gopit-summary-link__value mb-2">{{ $sparepartCount }}</div>
                <span class="gopit-summary-link__cta">Maintain the catalog <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <a class="gopit-summary-link" href="{{ route('admin.customers.index') }}" aria-label="Customers">
                <div class="gopit-summary-link__top mb-3">
                    <span class="gopit-summary-link__label">Customers</span>
                    <span class="gopit-summary-link__icon gopit-summary-link__icon--accent" aria-hidden="true">
                        <i class="bi bi-people"></i>
                    </span>
                </div>
                <div class="gopit-summary-link__value mb-2">{{ $customerCount }}</div>
                <span class="gopit-summary-link__cta">View registered customers <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
            </a>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <a class="gopit-summary-link" href="{{ route('admin.bookings.index') }}" aria-label="Booking history">
                <div class="gopit-summary-link__top mb-3">
                    <span class="gopit-summary-link__label">Bookings</span>
                    <span class="gopit-summary-link__icon gopit-summary-link__icon--accent" aria-hidden="true">
                        <i class="bi bi-calendar2-check"></i>
                    </span>
                </div>
                <div class="gopit-summary-link__value mb-2">{{ $bookingCount }}</div>
                <span class="gopit-summary-link__cta">Review booking history <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
            </a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-5">
            <section class="gopit-panel d-flex flex-column" aria-labelledby="booking-status-heading">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                    <h2 class="gopit-panel__heading mb-0" id="booking-status-heading">Booking Status Breakdown</h2>
                    <a href="{{ route('admin.bookings.index') }}" class="small fw-semibold text-decoration-none gopit-text-ink">
                        View All
                    </a>
                </div>

                <div class="gopit-today-box mb-3">
                    <div>
                        <div class="small fw-semibold gopit-text-ink">Total Bookings Today</div>
                        <div class="small gopit-text-muted">{{ now('Asia/Jakarta')->format('D, d M Y') }}</div>
                    </div>
                    <div class="h4 fw-bold gopit-text-ink mb-0">{{ $todayBookingCount }}</div>
                </div>

                @php
                    $breakdownTotal = array_sum($statusCounts);
                @endphp

                @if ($breakdownTotal === 0)
                    <div class="gopit-empty-box my-auto">
                        <p class="fw-semibold gopit-text-ink mb-1">No bookings yet</p>
                        <p class="small gopit-text-muted mb-0">Status distribution appears here once customers book a service slot.</p>
                    </div>
                @else
                    @php
                        $statusMeta = [
                            'pending' => ['label' => 'Pending', 'class' => 'gopit-status-bar__fill--pending'],
                            'confirmed' => ['label' => 'Confirmed', 'class' => 'gopit-status-bar__fill--confirmed'],
                            'in_progress' => ['label' => 'In Progress', 'class' => 'gopit-status-bar__fill--in_progress'],
                            'completed' => ['label' => 'Completed', 'class' => 'gopit-status-bar__fill--completed'],
                        ];
                    @endphp
                    <div class="my-auto">
                        @foreach ($statusMeta as $key => $meta)
                            @php
                                $count = $statusCounts[$key] ?? 0;
                                $pct = $breakdownTotal > 0 ? round(($count / $breakdownTotal) * 100) : 0;
                            @endphp
                            <div class="gopit-status-row">
                                <div class="d-flex justify-content-between align-items-center small mb-1">
                                    <span class="fw-semibold gopit-text-ink">{{ $meta['label'] }}</span>
                                    <span class="gopit-text-muted">{{ $count }} ({{ $pct }}%)</span>
                                </div>
                                <div class="gopit-status-bar" role="progressbar" aria-label="{{ $meta['label'] }}" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
                                    <div class="gopit-status-bar__fill {{ $meta['class'] }}" style="width: {{ $pct }}%;"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <div class="col-12 col-lg-7">
            <section class="gopit-panel" aria-labelledby="recent-bookings-heading">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                    <h2 class="gopit-panel__heading mb-0" id="recent-bookings-heading">Recent Bookings</h2>
                    <a href="{{ route('admin.bookings.index') }}" class="small fw-semibold text-decoration-none gopit-text-ink">
                        Booking History
                    </a>
                </div>

                @if ($recentBookings->isEmpty())
                    <div class="gopit-empty-box">
                        <p class="fw-semibold gopit-text-ink mb-1">No booking records yet</p>
                        <p class="small gopit-text-muted mb-0">Customer service bookings will be listed here.</p>
                    </div>
                @else
                    <div>
                        @foreach ($recentBookings as $booking)
                            @php
                                $chipClass = match ($booking->status) {
                                    'completed' => 'gopit-chip--done',
                                    'confirmed', 'in_progress' => 'gopit-chip--progress',
                                    'cancelled' => 'gopit-chip--cancelled',
                                    default => 'gopit-chip--pending',
                                };
                            @endphp
                            <div class="gopit-list-row">
                                <div class="min-w-0">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <span class="fw-bold gopit-text-ink">Queue #{{ $booking->queue_number }}</span>
                                        <span class="gopit-plate-tag">{{ $booking->motorcycle?->plate_number ?? '-' }}</span>
                                        <span class="small gopit-text-muted text-truncate">
                                            {{ $booking->motorcycle?->brand }} {{ $booking->motorcycle?->model }}
                                        </span>
                                    </div>
                                    <div class="small gopit-text-muted">
                                        {{ $booking->booking_date?->format('d M Y') }}
                                        · Customer: {{ $booking->motorcycle?->user?->name ?? '-' }}
                                        · Mechanic: {{ $booking->mechanic?->name ?? 'Unassigned' }}
                                    </div>
                                </div>
                                <span class="gopit-chip {{ $chipClass }}">{{ ucwords(str_replace('_', ' ', $booking->status)) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-6">
            <section class="gopit-panel" aria-labelledby="mechanics-workload-heading">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                    <h2 class="gopit-panel__heading mb-0" id="mechanics-workload-heading">Mechanic Workload</h2>
                    <a href="{{ route('admin.mechanics.index') }}" class="small fw-semibold text-decoration-none gopit-text-ink">
                        Open Mechanics
                    </a>
                </div>

                @if ($mechanicsPreview->isEmpty())
                    <div class="gopit-empty-box">
                        <p class="fw-semibold gopit-text-ink mb-1">No mechanics registered</p>
                        <p class="small gopit-text-muted mb-0">Add a mechanic account from the Mechanics page.</p>
                    </div>
                @else
                    <div>
                        @foreach ($mechanicsPreview as $mech)
                            <div class="gopit-list-row">
                                <div class="min-w-0">
                                    <div class="fw-semibold gopit-text-ink text-truncate">{{ $mech->name }}</div>
                                    <div class="small gopit-text-muted text-truncate">{{ $mech->email }}</div>
                                </div>
                                <span class="badge text-bg-light border text-dark text-nowrap">
                                    {{ $mech->assigned_bookings_count }} {{ $mech->assigned_bookings_count === 1 ? 'job' : 'jobs' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <div class="col-12 col-lg-6">
            <section class="gopit-panel" aria-labelledby="top-spareparts-heading">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                    <h2 class="gopit-panel__heading mb-0" id="top-spareparts-heading">Spareparts Catalog Snapshot</h2>
                    <a href="{{ route('admin.spareparts.index') }}" class="small fw-semibold text-decoration-none gopit-text-ink">
                        Open Catalog
                    </a>
                </div>

                @if ($sparepartsPreview->isEmpty())
                    <div class="gopit-empty-box">
                        <p class="fw-semibold gopit-text-ink mb-1">No spareparts in catalog</p>
                        <p class="small gopit-text-muted mb-0">Add spareparts from the Spareparts page.</p>
                    </div>
                @else
                    <div>
                        @foreach ($sparepartsPreview as $part)
                            <div class="gopit-list-row">
                                <div class="min-w-0">
                                    <div class="fw-semibold gopit-text-ink text-truncate">{{ $part->name }}</div>
                                    <div class="small gopit-text-muted">Rp {{ number_format($part->price, 0, ',', '.') }}</div>
                                </div>
                                <span class="badge text-bg-light border text-dark text-nowrap">
                                    {{ $part->booking_spareparts_count }} used
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
