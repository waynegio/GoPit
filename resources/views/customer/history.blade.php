@extends('layouts.app')

@section('title', 'Service History - GoPit')

@push('styles')
<style>
    .gopit-panel {
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.85rem;
        padding: 1.5rem;
    }

    .gopit-stat-card {
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.85rem;
        padding: 1.1rem 1.25rem;
        height: 100%;
    }

    .gopit-stat-card__label {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--gopit-muted);
    }

    .gopit-stat-card__value {
        font-size: 1.55rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--gopit-ink);
        line-height: 1.2;
    }

    .gopit-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .gopit-filter-link {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        min-height: 44px;
        padding: 0.45rem 0.9rem;
        border-radius: 0.55rem;
        border: 1px solid var(--gopit-border);
        background-color: #ffffff;
        color: var(--gopit-ink);
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
    }

    .gopit-filter-link:hover {
        background-color: var(--gopit-surface);
        color: var(--gopit-ink);
    }

    .gopit-filter-link--active {
        background-color: var(--gopit-ink);
        border-color: var(--gopit-ink);
        color: #ffffff;
    }

    .gopit-filter-link--active:hover {
        background-color: var(--gopit-ink);
        color: #ffffff;
    }

    .gopit-filter-link:focus-visible {
        outline: 2px solid var(--gopit-red);
        outline-offset: 2px;
    }

    .gopit-plate-tag {
        display: inline-flex;
        align-items: center;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        padding: 0.2rem 0.55rem;
        border-radius: 0.4rem;
        background-color: var(--gopit-surface);
        border: 1px solid var(--gopit-border);
        color: var(--gopit-ink);
    }

    .gopit-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.25rem 0.65rem;
        border-radius: 999px;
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

    .gopit-detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 1rem;
        padding: 1rem;
        border-radius: 0.65rem;
        background-color: var(--gopit-surface);
        border: 1px solid var(--gopit-border);
    }

    .gopit-detail-label {
        font-size: 0.76rem;
        font-weight: 600;
        color: var(--gopit-muted);
        margin-bottom: 0.2rem;
    }

    .gopit-detail-value {
        font-size: 0.92rem;
        color: var(--gopit-ink);
        overflow-wrap: anywhere;
    }

    .gopit-parts-table {
        width: 100%;
        border-collapse: collapse;
    }

    .gopit-parts-table th {
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--gopit-muted);
        text-align: left;
        padding: 0.6rem 0.75rem;
        border-bottom: 1px solid var(--gopit-border);
        white-space: nowrap;
    }

    .gopit-parts-table td {
        font-size: 0.9rem;
        color: var(--gopit-ink);
        padding: 0.7rem 0.75rem;
        border-bottom: 1px solid var(--gopit-border);
        vertical-align: top;
    }

    .gopit-parts-table tfoot td {
        font-weight: 700;
        background-color: var(--gopit-surface);
        border-bottom: 0;
    }

    .gopit-empty-box {
        background-color: var(--gopit-surface);
        border: 1px dashed var(--gopit-border);
        border-radius: 0.75rem;
        padding: 1.5rem;
        text-align: center;
    }

    .gopit-record-card {
        scroll-margin-top: 1.5rem;
    }

    .gopit-reminder {
        background-color: #fdecee;
        border: 1px solid #f6c7cc;
        border-radius: 0.6rem;
        padding: 0.7rem 0.95rem;
        color: var(--gopit-red-dark);
        font-size: 0.88rem;
    }

    .gopit-log-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .gopit-log-item {
        font-size: 0.8rem;
        color: var(--gopit-muted);
        background-color: var(--gopit-surface);
        border: 1px solid var(--gopit-border);
        border-radius: 0.45rem;
        padding: 0.3rem 0.65rem;
    }

    @media (min-width: 768px) {
        .gopit-panel {
            padding: 1.75rem;
        }
    }
</style>
@endpush

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <a href="{{ route('customer.dashboard', $selectedMotorcycle ? ['motorcycle' => $selectedMotorcycle->id] : []) }}" class="btn gopit-outline-btn mb-3">
                <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Back to Dashboard
            </a>
            <h1 class="h3 fw-bold gopit-text-ink mb-1">Service History</h1>
            <p class="small gopit-text-muted mb-0">
                Complete service records, mechanic notes, odometer readings, and spareparts used for your motorcycles.
            </p>
        </div>

        @if ($motorcycles->isNotEmpty())
            <button
                type="button"
                class="btn gopit-cta-btn"
                data-bs-toggle="modal"
                data-bs-target="#bookServiceModal"
            >
                Book Service Slot
            </button>
        @endif
    </div>

    @if ($motorcycles->isEmpty())
        <section class="gopit-panel">
            <div class="gopit-empty-box">
                <h2 class="h5 fw-bold gopit-text-ink mb-2">No motorcycles registered yet</h2>
                <p class="small gopit-text-muted mb-3">
                    Add your motorcycle from the dashboard first so your service history can be tracked here.
                </p>
                <a href="{{ route('customer.dashboard') }}" class="btn gopit-cta-btn">Go to Dashboard</a>
            </div>
        </section>
    @else
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4">
                <div class="gopit-stat-card">
                    <div class="gopit-stat-card__label mb-1">Matching Services</div>
                    <div class="gopit-stat-card__value">{{ $bookings->count() }}</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="gopit-stat-card">
                    <div class="gopit-stat-card__label mb-1">Completed Services</div>
                    <div class="gopit-stat-card__value">{{ $bookings->where('status', 'completed')->count() }}</div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="gopit-stat-card">
                    <div class="gopit-stat-card__label mb-1">Total Spareparts Cost</div>
                    <div class="gopit-stat-card__value">Rp {{ number_format($totalPartsCost, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <section class="gopit-panel mb-4" aria-label="Filter service history">
            <div class="mb-3">
                <div class="small fw-semibold gopit-text-muted mb-2">Motorcycle</div>
                <nav class="gopit-filter-bar" aria-label="Filter by motorcycle">
                    <a
                        href="{{ route('customer.history', array_filter(['status' => $statusFilter === 'all' ? null : $statusFilter])) }}"
                        class="gopit-filter-link {{ !$selectedMotorcycle ? 'gopit-filter-link--active' : '' }}"
                    >
                        All Motorcycles
                    </a>
                    @foreach ($motorcycles as $bike)
                        <a
                            href="{{ route('customer.history', array_filter(['motorcycle' => $bike->id, 'status' => $statusFilter === 'all' ? null : $statusFilter])) }}"
                            class="gopit-filter-link {{ $selectedMotorcycle?->id === $bike->id ? 'gopit-filter-link--active' : '' }}"
                        >
                            <span>{{ $bike->brand }} {{ $bike->model }}</span>
                            <span>({{ $bike->plate_number }})</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div>
                <div class="small fw-semibold gopit-text-muted mb-2">Status</div>
                <nav class="gopit-filter-bar" aria-label="Filter by booking status">
                    @foreach ([
                        'all' => 'All',
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'in_progress' => 'In Progress',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ] as $key => $label)
                        <a
                            href="{{ route('customer.history', array_filter(['motorcycle' => $selectedMotorcycle?->id, 'status' => $key === 'all' ? null : $key])) }}"
                            class="gopit-filter-link {{ $statusFilter === $key ? 'gopit-filter-link--active' : '' }}"
                        >
                            <span>{{ $label }}</span>
                            <span>({{ $statusCounts[$key] }})</span>
                        </a>
                    @endforeach
                </nav>
            </div>
        </section>

        @if ($bookings->isEmpty())
            <section class="gopit-panel">
                <div class="gopit-empty-box">
                    <h2 class="h5 fw-bold gopit-text-ink mb-2">No service records found</h2>
                    @if ($selectedMotorcycle || $statusFilter !== 'all')
                        <p class="small gopit-text-muted mb-3">
                            No bookings match the current motorcycle or status filter.
                        </p>
                        <a href="{{ route('customer.history') }}" class="btn gopit-outline-btn">Clear Filters</a>
                    @else
                        <p class="small gopit-text-muted mb-3">
                            Your past and upcoming service bookings will appear here once you book a slot.
                        </p>
                        <button
                            type="button"
                            class="btn gopit-cta-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#bookServiceModal"
                        >
                            Book Service Slot
                        </button>
                    @endif
                </div>
            </section>
        @else
            <div class="d-flex flex-column gap-4">
                @foreach ($bookings as $booking)
                    @php
                        $partsTotal = $booking->bookingSpareparts->sum(fn ($item) => $item->quantity * $item->price);
                        $chipClass = match ($booking->status) {
                            'completed' => 'gopit-chip--done',
                            'confirmed', 'in_progress' => 'gopit-chip--progress',
                            'cancelled' => 'gopit-chip--cancelled',
                            default => 'gopit-chip--pending',
                        };
                    @endphp
                    <article class="gopit-panel gopit-record-card" id="booking-{{ $booking->id }}" aria-labelledby="booking-heading-{{ $booking->id }}">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <h2 class="h5 fw-bold gopit-text-ink mb-0" id="booking-heading-{{ $booking->id }}">
                                        {{ $booking->motorcycle?->brand }} {{ $booking->motorcycle?->model }}@if ($booking->motorcycle?->year) ({{ $booking->motorcycle->year }})@endif
                                    </h2>
                                    <span class="gopit-plate-tag">{{ $booking->motorcycle?->plate_number }}</span>
                                </div>
                                <div class="small gopit-text-muted">
                                    {{ $booking->booking_date?->format('D, d M Y') }}
                                    @if ($booking->booking_time)
                                        at {{ substr($booking->booking_time, 0, 5) }}
                                    @endif
                                    · Queue #{{ $booking->queue_number }}
                                </div>
                            </div>

                            <span class="gopit-chip {{ $chipClass }}">
                                {{ ucwords(str_replace('_', ' ', $booking->status)) }}
                            </span>
                        </div>

                        <div class="gopit-detail-grid mb-3">
                            <div>
                                <div class="gopit-detail-label">Assigned Mechanic</div>
                                <div class="gopit-detail-value fw-semibold">
                                    {{ $booking->mechanic?->name ?? 'Not assigned yet' }}
                                </div>
                            </div>
                            <div>
                                <div class="gopit-detail-label">Odometer</div>
                                <div class="gopit-detail-value fw-semibold">
                                    {{ $booking->odometer !== null ? number_format($booking->odometer, 0, ',', '.') . ' km' : 'Not recorded' }}
                                </div>
                            </div>
                            <div>
                                <div class="gopit-detail-label">Completed At</div>
                                <div class="gopit-detail-value">
                                    {{ $booking->completed_at ? $booking->completed_at->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB' : 'Not completed yet' }}
                                </div>
                            </div>
                            <div>
                                <div class="gopit-detail-label">Customer Complaint</div>
                                <div class="gopit-detail-value">
                                    {{ $booking->complaint ?? 'No complaint recorded' }}
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="gopit-detail-label">Mechanic Notes</div>
                            <p class="gopit-detail-value mb-0">
                                {{ $booking->mechanic_notes ?? 'No mechanic notes recorded for this visit.' }}
                            </p>
                        </div>

                        @if ($booking->next_service_date || $booking->next_service_km)
                            <div class="gopit-reminder mb-3 d-flex align-items-center gap-2">
                                <i class="bi bi-calendar-event flex-shrink-0" aria-hidden="true"></i>
                                <span>
                                    <strong>Next Service Reminder:</strong>
                                    @if ($booking->next_service_km)
                                        {{ number_format($booking->next_service_km, 0, ',', '.') }} km
                                    @endif
                                    @if ($booking->next_service_km && $booking->next_service_date)
                                        or
                                    @endif
                                    @if ($booking->next_service_date)
                                        {{ $booking->next_service_date->format('d M Y') }}
                                    @endif
                                </span>
                            </div>
                        @endif

                        <div class="mb-3">
                            <h3 class="h6 fw-bold gopit-text-ink mb-2">Spareparts Used</h3>
                            @if ($booking->bookingSpareparts->isEmpty())
                                <p class="small gopit-text-muted mb-0">No spareparts were recorded for this service.</p>
                            @else
                                <div class="table-responsive border rounded-3" style="border-color: var(--gopit-border) !important;">
                                    <table class="gopit-parts-table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Sparepart</th>
                                                <th scope="col">Description</th>
                                                <th scope="col" class="text-end">Qty</th>
                                                <th scope="col" class="text-end">Unit Price</th>
                                                <th scope="col" class="text-end">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($booking->bookingSpareparts as $item)
                                                <tr>
                                                    <td class="fw-semibold text-nowrap">{{ $item->sparepart?->name ?? 'Sparepart' }}</td>
                                                    <td>{{ $item->sparepart?->description ?? '-' }}</td>
                                                    <td class="text-end text-nowrap">{{ $item->quantity }}</td>
                                                    <td class="text-end text-nowrap">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                                    <td class="text-end text-nowrap">Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="4" class="text-end">Total Spareparts Cost</td>
                                                <td class="text-end text-nowrap">Rp {{ number_format($partsTotal, 0, ',', '.') }}</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            @endif
                        </div>

                        @if ($booking->statusLogs->isNotEmpty())
                            <div class="pt-3 border-top" style="border-color: var(--gopit-border) !important;">
                                <div class="gopit-detail-label mb-2">Status Updates</div>
                                <ul class="gopit-log-list">
                                    @foreach ($booking->statusLogs->sortBy('id') as $log)
                                        <li class="gopit-log-item">
                                            <span class="fw-semibold gopit-text-ink">{{ ucwords(str_replace('_', ' ', $log->status)) }}</span>
                                            @if ($log->created_at)
                                                <span> · {{ $log->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    @endif
@endsection
