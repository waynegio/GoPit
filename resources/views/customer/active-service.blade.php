@extends('layouts.app')

@section('title', 'Active Service - GoPit')

@push('styles')
<style>
    .gopit-panel {
        padding: 1.25rem;
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.85rem;
    }

    .gopit-panel__heading {
        color: var(--gopit-ink);
        font-size: 1.1rem;
        font-weight: 700;
    }

    .gopit-active-service-controls {
        width: min(100%, 27rem);
    }

    .gopit-active-service-motorcycle-field {
        flex: 1 1 16rem;
        min-width: 0;
    }

    .gopit-active-service-motorcycle-select {
        width: 100%;
        min-width: 0;
        padding-right: 2.75rem;
        text-overflow: ellipsis;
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

    .gopit-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.25rem 0.65rem;
        font-size: 0.74rem;
        font-weight: 600;
        background-color: #fdf2e3;
        border: 1px solid #f3d8a8;
        border-radius: 999px;
        color: #8a5000;
    }

    .gopit-slot {
        color: var(--gopit-muted);
        font-size: 0.9rem;
    }

    .gopit-slot strong {
        color: var(--gopit-ink);
    }

    .gopit-message-section {
        margin-top: 1.5rem;
        padding-top: 1rem;
        border-top: 1px solid var(--gopit-border);
    }

    .gopit-message-section__heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
    }

    .gopit-message-section__title {
        color: var(--gopit-ink);
        font-size: 0.95rem;
        font-weight: 800;
    }

    .gopit-message-section__mechanic {
        color: var(--gopit-muted);
        font-size: 0.78rem;
    }

    .gopit-message-list {
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
        max-height: 360px;
        margin-bottom: 0.75rem;
        overflow-y: auto;
    }

    .gopit-message {
        align-self: flex-start;
        width: fit-content;
        max-width: 88%;
        padding: 0.65rem 0.85rem;
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.6rem;
    }

    .gopit-message--mine {
        align-self: flex-end;
        background-color: #fdecee;
        border-color: #f6c7cc;
    }

    .gopit-message__meta {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.15rem;
    }

    .gopit-message__sender {
        color: var(--gopit-ink);
        font-size: 0.76rem;
        font-weight: 700;
    }

    .gopit-message__time {
        flex-shrink: 0;
        color: var(--gopit-muted);
        font-size: 0.68rem;
    }

    .gopit-message__body {
        color: var(--gopit-ink);
        font-size: 0.88rem;
        line-height: 1.45;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .gopit-message-empty,
    .gopit-empty-box {
        padding: 1.25rem;
        color: var(--gopit-muted);
        background-color: var(--gopit-surface);
        border: 1px dashed var(--gopit-border);
        border-radius: 0.75rem;
    }

    .gopit-message-empty {
        font-size: 0.85rem;
    }

    .gopit-empty-box {
        text-align: center;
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
            <a href="{{ route('customer.dashboard') }}" class="btn gopit-outline-btn mb-3">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to dashboard
            </a>
            <h1 class="h3 fw-bold gopit-text-ink mb-1">Active Service</h1>
            <p class="small gopit-text-muted mb-0">Follow service progress and message the assigned mechanic.</p>
        </div>
        @if ($motorcycles->isNotEmpty())
            <form action="{{ route('customer.active-service') }}" method="GET" class="gopit-active-service-controls d-flex flex-wrap align-items-end gap-2">
                <div class="gopit-active-service-motorcycle-field">
                    <label for="active_service_motorcycle" class="form-label gopit-label small mb-1">Motorcycle</label>
                    <select id="active_service_motorcycle" name="motorcycle" class="form-select gopit-input gopit-active-service-motorcycle-select">
                        @foreach ($motorcycles as $motorcycle)
                            <option value="{{ $motorcycle->id }}" @selected($selectedMotorcycle?->id === $motorcycle->id)>
                                {{ $motorcycle->brand }} {{ $motorcycle->model }} ({{ $motorcycle->plate_number }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn gopit-outline-btn">View Service</button>
            </form>
        @endif
    </div>

    @if (!$selectedMotorcycle)
        <section class="gopit-panel">
            <div class="gopit-empty-box">
                <h2 class="h5 fw-bold gopit-text-ink mb-2">No motorcycles registered</h2>
                <p class="small mb-3">Add a motorcycle before booking a service.</p>
                <a href="{{ route('customer.dashboard') }}" class="btn gopit-cta-btn">Go to dashboard</a>
            </div>
        </section>
    @elseif (!$activeBooking)
        <section
            class="gopit-panel"
            data-booking-poll-url="{{ route('customer.active-booking.poll', $selectedMotorcycle) }}"
            data-booking-id=""
            data-booking-status=""
            data-booking-mechanic-id=""
        >
            <div class="gopit-empty-box">
                <h2 class="h5 fw-bold gopit-text-ink mb-2">No active service</h2>
                <p class="small mb-3">
                    {{ $selectedMotorcycle->brand }} {{ $selectedMotorcycle->model }} has no pending or in-progress booking right now.
                </p>
                <button type="button" class="btn gopit-cta-btn" data-bs-toggle="modal" data-bs-target="#bookServiceModal">
                    Book a service
                </button>
            </div>
        </section>
    @else
        @php
            $stepOrder = ['pending' => 0, 'confirmed' => 1, 'in_progress' => 2, 'completed' => 3];
            $currentStep = $stepOrder[$activeBooking->status] ?? 0;
        @endphp

        <section
            class="gopit-panel"
            aria-labelledby="active-booking-heading"
            data-booking-poll-url="{{ route('customer.active-booking.poll', $selectedMotorcycle) }}"
            data-booking-id="{{ $activeBooking->id }}"
            data-booking-status="{{ $activeBooking->status }}"
            data-booking-mechanic-id="{{ $activeBooking->mechanic_id ?? '' }}"
        >
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
                <div>
                    <h2 class="gopit-panel__heading mb-1" id="active-booking-heading">
                        Queue #{{ $activeBooking->queue_number }}
                    </h2>
                    <p class="small gopit-text-muted mb-0">
                        {{ $selectedMotorcycle->brand }} {{ $selectedMotorcycle->model }} · {{ $selectedMotorcycle->plate_number }}
                    </p>
                </div>
                <span class="gopit-chip" data-booking-status-chip>{{ ucwords(str_replace('_', ' ', $activeBooking->status)) }}</span>
            </div>

            <ol class="gopit-progress list-unstyled mb-4" aria-label="Service progress" data-booking-progress>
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

            <div class="gopit-slot mb-2">
                Service date:
                <strong>
                    {{ $activeBooking->booking_date?->format('d M Y') }}
                    @if ($activeBooking->booking_time)
                        at {{ substr($activeBooking->booking_time, 0, 5) }}
                    @endif
                </strong>
            </div>
            <p class="small gopit-text-muted mb-0"><strong class="gopit-text-ink">Complaints:</strong> {{ $activeBooking->complaint ?: '-' }}</p>

            <div class="mt-4">
                <h3 class="h6 fw-bold gopit-text-ink mb-2">Spareparts Added</h3>
                @if ($activeBooking->bookingSpareparts->isNotEmpty())
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        @foreach ($activeBooking->bookingSpareparts as $item)
                            <li class="d-flex justify-content-between align-items-start gap-3">
                                <span class="fw-semibold gopit-text-ink">{{ $item->sparepart?->name ?? 'Sparepart unavailable' }}</span>
                                <span class="small gopit-text-muted text-end text-nowrap">
                                    x{{ $item->quantity }} · Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="small gopit-text-muted mb-0">No spareparts have been added to this booking yet.</p>
                @endif
            </div>

            <section class="gopit-message-section" aria-labelledby="mechanic-message-heading">
                <div class="gopit-message-section__heading">
                    <h3 class="gopit-message-section__title mb-0" id="mechanic-message-heading">Messages</h3>
                    @if ($activeBooking->mechanic)
                        <span class="gopit-message-section__mechanic">with {{ $activeBooking->mechanic->name }}</span>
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
                        <div class="gopit-message-empty" data-chat-empty>
                            {{ $activeBooking->mechanic ? 'No messages yet. Send the mechanic a message about this service.' : 'A mechanic has not been assigned yet. Messaging will be available after assignment.' }}
                        </div>
                    @endif
                </div>

                @if ($activeBooking->mechanic_id)
                    <form action="{{ route('customer.messages.store') }}" method="POST" data-loading-form>
                        @csrf
                        <input type="hidden" name="mechanic_id" value="{{ $activeBooking->mechanic_id }}">
                        <input type="hidden" name="motorcycle_id" value="{{ $selectedMotorcycle->id }}">

                        <label for="customer_chat_body" class="form-label gopit-label small">Message Mechanic</label>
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

                        <button type="submit" class="btn gopit-cta-btn w-100" data-loading-label="Sending...">Send Message</button>
                    </form>
                @endif
            </section>
        </section>
    @endif
@endsection
