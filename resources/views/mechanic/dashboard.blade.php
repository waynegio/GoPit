@extends('layouts.app')

@section('title', 'Service Queue - GoPit')

@push('styles')
<style>
    .gopit-kanban {
        display: flex;
        align-items: flex-start;
        gap: 0.8rem;
        overflow-x: auto;
        padding: 0.15rem 0.1rem 0.65rem;
        overscroll-behavior-inline: contain;
        scrollbar-gutter: stable;
    }

    .gopit-kanban:focus-visible {
        outline: 2px solid var(--gopit-red);
        outline-offset: 3px;
    }

    .gopit-lane {
        flex: 0 0 min(82vw, 18rem);
        min-width: 0;
        max-height: 68vh;
        overflow-y: auto;
        padding: 0.8rem;
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.8rem;
    }

    .gopit-lane__heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
        color: var(--gopit-ink);
        font-size: 0.94rem;
        font-weight: 700;
    }

    .gopit-lane__count {
        color: var(--gopit-muted);
        font-size: 0.8rem;
        font-weight: 600;
    }

    .gopit-queue-card {
        padding: 0.85rem;
        /* background-color: var(--gopit-surface); */
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.65rem;
    }

    .gopit-queue-open-btn {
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

    .gopit-queue-open-btn:hover,
    .gopit-queue-open-btn:active {
        background-color: #fdecee;
        border-color: var(--gopit-red-dark);
        color: var(--gopit-red-dark);
    }

    .gopit-queue-open-btn:focus-visible {
        outline: 2px solid var(--gopit-red);
        outline-offset: 2px;
    }

    .gopit-lane--pending {
        background-color: #fff5e8;
        border-color: #f0d9b8;
    }

    .gopit-lane--confirmed {
        background-color: #eff6ff;
        border-color: #d6e5f7;
    }

    .gopit-lane--in_progress {
        background-color: #fff1f2;
        border-color: #f3d1d4;
    }

    .gopit-lane--completed {
        background-color: #eff7ee;
        border-color: #d6e7d4;
    }

    .gopit-queue-card__vehicle {
        color: var(--gopit-ink);
        font-size: 0.9rem;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .gopit-queue-card__meta {
        color: var(--gopit-muted);
        font-size: 0.78rem;
        overflow-wrap: anywhere;
    }

    .gopit-queue-card__complaint {
        color: var(--gopit-ink);
        font-size: 0.82rem;
        overflow-wrap: anywhere;
    }

    .gopit-empty-box {
        padding: 1rem 0.75rem;
        color: var(--gopit-muted);
        font-size: 0.82rem;
        text-align: center;
        background-color: #ffffff;
        border: 1px dashed var(--gopit-border);
        border-radius: 0.65rem;
    }

    .gopit-stat-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.85rem;
        height: 100%;
        padding: 1rem 1.25rem;
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.85rem;
    }

    .gopit-stat-card__label {
        color: var(--gopit-muted);
        font-size: 0.82rem;
        font-weight: 600;
    }

    .gopit-stat-card__value {
        color: var(--gopit-ink);
        font-size: 1.65rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.15;
    }

    .gopit-stat-card__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 0.65rem;
        background-color: #e7f6ec;
        border: 1px solid #b6e2c5;
        color: #166534;
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    @media (min-width: 1200px) {
        .gopit-kanban {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            overflow-x: visible;
            padding-inline: 0;
        }

        .gopit-lane {
            flex: unset;
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
        <div>
            <h1 class="h3 fw-bold gopit-text-ink mb-1">Service Queue</h1>
            <p class="small gopit-text-muted mb-0">Manage service bookings across each stage and open any card to update its details.</p>
        </div>
        <form action="{{ route('mechanic.dashboard') }}" method="GET" class="d-flex align-items-end gap-2">
            <div>
                <label for="booking_date_filter" class="form-label gopit-label small mb-1">Service Date</label>
                <input
                    type="date"
                    id="booking_date_filter"
                    name="date"
                    value="{{ $dateFilter }}"
                    class="form-control gopit-input"
                >
            </div>
            <button type="submit" class="btn gopit-outline-btn">
                View Date
            </button>
            @if ($dateFilter)
                <a href="{{ route('mechanic.dashboard') }}" class="btn gopit-outline-btn">Clear</a>
            @endif
        </form>
    </div>

    <div class="row g-3 mb-4" aria-label="Your completed bookings summary">
        <div class="col-12 col-sm-4">
            <div class="gopit-stat-card">
                <div>
                    <div class="gopit-stat-card__label mb-1">Completed Today</div>
                    <div class="gopit-stat-card__value">{{ $completedStats['today'] }}</div>
                </div>
                <span class="gopit-stat-card__icon" aria-hidden="true">
                    <i class="bi bi-check2-circle"></i>
                </span>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="gopit-stat-card">
                <div>
                    <div class="gopit-stat-card__label mb-1">Completed This Week</div>
                    <div class="gopit-stat-card__value">{{ $completedStats['week'] }}</div>
                </div>
                <span class="gopit-stat-card__icon" aria-hidden="true">
                    <i class="bi bi-calendar-week"></i>
                </span>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="gopit-stat-card">
                <div>
                    <div class="gopit-stat-card__label mb-1">Completed This Month</div>
                    <div class="gopit-stat-card__value">{{ $completedStats['month'] }}</div>
                </div>
                <span class="gopit-stat-card__icon" aria-hidden="true">
                    <i class="bi bi-calendar-month"></i>
                </span>
            </div>
        </div>
    </div>

    @php
        $statusColumns = [
            'pending' => 'Pending',
            'confirmed' => 'Confirmed',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
        ];
    @endphp

    <div class="gopit-kanban" role="region" aria-label="Service bookings grouped by status" tabindex="0">
        @foreach ($statusColumns as $status => $label)
            @php
                $columnBookings = $bookingsByStatus->get($status, collect());
            @endphp
            <section class="gopit-lane gopit-lane--{{ $status }}" aria-labelledby="lane-{{ $status }}">
                <h2 class="gopit-lane__heading" id="lane-{{ $status }}">
                    <span>{{ $label }}</span>
                    <span class="gopit-lane__count">{{ $columnBookings->count() }}</span>
                </h2>

                @if ($columnBookings->isEmpty())
                    <div class="gopit-empty-box">No bookings in this status.</div>
                @else
                    <div class="d-flex flex-column gap-2">
                        @foreach ($columnBookings as $booking)
                            <article class="gopit-queue-card">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <div class="gopit-queue-card__vehicle">
                                        #{{ $booking->queue_number }} · {{ $booking->motorcycle?->brand }} {{ $booking->motorcycle?->model }}
                                    </div>
                                    <span class="gopit-lane__count">{{ $booking->booking_date?->format('d M') }}</span>
                                </div>
                                <div class="gopit-queue-card__meta mb-1">
                                    {{ $booking->booking_time ? substr($booking->booking_time, 0, 5) . ' · ' : '' }}{{ $booking->motorcycle?->user?->name ?? 'Customer' }}
                                </div>
                                <div class="gopit-queue-card__meta mb-2">{{ $booking->motorcycle?->plate_number }}</div>
                                @if ($booking->complaint)
                                    <p class="gopit-queue-card__complaint mb-3">{{ $booking->complaint }}</p>
                                @endif
                                <a href="{{ route('mechanic.bookings.show', $booking) }}" class="btn gopit-queue-open-btn w-100">
                                    Open Booking
                                </a>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        @endforeach
    </div>
@endsection
