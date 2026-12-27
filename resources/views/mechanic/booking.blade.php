@extends('layouts.app')

@section('title', 'Booking Details - GoPit')

@push('styles')
<style>
    .gopit-panel {
        padding: 1.25rem;
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.85rem;
    }

    .gopit-plate-tag {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.6rem;
        color: var(--gopit-ink);
        font-size: 0.8rem;
        font-weight: 700;
        background-color: var(--gopit-surface);
        border: 1px solid var(--gopit-border);
        border-radius: 0.4rem;
    }

    .gopit-chat-list {
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
        max-height: 360px;
        margin-bottom: 0.75rem;
        overflow-y: auto;
    }

    .gopit-chat-msg {
        align-self: flex-start;
        width: fit-content;
        max-width: 88%;
        padding: 0.65rem 0.85rem;
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.6rem;
    }

    .gopit-chat-msg--mine {
        align-self: flex-end;
        background-color: #fdecee;
        border-color: #f6c7cc;
    }

    .gopit-chat-msg__meta {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.15rem;
    }

    .gopit-chat-msg__sender {
        color: var(--gopit-ink);
        font-size: 0.76rem;
        font-weight: 700;
    }

    .gopit-chat-msg__time {
        flex-shrink: 0;
        color: var(--gopit-muted);
        font-size: 0.68rem;
    }

    .gopit-chat-msg__body {
        color: var(--gopit-ink);
        font-size: 0.88rem;
        line-height: 1.45;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .gopit-empty-box {
        padding: 1.25rem;
        color: var(--gopit-muted);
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
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="status">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="mb-4">
        <a href="{{ route('mechanic.dashboard') }}" class="btn gopit-outline-btn mb-3">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to dashboard
        </a>
        <h1 class="h3 fw-bold gopit-text-ink mb-1">Queue #{{ $booking->queue_number }}</h1>
        <p class="small gopit-text-muted mb-0">
            {{ $booking->motorcycle?->brand }} {{ $booking->motorcycle?->model }} · {{ $booking->motorcycle?->plate_number }}
        </p>
    </div>

    <section class="gopit-panel" aria-label="Booking details and service actions">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold gopit-text-ink mb-1">Customer and Motorcycle</h2>
                <div class="small gopit-text-muted">
                    {{ $booking->motorcycle?->user?->name }} · {{ $booking->motorcycle?->user?->email }}
                    @if ($booking->motorcycle?->user?->phone)
                        · {{ $booking->motorcycle->user->phone }}
                    @endif
                </div>
            </div>
            <span class="gopit-plate-tag">
                {{ $booking->booking_date?->format('d M Y') ?? '-' }}
                @if ($booking->booking_time)
                    · {{ substr($booking->booking_time, 0, 5) }}
                @endif
            </span>
        </div>
        @if ($booking->complaint)
            <p class="small gopit-text-ink mb-4"><strong>Complaint:</strong> {{ $booking->complaint }}</p>
        @endif

        <form action="{{ route('mechanic.bookings.update', $booking) }}" method="POST" class="mb-4" data-loading-form>
            @csrf
            @method('PATCH')

            <div class="row g-2 mb-2">
                <div class="col-12 col-sm-6">
                    <label for="booking_status" class="form-label gopit-label small">Status</label>
                    <select id="booking_status" name="status" class="form-select gopit-input @if($errors->updateBooking->has('status')) is-invalid @endif" required>
                        @foreach (['pending' => 'Pending', 'confirmed' => 'Confirmed', 'in_progress' => 'In Progress', 'completed' => 'Completed'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $booking->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @if ($errors->updateBooking->has('status'))
                        <div class="invalid-feedback">{{ $errors->updateBooking->first('status') }}</div>
                    @endif
                </div>
                <div class="col-12 col-sm-6">
                    <label for="booking_odometer" class="form-label gopit-label small">Odometer (km)</label>
                    <input
                        type="number"
                        id="booking_odometer"
                        name="odometer"
                        min="0"
                        value="{{ old('odometer', $booking->odometer) }}"
                        class="form-control gopit-input @if($errors->updateBooking->has('odometer')) is-invalid @endif"
                    >
                    @if ($errors->updateBooking->has('odometer'))
                        <div class="invalid-feedback">{{ $errors->updateBooking->first('odometer') }}</div>
                    @endif
                </div>
            </div>

            <div class="mb-2">
                <label for="mechanic_notes" class="form-label gopit-label small">Mechanic notes</label>
                <textarea id="mechanic_notes" name="mechanic_notes" rows="2" class="form-control gopit-input @if($errors->updateBooking->has('mechanic_notes')) is-invalid @endif">{{ old('mechanic_notes', $booking->mechanic_notes) }}</textarea>
                @if ($errors->updateBooking->has('mechanic_notes'))
                    <div class="invalid-feedback">{{ $errors->updateBooking->first('mechanic_notes') }}</div>
                @endif
            </div>

            <div class="row g-2 mb-3">
                <div class="col-12 col-sm-6">
                    <label for="next_service_date" class="form-label gopit-label small">Next service date</label>
                    <input
                        type="date"
                        id="next_service_date"
                        name="next_service_date"
                        value="{{ old('next_service_date', $booking->next_service_date?->toDateString()) }}"
                        class="form-control gopit-input @if($errors->updateBooking->has('next_service_date')) is-invalid @endif"
                    >
                    @if ($errors->updateBooking->has('next_service_date'))
                        <div class="invalid-feedback">{{ $errors->updateBooking->first('next_service_date') }}</div>
                    @endif
                </div>
                <div class="col-12 col-sm-6">
                    <label for="next_service_km" class="form-label gopit-label small">Next service (km)</label>
                    <input
                        type="number"
                        id="next_service_km"
                        name="next_service_km"
                        min="0"
                        value="{{ old('next_service_km', $booking->next_service_km) }}"
                        class="form-control gopit-input @if($errors->updateBooking->has('next_service_km')) is-invalid @endif"
                    >
                    @if ($errors->updateBooking->has('next_service_km'))
                        <div class="invalid-feedback">{{ $errors->updateBooking->first('next_service_km') }}</div>
                    @endif
                </div>
            </div>

            <button type="submit" class="btn gopit-cta-btn w-100" data-loading-label="Updating...">Save Service Update</button>
        </form>

        <hr class="my-4" style="border-color: var(--gopit-border);">

        <section class="mb-4" aria-labelledby="booking-parts-heading">
            <h2 class="h6 fw-bold gopit-text-ink mb-3" id="booking-parts-heading">Spareparts Used</h2>
            @if ($booking->bookingSpareparts->isNotEmpty())
                <div class="d-flex flex-column gap-2 mb-3">
                    @foreach ($booking->bookingSpareparts as $item)
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-2 rounded border" style="border-color: var(--gopit-border) !important;">
                            <div class="small">
                                <span class="fw-semibold gopit-text-ink">{{ $item->sparepart?->name }}</span>
                                <span class="gopit-text-muted">x{{ $item->quantity }} · Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}</span>
                            </div>
                            <form action="{{ route('mechanic.bookings.spareparts.destroy', [$booking, $item]) }}" method="POST" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn gopit-outline-btn" aria-label="Remove {{ $item->sparepart?->name }}">Remove</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="small gopit-text-muted mb-3">No spareparts attached to this booking yet.</p>
            @endif

            @if ($spareparts->isNotEmpty())
                <form action="{{ route('mechanic.bookings.spareparts.store', $booking) }}" method="POST" class="row g-2 align-items-end" data-loading-form>
                    @csrf
                    <div class="col-12 col-sm-7">
                        <label for="sparepart_id" class="form-label gopit-label small">Sparepart</label>
                        <select id="sparepart_id" name="sparepart_id" class="form-select gopit-input" required>
                            @foreach ($spareparts as $part)
                                <option value="{{ $part->id }}">{{ $part->name }} (Rp {{ number_format($part->price, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-sm-2">
                        <label for="sparepart_qty" class="form-label gopit-label small">Qty</label>
                        <input type="number" id="sparepart_qty" name="quantity" value="1" min="1" max="100" class="form-control gopit-input" required>
                    </div>
                    <div class="col-6 col-sm-3">
                        <button type="submit" class="btn gopit-outline-btn w-100" data-loading-label="Adding...">Add Part</button>
                    </div>
                </form>
                @if ($errors->addBookingSparepart->any())
                    <div class="alert alert-danger mt-3 mb-0" role="alert">{{ $errors->addBookingSparepart->first() }}</div>
                @endif
            @elseif ($spareparts->isEmpty())
                <p class="small gopit-text-muted mb-0">No catalog parts are available. Ask an admin to add parts.</p>
            @endif
        </section>

        @if ($booking->motorcycle?->user)
            <hr class="my-4" style="border-color: var(--gopit-border);">
            <section aria-labelledby="customer-chat-heading">
                <h2 class="h6 fw-bold gopit-text-ink mb-3" id="customer-chat-heading">Customer Chat</h2>
                <div
                    class="gopit-chat-list"
                    id="mechanic-chat-list"
                    role="log"
                    aria-live="polite"
                    aria-label="Messages with customer"
                    data-message-class="gopit-chat-msg"
                    data-own-class="gopit-chat-msg--mine"
                    data-meta-class="gopit-chat-msg__meta"
                    data-sender-class="gopit-chat-msg__sender"
                    data-time-class="gopit-chat-msg__time"
                    data-body-class="gopit-chat-msg__body"
                    data-current-user-id="{{ $mechanic->id }}"
                    data-after-id="{{ $selectedConversation?->messages?->last()?->id ?? 0 }}"
                    data-chat-poll-url="{{ route('mechanic.messages.poll', $booking) }}"
                    data-chat-status-id="mechanic-chat-poll-status"
                >
                    @if ($selectedConversation && $selectedConversation->messages->isNotEmpty())
                        @foreach ($selectedConversation->messages as $message)
                            <article class="gopit-chat-msg {{ $message->sender_id === $mechanic->id ? 'gopit-chat-msg--mine' : '' }}">
                                <div class="gopit-chat-msg__meta">
                                    <span class="gopit-chat-msg__sender">
                                        {{ $message->sender_id === $mechanic->id ? 'You' : ($message->sender?->name ?? 'Customer') }}
                                    </span>
                                    @if ($message->created_at)
                                        <time class="gopit-chat-msg__time" datetime="{{ $message->created_at->timezone('Asia/Jakarta')->toIso8601String() }}">
                                            {{ $message->created_at->timezone('Asia/Jakarta')->format('d M, H:i') }} WIB
                                        </time>
                                    @endif
                                </div>
                                <div class="gopit-chat-msg__body">{{ $message->body }}</div>
                            </article>
                        @endforeach
                    @else
                        <p class="small gopit-text-muted mb-0" data-chat-empty>No messages with this customer yet.</p>
                    @endif
                </div>
                <form action="{{ route('mechanic.messages.store') }}" method="POST" class="d-flex flex-wrap gap-2" data-loading-form>
                    @csrf
                    <input type="hidden" name="customer_id" value="{{ $booking->motorcycle->user->id }}">
                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                    <label for="mechanic_chat_body" class="visually-hidden">Message customer</label>
                    <input
                        type="text"
                        id="mechanic_chat_body"
                        name="body"
                        maxlength="1000"
                        placeholder="Send update to customer..."
                        class="form-control gopit-input flex-grow-1 @if($errors->mechanicMessage->has('body')) is-invalid @endif"
                        required
                    >
                    <button type="submit" class="btn gopit-cta-btn" data-loading-label="Sending...">Send</button>
                </form>
                @if ($errors->mechanicMessage->has('body'))
                    <div class="invalid-feedback d-block">{{ $errors->mechanicMessage->first('body') }}</div>
                @endif
            </section>
        @endif
    </section>
@endsection
