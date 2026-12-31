@extends('layouts.app')

@section('title', 'Dashboard - GoPit')

@push('styles')
<style>
    .gopit-panel {
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.85rem;
        padding: 1.5rem;
        height: 100%;
    }

    .gopit-motorcycle-panel {
        height: auto;
    }

    .gopit-panel__heading {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--gopit-ink);
    }

    .gopit-empty-panel {
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 1rem;
        padding: 1.75rem;
    }

    .gopit-empty-title {
        font-size: clamp(1.5rem, 2.5vw, 2rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--gopit-ink);
    }

    .gopit-empty-copy {
        color: var(--gopit-muted);
        max-width: 34rem;
    }

    .gopit-empty-steps {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 0.75rem;
    }

    .gopit-empty-steps li {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        color: var(--gopit-ink);
        font-size: 0.94rem;
    }

    .gopit-empty-steps i {
        color: var(--gopit-red);
        font-size: 1.05rem;
        margin-top: 0.1rem;
        flex-shrink: 0;
    }

    .gopit-empty-media {
        background: radial-gradient(120% 120% at 30% 20%, #2a2d36 0%, #14151a 70%);
        border: 1px solid var(--gopit-border);
        border-radius: 0.85rem;
        padding: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .gopit-empty-media img {
        width: 100%;
        max-width: 320px;
        height: auto;
        aspect-ratio: 16 / 10;
        object-fit: cover;
        border-radius: 0.5rem;
    }

    .gopit-tag {
        display: inline-flex;
        align-items: center;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 0.2rem 0.6rem;
        border-radius: 999px;
        background-color: var(--gopit-surface);
        border: 1px solid var(--gopit-border);
        color: var(--gopit-muted);
    }

    .gopit-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.25rem 0.65rem;
        background-color: #fdf2e3;
        border: 1px solid #f3d8a8;
        border-radius: 999px;
        color: #8a5000;
    }

    .gopit-chip--done {
        background-color: #e7f6ec;
        border: 1px solid #b6e2c5;
        color: #166534;
    }

    .gopit-progress {
        display: flex;
        align-items: flex-start;
        gap: 0.25rem;
    }

    .gopit-progress__step {
        position: relative;
        flex: 1 1 0;
        text-align: center;
    }

    .gopit-progress__mark {
        position: relative;
        z-index: 2;
        display: block;
        width: 18px;
        height: 18px;
        margin: 0 auto 0.5rem;
        background-color: #ffffff;
        border: 2px solid var(--gopit-border);
        border-radius: 50%;
    }

    .gopit-progress__step:not(:last-child)::after {
        position: absolute;
        z-index: 1;
        top: 8px;
        left: 50%;
        width: 100%;
        height: 2px;
        content: "";
        background-color: var(--gopit-border);
    }

    .gopit-progress__step--done .gopit-progress__mark,
    .gopit-progress__step--current .gopit-progress__mark {
        background-color: var(--gopit-red);
        border-color: var(--gopit-red);
    }

    .gopit-progress__step--done:not(:last-child)::after {
        background-color: var(--gopit-red);
    }

    .gopit-progress__label {
        display: block;
        color: var(--gopit-muted);
        font-size: 0.74rem;
    }

    .gopit-progress__step--current .gopit-progress__label {
        color: var(--gopit-red-dark);
        font-weight: 700;
    }

    .gopit-bike-photo {
        aspect-ratio: 16 / 10;
        width: 100%;
        height: auto;
        object-fit: cover;
        /* border-radius: 0.6rem; */
        background: radial-gradient(120% 120% at 30% 20%, #2a2d36 0%, #14151a 70%);
        /* border: 1px solid var(--gopit-border); */
    }

    .gopit-bike-name {
        font-size: 1.35rem;
        font-weight: 800;
        letter-spacing: -0.01em;
        color: var(--gopit-ink);
    }

    .gopit-plate-tag {
        display: inline-flex;
        align-items: center;
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        padding: 0.25rem 0.6rem;
        border-radius: 0.4rem;
        background-color: var(--gopit-surface);
        border: 1px solid var(--gopit-border);
        color: var(--gopit-ink);
    }

    .gopit-odo {
        color: var(--gopit-muted);
        font-size: 0.92rem;
    }

    .gopit-odo strong {
        color: var(--gopit-ink);
    }

    .gopit-reminder {
        background-color: #fdecee;
        border: 1px solid #f6c7cc;
        border-radius: 0.6rem;
        padding: 0.8rem 1rem;
    }

    .gopit-reminder__label {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--gopit-red-dark);
    }

    .gopit-reminder__value {
        font-size: 0.88rem;
        color: var(--gopit-red-dark);
    }

    .gopit-history-table {
        width: 100%;
        border-collapse: collapse;
    }

    .gopit-history-table th {
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--gopit-muted);
        text-align: left;
        padding: 0.65rem 0.75rem;
        border-bottom: 1px solid var(--gopit-border);
        white-space: nowrap;
    }

    .gopit-history-table td {
        font-size: 0.9rem;
        color: var(--gopit-ink);
        padding: 0.8rem 0.75rem;
        border-bottom: 1px solid var(--gopit-border);
        white-space: nowrap;
    }

    .gopit-history-table tr:last-child td {
        border-bottom: 0;
    }

    .gopit-empty-box {
        background-color: var(--gopit-surface);
        border: 1px dashed var(--gopit-border);
        border-radius: 0.75rem;
        padding: 1.5rem;
        text-align: center;
    }

    @media (min-width: 768px) {
        .gopit-panel {
            padding: 1.75rem;
        }

        .gopit-empty-panel {
            padding: 2.5rem;
        }
    }
</style>
@endpush

@section('content')
    @if ($motorcycles->isEmpty())
        <section class="gopit-empty-panel" aria-labelledby="empty-garage-heading">
            <div class="row g-4 align-items-center">
                <div class="col-12 col-lg-7">
                    <span class="gopit-tag mb-3">Garage Setup</span>
                    <h1 class="gopit-empty-title mb-2" id="empty-garage-heading">Add your first motorcycle</h1>
                    <p class="gopit-empty-copy mb-4">
                        You have not registered a motorcycle yet. Add your bike details once to book service slots, follow workshop progress, and keep your service history in one place.
                    </p>

                    <ul class="gopit-empty-steps mb-4">
                        <li>
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            <span>Register your plate number, brand, and model in seconds.</span>
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            <span>Pick a workshop date and get a queue number right away.</span>
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                            <span>View mechanic notes, odometer updates, and past services anytime.</span>
                        </li>
                    </ul>

                    <button
                        type="button"
                        class="btn gopit-cta-btn px-4 py-2"
                        data-bs-toggle="modal"
                        data-bs-target="#addMotorcycleModal"
                    >
                        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Add Motorcycle
                    </button>
                </div>

                <div class="col-12 col-lg-5">
                    <div class="gopit-empty-media">
                        <img
                            src="{{ asset('images/motor.jpg') }}"
                            alt="Motorcycle illustration"
                            width="320"
                            height="200"
                        >
                    </div>
                </div>
            </div>
        </section>
    @else
        @php
            $latestCompleted = $selectedMotorcycle->latestCompletedBooking;
        @endphp

        <div class="row g-4 mb-4 align-items-stretch">
            <div class="col-12 col-lg-7">
                <section class="gopit-panel gopit-motorcycle-panel" aria-labelledby="my-motorcycle-heading">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <h1 class="gopit-panel__heading mb-0" id="my-motorcycle-heading">My Motorcycle</h1>
                            <span class="gopit-tag">{{ $motorcycles->count() > 1 ? 'Selected Bike' : 'Primary Bike' }}</span>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            @if ($motorcycles->count() > 1)
                                <button
                                    type="button"
                                    class="btn gopit-outline-btn btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#motorcyclesListModal"
                                >
                                    Switch Bike
                                </button>
                            @endif
                            <button
                                type="button"
                                class="btn gopit-outline-btn btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#addMotorcycleModal"
                            >
                                Add Bike
                            </button>
                        </div>
                    </div>

                    <div class="row g-4 align-items-center">
                        <div class="col-12 col-sm-5">
                            <img
                                src="{{ asset('images/motor.jpg') }}"
                                alt="{{ $selectedMotorcycle->brand }} {{ $selectedMotorcycle->model }}"
                                width="320"
                                height="200"
                                class="gopit-bike-photo"
                            >
                        </div>

                        <div class="col-12 col-sm-7">
                            <div class="gopit-bike-name mb-2">
                                {{ $selectedMotorcycle->brand }} {{ $selectedMotorcycle->model }}@if ($selectedMotorcycle->year) ({{ $selectedMotorcycle->year }})@endif
                            </div>
                            <span class="gopit-plate-tag mb-3">{{ $selectedMotorcycle->plate_number }}</span>

                            <div class="gopit-odo d-flex align-items-center gap-2 mt-3 mb-3">
                                <i class="bi bi-speedometer2" aria-hidden="true"></i>
                                @if ($latestCompleted?->odometer !== null)
                                    <span>Last Odometer: <strong>{{ number_format($latestCompleted->odometer, 0, ',', '.') }} km</strong></span>
                                @else
                                    <span>Last Odometer: <strong>Not recorded yet</strong></span>
                                @endif
                            </div>

                            @if ($latestCompleted && ($latestCompleted->next_service_km || $latestCompleted->next_service_date))
                                <div class="gopit-reminder mb-3">
                                    <div class="gopit-reminder__label mb-1">Next Service Reminder</div>
                                    <div class="gopit-reminder__value d-flex align-items-center gap-2">
                                        <i class="bi bi-calendar-event" aria-hidden="true"></i>
                                        <span>
                                            @if ($latestCompleted->next_service_km)
                                                {{ number_format($latestCompleted->next_service_km, 0, ',', '.') }} km
                                            @endif
                                            @if ($latestCompleted->next_service_km && $latestCompleted->next_service_date)
                                                or
                                            @endif
                                            @if ($latestCompleted->next_service_date)
                                                {{ $latestCompleted->next_service_date->format('d M Y') }}
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>
            </div>

            <div class="col-12 col-lg-5">
                <section
                    class="gopit-panel d-flex flex-column"
                    aria-labelledby="active-service-link-heading"
                    data-booking-poll-url="{{ route('customer.active-booking.poll', $selectedMotorcycle) }}"
                    data-booking-id="{{ $activeBooking?->id ?? '' }}"
                    data-booking-status="{{ $activeBooking?->status ?? '' }}"
                    data-booking-mechanic-id="{{ $activeBooking?->mechanic_id ?? '' }}"
                >
                    <h2 class="gopit-panel__heading mb-2" id="active-service-link-heading">Active Service</h2>
                    @if ($activeBooking)
                        @php
                            $stepOrder = ['pending' => 0, 'confirmed' => 1, 'in_progress' => 2, 'completed' => 3];
                            $currentStep = $stepOrder[$activeBooking->status] ?? 0;
                        @endphp

                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                            <div>
                                <h3 class="h6 fw-bold gopit-text-ink mb-1">Queue #{{ $activeBooking->queue_number }}</h3>
                                <p class="small gopit-text-muted mb-0">
                                    {{ $selectedMotorcycle->brand }} {{ $selectedMotorcycle->model }} · {{ $selectedMotorcycle->plate_number }}
                                </p>
                            </div>
                            <span class="gopit-chip" data-booking-status-chip>{{ ucwords(str_replace('_', ' ', $activeBooking->status)) }}</span>
                        </div>

                        <ol class="gopit-progress list-unstyled mb-3" aria-label="Service progress" data-booking-progress>
                            @foreach (['Booked', 'Confirmed', 'In Service', 'Ready'] as $index => $label)
                                <li
                                    class="gopit-progress__step {{ $index < $currentStep ? 'gopit-progress__step--done' : '' }} {{ $index === $currentStep ? 'gopit-progress__step--current' : '' }}"
                                    data-step-index="{{ $index }}"
                                    @if ($index === $currentStep) aria-current="step" @endif
                                >
                                    <span class="gopit-progress__mark" aria-hidden="true"></span>
                                    <span class="gopit-progress__label">{{ $label }}</span>
                                </li>
                            @endforeach
                        </ol>

                        <p class="small gopit-text-muted mb-2">
                            Service date:
                            <strong class="gopit-text-ink">
                                {{ $activeBooking->booking_date?->format('d M Y') }}
                                @if ($activeBooking->booking_time)
                                    at {{ substr($activeBooking->booking_time, 0, 5) }}
                                @endif
                            </strong>
                        </p>
                        <p class="small gopit-text-muted mb-3"><strong class="gopit-text-ink">Complaints:</strong> {{ $activeBooking->complaint ?: '-' }}</p>
                    @else
                        <p class="small gopit-text-muted mb-3">No active service booking.</p>
                    @endif
                    <a
                        href="{{ route('customer.active-service', ['motorcycle' => $selectedMotorcycle->id]) }}"
                        class="btn gopit-outline-btn mt-auto align-self-start"
                    >
                        View Active Service
                    </a>
                </section>
            </div>
        </div>

        <section class="gopit-panel" aria-labelledby="history-heading">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h2 class="gopit-panel__heading mb-1" id="history-heading">Recent Service History</h2>
                    <p class="small gopit-text-muted mb-0">
                        {{ $recentCompletedBookings->isEmpty() ? 'Completed services for this motorcycle appear here' : 'Showing last ' . $recentCompletedBookings->count() . ' completed services' }}
                    </p>
                </div>

                @if ($bookings->isNotEmpty())
                    <a
                        href="{{ route('customer.history', ['motorcycle' => $selectedMotorcycle->id]) }}"
                        class="btn gopit-outline-btn"
                    >
                        View All History
                    </a>
                @endif
            </div>

            @if ($recentCompletedBookings->isEmpty())
                <div class="gopit-empty-box">
                    <p class="fw-semibold gopit-text-ink mb-1">No completed services yet</p>
                    <p class="small gopit-text-muted mb-0">
                        Once a workshop visit for {{ $selectedMotorcycle->brand }} {{ $selectedMotorcycle->model }} is completed, it will be listed here.
                    </p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="gopit-history-table">
                        <thead>
                            <tr>
                                <th scope="col">Date</th>
                                <th scope="col">Motorcycle</th>
                                <th scope="col">Mechanic Notes</th>
                                <th scope="col">Odometer</th>
                                <th scope="col">Parts Total</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-end">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentCompletedBookings as $booking)
                                @php
                                    $partsTotal = $booking->bookingSpareparts->sum(fn ($item) => $item->quantity * $item->price);
                                @endphp
                                <tr>
                                    <td>{{ $booking->booking_date?->format('d M Y') }}</td>
                                    <td>{{ $booking->motorcycle?->brand }} {{ $booking->motorcycle?->model }}</td>
                                    <td>{{ $booking->mechanic_notes ?? $booking->complaint ?? 'Routine service' }}</td>
                                    <td>{{ $booking->odometer !== null ? number_format($booking->odometer, 0, ',', '.') . ' km' : '-' }}</td>
                                    <td>Rp {{ number_format($partsTotal, 0, ',', '.') }}</td>
                                    <td><span class="gopit-chip gopit-chip--done">Completed</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('customer.history', ['motorcycle' => $selectedMotorcycle->id]) }}#booking-{{ $booking->id }}" class="btn gopit-outline-btn">
                                            Details
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

    @endif
@endsection
