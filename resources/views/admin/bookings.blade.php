@extends('layouts.app')

@section('title', 'Booking History - GoPit')

@push('styles')
<style>
    .gopit-panel {
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.85rem;
        padding: 1.25rem;
    }

    .gopit-table {
        width: 100%;
        border-collapse: collapse;
    }

    .gopit-table th {
        padding: 0.65rem 0.75rem;
        color: var(--gopit-muted);
        font-size: 0.78rem;
        font-weight: 600;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid var(--gopit-border);
    }

    .gopit-table td {
        padding: 0.75rem;
        color: var(--gopit-ink);
        font-size: 0.9rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--gopit-border);
    }

    .gopit-table tr:last-child td {
        border-bottom: 0;
    }

    .gopit-status {
        display: inline-flex;
        padding: 0.25rem 0.6rem;
        color: var(--gopit-ink);
        font-size: 0.75rem;
        font-weight: 600;
        background-color: var(--gopit-surface);
        border: 1px solid var(--gopit-border);
        border-radius: 999px;
        white-space: nowrap;
    }

    .gopit-status--active {
        color: #8a5000;
        background-color: #fdf2e3;
        border-color: #f3d8a8;
    }

    .gopit-status--done {
        color: #166534;
        background-color: #e7f6ec;
        border-color: #b6e2c5;
    }

    .gopit-empty-box {
        padding: 1.5rem;
        text-align: center;
        background-color: var(--gopit-surface);
        border: 1px dashed var(--gopit-border);
        border-radius: 0.75rem;
    }

    @media (min-width: 768px) {
        .gopit-panel {
            padding: 1.75rem;
        }
    }
</style>
@endpush

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.dashboard') }}" class="btn gopit-outline-btn mb-3">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to dashboard
        </a>
        <h1 class="h3 fw-bold gopit-text-ink mb-1">Booking History</h1>
        <p class="small gopit-text-muted mb-0">All customer bookings, ordered from the latest service date.</p>
    </div>

    <section class="gopit-panel" aria-label="Booking history list">
        @if ($bookings->isEmpty())
            <div class="gopit-empty-box">
                <p class="fw-semibold gopit-text-ink mb-1">No bookings recorded</p>
                <p class="small gopit-text-muted mb-0">Customer bookings will appear here once they are submitted.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="gopit-table">
                    <thead>
                        <tr>
                            <th scope="col">Date and Time</th>
                            <th scope="col">Queue</th>
                            <th scope="col">Customer</th>
                            <th scope="col">Motorcycle</th>
                            <th scope="col">Mechanic</th>
                            <th scope="col">Complaint</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            @php
                                $statusClass = match ($booking->status) {
                                    'completed' => 'gopit-status--done',
                                    'confirmed', 'in_progress' => 'gopit-status--active',
                                    default => '',
                                };
                            @endphp
                            <tr>
                                <td class="text-nowrap">
                                    {{ $booking->booking_date?->format('d M Y') ?? '-' }}
                                    @if ($booking->booking_time)
                                        <span class="d-block small gopit-text-muted">{{ substr($booking->booking_time, 0, 5) }}</span>
                                    @endif
                                </td>
                                <td class="text-nowrap">#{{ $booking->queue_number }}</td>
                                <td>{{ $booking->motorcycle?->user?->name ?? '-' }}</td>
                                <td>
                                    {{ $booking->motorcycle?->brand }} {{ $booking->motorcycle?->model }}
                                    <span class="d-block small gopit-text-muted">{{ $booking->motorcycle?->plate_number }}</span>
                                </td>
                                <td>{{ $booking->mechanic?->name ?? 'Unassigned' }}</td>
                                <td>{{ $booking->complaint ?? '-' }}</td>
                                <td><span class="gopit-status {{ $statusClass }}">{{ ucwords(str_replace('_', ' ', $booking->status)) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
