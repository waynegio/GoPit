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
        border-radius: 999px;
    }

    .gopit-chip__dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .gopit-chip--progress {
        background-color: #fdf2e3;
        border: 1px solid #f3d8a8;
        color: #8a5000;
    }

    .gopit-chip--progress .gopit-chip__dot {
        background-color: #d98a00;
    }

    .gopit-chip--done {
        background-color: #e7f6ec;
        border: 1px solid #b6e2c5;
        color: #166534;
    }

    .gopit-bike-photo {
        aspect-ratio: 16 / 10;
        width: 100%;
        height: auto;
        object-fit: cover;
        border-radius: 0.6rem;
        background: radial-gradient(120% 120% at 30% 20%, #2a2d36 0%, #14151a 70%);
        border: 1px solid var(--gopit-border);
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

    .gopit-progress {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.25rem;
    }

    .gopit-progress__step {
        flex: 1 1 0;
        text-align: center;
        position: relative;
    }

    .gopit-progress__mark {
        display: block;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        border: 2px solid var(--gopit-border);
        background-color: #ffffff;
        margin: 0 auto 0.5rem;
        position: relative;
        z-index: 2;
    }

    .gopit-progress__step:not(:last-child)::after {
        content: "";
        position: absolute;
        top: 8px;
        left: 50%;
        width: 100%;
        height: 2px;
        background-color: var(--gopit-border);
        z-index: 1;
    }

    .gopit-progress__step--done .gopit-progress__mark {
        border-color: var(--gopit-red);
        background-color: var(--gopit-red);
    }

    .gopit-progress__step--done:not(:last-child)::after {
        background-color: var(--gopit-red);
    }

    .gopit-progress__step--current .gopit-progress__mark {
        border-color: var(--gopit-red);
        background-color: var(--gopit-red);
        box-shadow: 0 0 0 4px rgba(225, 29, 42, 0.18);
    }

    .gopit-progress__label {
        display: block;
        font-size: 0.74rem;
        color: var(--gopit-muted);
    }

    .gopit-progress__step--current .gopit-progress__label {
        color: var(--gopit-red-dark);
        font-weight: 700;
    }

    .gopit-slot {
        font-size: 0.9rem;
        color: var(--gopit-muted);
    }

    .gopit-slot strong {
        color: var(--gopit-ink);
    }

    .gopit-message-section {
        border-top: 1px solid var(--gopit-border);
        margin-top: auto;
        padding-top: 1rem;
    }

    .gopit-message-section__heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
    }

    .gopit-message-section__title {
        font-size: 0.95rem;
        font-weight: 800;
        color: var(--gopit-ink);
    }

    .gopit-message-section__mechanic {
        color: var(--gopit-muted);
        font-size: 0.78rem;
    }

    .gopit-message-list {
        max-height: 220px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
        margin-bottom: 0.75rem;
    }

    .gopit-message {
        width: fit-content;
        max-width: 88%;
        border: 1px solid var(--gopit-border);
        border-radius: 0.6rem;
        background-color: #ffffff;
        padding: 0.65rem 0.75rem;
        align-self: flex-start;
    }

    .gopit-message--mine {
        background-color: #fdecee;
        border-color: #f6c7cc;
        align-self: flex-end;
    }

    .gopit-message__meta {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.15rem;
    }

    .gopit-message__sender {
        font-size: 0.76rem;
        font-weight: 700;
        color: var(--gopit-ink);
    }

    .gopit-message__time {
        flex-shrink: 0;
        font-size: 0.68rem;
        color: var(--gopit-muted);
    }

    .gopit-message__body {
        font-size: 0.88rem;
        line-height: 1.45;
        color: var(--gopit-ink);
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .gopit-message-empty {
        background-color: var(--gopit-surface);
        border: 1px dashed var(--gopit-border);
        border-radius: 0.6rem;
        padding: 0.75rem;
        color: var(--gopit-muted);
        font-size: 0.82rem;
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

    .gopit-chat-thread {
        max-height: 320px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
    }

    .gopit-chat-bubble {
        padding: 0.75rem 0.95rem;
        border-radius: 0.7rem;
        border: 1px solid var(--gopit-border);
        background-color: var(--gopit-surface);
        font-size: 0.9rem;
    }

    .gopit-chat-bubble--mine {
        background-color: #ffffff;
        border-color: #d4d6dc;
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
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="status">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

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
                            src="{{ asset('images/motor.png') }}"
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
            $stepOrder = ['pending' => 0, 'confirmed' => 1, 'in_progress' => 2, 'completed' => 3];
            $currentStep = $activeBooking ? ($stepOrder[$activeBooking->status] ?? 0) : -1;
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
                                src="{{ asset('images/motor.png') }}"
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

                            <button
                                type="button"
                                class="btn gopit-cta-btn btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#bookServiceModal"
                            >
                                Book Service
                            </button>
                        </div>
                    </div>
                </section>
            </div>

            <div class="col-12 col-lg-5">
                <section class="gopit-panel d-flex flex-column" aria-labelledby="active-service-heading">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <h2 class="gopit-panel__heading mb-0" id="active-service-heading">Active Service</h2>
                            @if ($activeBooking)
                                <div class="small gopit-text-muted">Queue #{{ $activeBooking->queue_number }}</div>
                            @endif
                        </div>
                        @if ($activeBooking)
                            <span class="gopit-chip gopit-chip--progress">
                                <span class="gopit-chip__dot" aria-hidden="true"></span>
                                {{ ucwords(str_replace('_', ' ', $activeBooking->status)) }}
                            </span>
                        @endif
                    </div>

                    @if ($activeBooking)
                        <ol class="gopit-progress list-unstyled mb-4" aria-label="Service progress">
                            @foreach (['Booked', 'Confirmed', 'In Service', 'Ready'] as $index => $label)
                                <li
                                    class="gopit-progress__step {{ $index < $currentStep ? 'gopit-progress__step--done' : '' }} {{ $index === $currentStep ? 'gopit-progress__step--current' : '' }}"
                                    @if ($index === $currentStep) aria-current="step" @endif
                                >
                                    <span class="gopit-progress__mark" aria-hidden="true"></span>
                                    <span class="gopit-progress__label">{{ $label }}</span>
                                </li>
                            @endforeach
                        </ol>

                        <div class="gopit-slot d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-calendar3" aria-hidden="true"></i>
                            <span>
                                Service Date:
                                <strong>
                                    {{ $activeBooking->booking_date?->format('d M Y') }}
                                    @if ($activeBooking->booking_time)
                                        at {{ substr($activeBooking->booking_time, 0, 5) }}
                                    @endif
                                </strong>
                            </span>
                        </div>

                        @if ($activeBooking->complaint)
                            <p class="small gopit-text-muted mb-3">
                                <strong class="gopit-text-ink">Complaint:</strong> {{ $activeBooking->complaint }}
                            </p>
                        @endif

                        <section class="gopit-message-section" aria-labelledby="mechanic-message-heading">
                            <div class="gopit-message-section__heading">
                                <h3 class="gopit-message-section__title mb-0" id="mechanic-message-heading">Messages</h3>
                                @if ($activeBooking->mechanic)
                                    <span class="gopit-message-section__mechanic">
                                        with {{ $activeBooking->mechanic->name }}
                                    </span>
                                @endif
                            </div>

                            <div
                                class="gopit-message-list"
                                id="customer-message-list"
                                role="log"
                                aria-live="polite"
                                aria-label="Messages with mechanic"
                                data-message-class="gopit-message"
                                data-own-class="gopit-message--mine"
                                data-meta-class="gopit-message__meta"
                                data-sender-class="gopit-message__sender"
                                data-time-class="gopit-message__time"
                                data-body-class="gopit-message__body"
                                data-current-user-id="{{ $customer->id }}"
                                data-after-id="{{ $activeConversation?->messages?->last()?->id ?? 0 }}"
                                @if ($activeBooking->mechanic_id)
                                    data-chat-poll-url="{{ route('customer.messages.poll', $selectedMotorcycle) }}"
                                    data-chat-status-id="customer-chat-poll-status"
                                @endif
                            >
                                @if ($activeConversation && $activeConversation->messages->isNotEmpty())
                                    @foreach ($activeConversation->messages as $message)
                                        <article class="gopit-message {{ $message->sender_id === $customer->id ? 'gopit-message--mine' : '' }}">
                                            <div class="gopit-message__meta">
                                                <span class="gopit-message__sender">
                                                    {{ $message->sender_id === $customer->id ? 'You' : ($message->sender?->name ?? 'Mechanic') }}
                                                </span>
                                                @if ($message->created_at)
                                                    <time class="gopit-message__time" datetime="{{ $message->created_at->timezone('Asia/Jakarta')->toIso8601String() }}">
                                                        {{ $message->created_at->timezone('Asia/Jakarta')->format('d M, H:i') }} WIB
                                                    </time>
                                                @endif
                                            </div>
                                            <div class="gopit-message__body">{{ $message->body }}</div>
                                        </article>
                                    @endforeach
                                @else
                                    <div class="gopit-message-empty mb-3" data-chat-empty>
                                    {{ $activeBooking->mechanic ? 'No messages yet. Send the mechanic a message about this service.' : 'A mechanic has not been assigned yet. Messaging will be available after assignment.' }}
                                    </div>
                                @endif
                            </div>

                            @if ($activeBooking->mechanic_id)
                                <form action="{{ route('customer.messages.store') }}" method="POST" data-loading-form>
                                    @csrf
                                    <input type="hidden" name="mechanic_id" value="{{ $activeBooking->mechanic_id }}">
                                    <input type="hidden" name="motorcycle_id" value="{{ $selectedMotorcycle->id }}">

                                    <label for="customer_chat_body" class="form-label gopit-label small">Message mechanic</label>
                                    <textarea
                                        id="customer_chat_body"
                                        name="body"
                                        class="form-control gopit-input mb-2 @if($errors->chatMessage->has('body')) is-invalid @endif"
                                        rows="2"
                                        maxlength="1000"
                                        placeholder="Ask about this service..."
                                        required
                                    >{{ old('body') }}</textarea>
                                    @if ($errors->chatMessage->has('body'))
                                        <div class="invalid-feedback d-block mb-2">{{ $errors->chatMessage->first('body') }}</div>
                                    @endif

                                    <button type="submit" class="btn gopit-cta-btn w-100" data-loading-label="Sending...">
                                        Send Message
                                    </button>
                                </form>
                            @endif
                        </section>
                    @else
                        <div class="gopit-empty-box my-auto">
                            <p class="fw-semibold gopit-text-ink mb-1">No active service</p>
                            <p class="small gopit-text-muted mb-3">
                                {{ $selectedMotorcycle->brand }} {{ $selectedMotorcycle->model }} has no pending or in-progress booking right now.
                            </p>
                            <button
                                type="button"
                                class="btn gopit-outline-btn btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#bookServiceModal"
                            >
                                Book Service Slot
                            </button>
                        </div>
                    @endif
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

        @if ($activeBooking && $activeBooking->mechanic_id)
            <div class="modal fade" id="customerChatModal" tabindex="-1" aria-labelledby="customerChatModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content gopit-modal-content">
                        <div class="modal-header gopit-modal-header">
                            <div>
                                <h2 class="modal-title h5 fw-bold gopit-text-ink" id="customerChatModalLabel">
                                    Chat with {{ $activeBooking->mechanic?->name ?? 'Mechanic' }}
                                </h2>
                                <div class="small gopit-text-muted">
                                    {{ $selectedMotorcycle->brand }} {{ $selectedMotorcycle->model }} · Queue #{{ $activeBooking->queue_number }}
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            @if ($activeConversation && $activeConversation->messages->isNotEmpty())
                                <div class="gopit-chat-thread" id="customerChatThread">
                                    @foreach ($activeConversation->messages as $msg)
                                        @php
                                            $isMine = $msg->sender_id === $customer->id;
                                        @endphp
                                        <div class="gopit-chat-bubble {{ $isMine ? 'gopit-chat-bubble--mine' : '' }}">
                                            <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                                <span class="small fw-semibold gopit-text-ink">{{ $isMine ? 'You' : ($msg->sender?->name ?? 'Mechanic') }}</span>
                                                <span class="small gopit-text-muted">{{ $msg->created_at?->format('d M, H:i') }}</span>
                                            </div>
                                            <p class="gopit-text-ink mb-0">{{ $msg->body }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="gopit-empty-box">
                                    <p class="fw-semibold gopit-text-ink mb-1">No messages yet</p>
                                    <p class="small gopit-text-muted mb-0">Send a message to your mechanic below.</p>
                                </div>
                            @endif
                        </div>

                        <div class="modal-footer gopit-modal-footer d-block">
                            <form action="{{ route('customer.messages.store') }}" method="POST" class="d-flex gap-2 align-items-start" data-loading-form>
                                @csrf
                                <input type="hidden" name="mechanic_id" value="{{ $activeBooking->mechanic_id }}">
                                <input type="hidden" name="motorcycle_id" value="{{ $selectedMotorcycle->id }}">
                                <div class="flex-grow-1">
                                    <label for="customer_chat_body" class="visually-hidden">Message</label>
                                    <input
                                        type="text"
                                        id="customer_chat_body"
                                        name="body"
                                        value="{{ old('body') }}"
                                        placeholder="Write a message to your mechanic..."
                                        class="form-control gopit-input @if($errors->chatMessage->has('body')) is-invalid @endif"
                                        required
                                    >
                                    @if ($errors->chatMessage->has('body'))
                                        <div class="invalid-feedback">{{ $errors->chatMessage->first('body') }}</div>
                                    @endif
                                </div>
                                <button type="submit" class="btn gopit-cta-btn flex-shrink-0" data-loading-label="Sending...">
                                    Send
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const chatModalEl = document.getElementById('customerChatModal');
        const chatThread = document.getElementById('customerChatThread');

        if (chatModalEl) {
            chatModalEl.addEventListener('shown.bs.modal', () => {
                if (chatThread) {
                    chatThread.scrollTop = chatThread.scrollHeight;
                }
            });

            @if (session('openChatModal') || $errors->chatMessage->any())
                new bootstrap.Modal(chatModalEl).show();
            @endif
        }
    });
</script>
@endpush
