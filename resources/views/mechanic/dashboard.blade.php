@extends('layouts.app')

@section('title', 'Mechanic Dashboard - GoPit')

@push('styles')
<style>
    .gopit-panel {
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.85rem;
        padding: 1.5rem;
    }

    .gopit-panel__heading {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--gopit-ink);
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
        font-size: 1.65rem;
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
        min-height: 40px;
        padding: 0.4rem 0.85rem;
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

    .gopit-queue-item {
        border: 1px solid var(--gopit-border);
        border-radius: 0.75rem;
        padding: 1rem 1.1rem;
        background-color: var(--gopit-surface);
    }

    .gopit-queue-item--selected {
        background-color: #ffffff;
        border-color: var(--gopit-red);
        box-shadow: 0 0 0 2px rgba(225, 29, 42, 0.14);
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

    .gopit-plate-tag {
        display: inline-flex;
        align-items: center;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        padding: 0.2rem 0.55rem;
        border-radius: 0.4rem;
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        color: var(--gopit-ink);
    }

    .gopit-empty-box {
        background-color: var(--gopit-surface);
        border: 1px dashed var(--gopit-border);
        border-radius: 0.75rem;
        padding: 1.5rem;
        text-align: center;
    }

    .gopit-chat-list {
        max-height: 220px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
    }

    .gopit-chat-msg {
        padding: 0.65rem 0.85rem;
        border-radius: 0.6rem;
        font-size: 0.88rem;
        border: 1px solid var(--gopit-border);
        background-color: var(--gopit-surface);
    }

    .gopit-chat-msg--mine {
        background-color: #ffffff;
        border-color: #d4d6dc;
    }

    .gopit-table {
        width: 100%;
        border-collapse: collapse;
    }

    .gopit-table th {
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--gopit-muted);
        text-align: left;
        padding: 0.65rem 0.75rem;
        border-bottom: 1px solid var(--gopit-border);
        white-space: nowrap;
    }

    .gopit-table td {
        font-size: 0.9rem;
        color: var(--gopit-ink);
        padding: 0.75rem;
        border-bottom: 1px solid var(--gopit-border);
        white-space: nowrap;
    }

    .gopit-table tr:last-child td {
        border-bottom: 0;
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

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold gopit-text-ink mb-1">Workshop Queue</h1>
            <p class="small gopit-text-muted mb-0">Manage customer bookings, update service progress, assign spareparts, and message bike owners.</p>
        </div>

        <button
            type="button"
            class="btn gopit-outline-btn btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#addSparepartModal"
        >
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Add Sparepart
        </button>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="gopit-stat-card">
                <div class="gopit-stat-card__label mb-1">Pending Queue</div>
                <div class="gopit-stat-card__value">{{ $statusCounts['pending'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="gopit-stat-card">
                <div class="gopit-stat-card__label mb-1">Active Services</div>
                <div class="gopit-stat-card__value">{{ $statusCounts['confirmed'] + $statusCounts['in_progress'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="gopit-stat-card">
                <div class="gopit-stat-card__label mb-1">Completed Today</div>
                <div class="gopit-stat-card__value">{{ $completedTodayCount }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="gopit-stat-card">
                <div class="gopit-stat-card__label mb-1">Spareparts Catalog</div>
                <div class="gopit-stat-card__value">{{ $spareparts->count() }}</div>
            </div>
        </div>
    </div>

    <nav class="gopit-filter-bar mb-4" aria-label="Booking status filter">
        @foreach ([
            'all' => 'All',
            'pending' => 'Pending',
            'confirmed' => 'Confirmed',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
        ] as $key => $label)
            <a
                href="{{ route('mechanic.dashboard', $key === 'all' ? [] : ['status' => $key]) }}"
                class="gopit-filter-link {{ $statusFilter === $key ? 'gopit-filter-link--active' : '' }}"
            >
                <span>{{ $label }}</span>
                <span>({{ $statusCounts[$key] }})</span>
            </a>
        @endforeach
    </nav>

    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-7">
            <section class="gopit-panel" aria-labelledby="queue-list-heading">
                <h2 class="gopit-panel__heading mb-3" id="queue-list-heading">Service Bookings</h2>

                @if ($bookings->isEmpty())
                    <div class="gopit-empty-box">
                        <p class="fw-semibold gopit-text-ink mb-1">No bookings found</p>
                        <p class="small gopit-text-muted mb-0">
                            There are no bookings matching the selected status filter.
                        </p>
                    </div>
                @else
                    <div class="d-flex flex-column gap-3">
                        @foreach ($bookings as $booking)
                            @php
                                $isSelected = $selectedBooking && $selectedBooking->id === $booking->id;
                                $chipClass = match ($booking->status) {
                                    'completed' => 'gopit-chip--done',
                                    'confirmed', 'in_progress' => 'gopit-chip--progress',
                                    'cancelled' => 'gopit-chip--cancelled',
                                    default => 'gopit-chip--pending',
                                };
                            @endphp
                            <article class="gopit-queue-item {{ $isSelected ? 'gopit-queue-item--selected' : '' }}">
                                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                                    <div>
                                        <div class="fw-bold gopit-text-ink">
                                            Queue #{{ $booking->queue_number }} · {{ $booking->motorcycle?->brand }} {{ $booking->motorcycle?->model }}
                                        </div>
                                        <div class="small gopit-text-muted">
                                            {{ $booking->booking_date?->format('d M Y') }} · {{ $booking->motorcycle?->user?->name ?? 'Customer' }}
                                            @if ($booking->motorcycle?->user?->phone)
                                                ({{ $booking->motorcycle->user->phone }})
                                            @endif
                                        </div>
                                    </div>

                                    <span class="gopit-chip {{ $chipClass }}">
                                        {{ ucwords(str_replace('_', ' ', $booking->status)) }}
                                    </span>
                                </div>

                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                    <div class="d-flex flex-wrap align-items-center gap-2 min-w-0">
                                        <span class="gopit-plate-tag">{{ $booking->motorcycle?->plate_number }}</span>
                                        @if ($booking->complaint)
                                            <span class="small gopit-text-muted text-truncate">{{ $booking->complaint }}</span>
                                        @endif
                                    </div>

                                    <a
                                        href="{{ route('mechanic.dashboard', array_filter(['status' => $statusFilter === 'all' ? null : $statusFilter, 'booking' => $booking->id])) }}"
                                        class="btn {{ $isSelected ? 'gopit-cta-btn' : 'gopit-outline-btn' }} btn-sm"
                                    >
                                        {{ $isSelected ? 'Selected' : 'Manage' }}
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <div class="col-12 col-lg-5">
            <section class="gopit-panel" aria-labelledby="booking-detail-heading">
                @if (!$selectedBooking)
                    <h2 class="gopit-panel__heading mb-3" id="booking-detail-heading">Booking Details</h2>
                    <div class="gopit-empty-box">
                        <p class="fw-semibold gopit-text-ink mb-1">No booking selected</p>
                        <p class="small gopit-text-muted mb-0">
                            Select a booking from the queue to update its status, attach spareparts, or message the customer.
                        </p>
                    </div>
                @else
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <h2 class="gopit-panel__heading mb-0" id="booking-detail-heading">
                                Queue #{{ $selectedBooking->queue_number }}
                            </h2>
                            <div class="small gopit-text-muted">
                                {{ $selectedBooking->motorcycle?->brand }} {{ $selectedBooking->motorcycle?->model }} · {{ $selectedBooking->motorcycle?->plate_number }}
                            </div>
                        </div>
                        <span class="gopit-plate-tag">{{ $selectedBooking->booking_date?->format('d M Y') }}</span>
                    </div>

                    <div class="p-3 rounded-3 border mb-3" style="border-color: var(--gopit-border) !important; background-color: var(--gopit-surface);">
                        <div class="small fw-semibold gopit-text-ink">
                            Customer: {{ $selectedBooking->motorcycle?->user?->name }}
                        </div>
                        <div class="small gopit-text-muted">
                            {{ $selectedBooking->motorcycle?->user?->email }}
                            @if ($selectedBooking->motorcycle?->user?->phone)
                                · {{ $selectedBooking->motorcycle->user->phone }}
                            @endif
                        </div>
                        @if ($selectedBooking->complaint)
                            <div class="small gopit-text-ink mt-2">
                                <strong>Complaint:</strong> {{ $selectedBooking->complaint }}
                            </div>
                        @endif
                    </div>

                    <form action="{{ route('mechanic.bookings.update', $selectedBooking) }}" method="POST" class="mb-4" data-loading-form>
                        @csrf
                        @method('PATCH')

                        <div class="row g-2 mb-2">
                            <div class="col-12 col-sm-6">
                                <label for="booking_status" class="form-label gopit-label small">Status</label>
                                <select
                                    id="booking_status"
                                    name="status"
                                    class="form-select gopit-input @if($errors->updateBooking->has('status')) is-invalid @endif"
                                    required
                                >
                                    @foreach (['pending' => 'Pending', 'confirmed' => 'Confirmed', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $value => $label)
                                        <option value="{{ $value }}" @selected(old('status', $selectedBooking->status) === $value)>{{ $label }}</option>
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
                                    value="{{ old('odometer', $selectedBooking->odometer) }}"
                                    placeholder="e.g. 12500"
                                    class="form-control gopit-input @if($errors->updateBooking->has('odometer')) is-invalid @endif"
                                >
                                @if ($errors->updateBooking->has('odometer'))
                                    <div class="invalid-feedback">{{ $errors->updateBooking->first('odometer') }}</div>
                                @endif
                            </div>
                        </div>

                        <div class="mb-2">
                            <label for="mechanic_notes" class="form-label gopit-label small">Mechanic Notes</label>
                            <textarea
                                id="mechanic_notes"
                                name="mechanic_notes"
                                rows="2"
                                placeholder="Describe work done or recommendations..."
                                class="form-control gopit-input @if($errors->updateBooking->has('mechanic_notes')) is-invalid @endif"
                            >{{ old('mechanic_notes', $selectedBooking->mechanic_notes) }}</textarea>
                            @if ($errors->updateBooking->has('mechanic_notes'))
                                <div class="invalid-feedback">{{ $errors->updateBooking->first('mechanic_notes') }}</div>
                            @endif
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-12 col-sm-6">
                                <label for="next_service_date" class="form-label gopit-label small">Next Service Date</label>
                                <input
                                    type="date"
                                    id="next_service_date"
                                    name="next_service_date"
                                    value="{{ old('next_service_date', $selectedBooking->next_service_date?->toDateString()) }}"
                                    class="form-control gopit-input @if($errors->updateBooking->has('next_service_date')) is-invalid @endif"
                                >
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="next_service_km" class="form-label gopit-label small">Next Service (km)</label>
                                <input
                                    type="number"
                                    id="next_service_km"
                                    name="next_service_km"
                                    min="0"
                                    value="{{ old('next_service_km', $selectedBooking->next_service_km) }}"
                                    placeholder="e.g. 15000"
                                    class="form-control gopit-input @if($errors->updateBooking->has('next_service_km')) is-invalid @endif"
                                >
                            </div>
                        </div>

                        <button type="submit" class="btn gopit-cta-btn w-100" data-loading-label="Updating...">
                            Save Service Update
                        </button>
                    </form>

                    <hr class="my-3" style="border-color: var(--gopit-border);">

                    <h3 class="h6 fw-bold gopit-text-ink mb-2">Spareparts Used</h3>
                    @if ($selectedBooking->bookingSpareparts->isNotEmpty())
                        <div class="d-flex flex-column gap-2 mb-2">
                            @foreach ($selectedBooking->bookingSpareparts as $item)
                                <div class="d-flex justify-content-between align-items-center gap-2 p-2 rounded border" style="border-color: var(--gopit-border) !important;">
                                    <div class="small">
                                        <span class="fw-semibold gopit-text-ink">{{ $item->sparepart?->name }}</span>
                                        <span class="gopit-text-muted">x{{ $item->quantity }} · Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}</span>
                                    </div>
                                    <form action="{{ route('mechanic.bookings.spareparts.destroy', [$selectedBooking, $item]) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm gopit-outline-btn" aria-label="Remove {{ $item->sparepart?->name }}">
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="small gopit-text-muted mb-2">No spareparts attached to this booking yet.</p>
                    @endif

                    @if ($spareparts->isNotEmpty())
                        <form action="{{ route('mechanic.bookings.spareparts.store', $selectedBooking) }}" method="POST" class="row g-2 align-items-end mb-4" data-loading-form>
                            @csrf
                            <div class="col-7">
                                <label for="sparepart_id" class="form-label gopit-label small">Sparepart</label>
                                <select id="sparepart_id" name="sparepart_id" class="form-select gopit-input" required>
                                    @foreach ($spareparts as $part)
                                        <option value="{{ $part->id }}">{{ $part->name }} (Rp {{ number_format($part->price, 0, ',', '.') }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-2">
                                <label for="sparepart_qty" class="form-label gopit-label small">Qty</label>
                                <input type="number" id="sparepart_qty" name="quantity" value="1" min="1" max="100" class="form-control gopit-input" required>
                            </div>
                            <div class="col-3">
                                <button type="submit" class="btn gopit-outline-btn w-100" data-loading-label="Adding...">Add</button>
                            </div>
                        </form>
                    @endif

                    @if ($selectedBooking->motorcycle?->user)
                        <hr class="my-3" style="border-color: var(--gopit-border);">
                        <h3 class="h6 fw-bold gopit-text-ink mb-2">Customer Chat</h3>

                        @if ($selectedConversation && $selectedConversation->messages->isNotEmpty())
                            <div class="gopit-chat-list mb-2">
                                @foreach ($selectedConversation->messages as $msg)
                                    <div class="gopit-chat-msg {{ $msg->sender_id === $mechanic->id ? 'gopit-chat-msg--mine' : '' }}">
                                        <div class="small fw-semibold gopit-text-ink">{{ $msg->sender?->name }}</div>
                                        <div class="gopit-text-ink">{{ $msg->body }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="small gopit-text-muted mb-2">No messages with this customer yet.</p>
                        @endif

                        <form action="{{ route('mechanic.messages.store') }}" method="POST" class="d-flex gap-2" data-loading-form>
                            @csrf
                            <input type="hidden" name="customer_id" value="{{ $selectedBooking->motorcycle->user->id }}">
                            <input type="hidden" name="booking_id" value="{{ $selectedBooking->id }}">
                            <label for="mechanic_chat_body" class="visually-hidden">Message customer</label>
                            <input
                                type="text"
                                id="mechanic_chat_body"
                                name="body"
                                placeholder="Send update to customer..."
                                class="form-control gopit-input @if($errors->mechanicMessage->has('body')) is-invalid @endif"
                                required
                            >
                            <button type="submit" class="btn gopit-cta-btn flex-shrink-0" data-loading-label="Sending...">Send</button>
                        </form>
                    @endif
                @endif
            </section>
        </div>
    </div>

    <section class="gopit-panel" aria-labelledby="spareparts-catalog-heading">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="gopit-panel__heading mb-1" id="spareparts-catalog-heading">Spareparts Catalog</h2>
                <p class="small gopit-text-muted mb-0">Parts available to attach to service bookings.</p>
            </div>
            <button
                type="button"
                class="btn gopit-outline-btn btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#addSparepartModal"
            >
                Add Sparepart
            </button>
        </div>

        @if ($spareparts->isEmpty())
            <div class="gopit-empty-box">
                <p class="fw-semibold gopit-text-ink mb-1">No spareparts in catalog</p>
                <p class="small gopit-text-muted mb-0">Add spareparts so mechanics can attach them to customer bookings.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="gopit-table">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Description</th>
                            <th scope="col">Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($spareparts as $part)
                            <tr>
                                <td class="fw-semibold">{{ $part->name }}</td>
                                <td>{{ $part->description ?? '-' }}</td>
                                <td>Rp {{ number_format($part->price, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <div class="modal fade" id="addSparepartModal" tabindex="-1" aria-labelledby="addSparepartModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content gopit-modal-content">
                <div class="modal-header gopit-modal-header">
                    <h2 class="modal-title h5 fw-bold gopit-text-ink" id="addSparepartModalLabel">Add Sparepart</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('mechanic.spareparts.store') }}" method="POST" data-loading-form>
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="sparepart_name" class="form-label gopit-label">Part Name</label>
                            <input
                                type="text"
                                id="sparepart_name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="e.g. Yamalube Matic 0.8L"
                                class="form-control gopit-input @if($errors->storeSparepart->has('name')) is-invalid @endif"
                                required
                            >
                            @if ($errors->storeSparepart->has('name'))
                                <div class="invalid-feedback">{{ $errors->storeSparepart->first('name') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="sparepart_price" class="form-label gopit-label">Price (Rp)</label>
                            <input
                                type="number"
                                id="sparepart_price"
                                name="price"
                                min="0"
                                value="{{ old('price') }}"
                                placeholder="e.g. 55000"
                                class="form-control gopit-input @if($errors->storeSparepart->has('price')) is-invalid @endif"
                                required
                            >
                            @if ($errors->storeSparepart->has('price'))
                                <div class="invalid-feedback">{{ $errors->storeSparepart->first('price') }}</div>
                            @endif
                        </div>

                        <div class="mb-0">
                            <label for="sparepart_description" class="form-label gopit-label">Description <span class="fw-normal gopit-text-muted">(Optional)</span></label>
                            <textarea
                                id="sparepart_description"
                                name="description"
                                rows="2"
                                placeholder="Short part notes..."
                                class="form-control gopit-input @if($errors->storeSparepart->has('description')) is-invalid @endif"
                            >{{ old('description') }}</textarea>
                            @if ($errors->storeSparepart->has('description'))
                                <div class="invalid-feedback">{{ $errors->storeSparepart->first('description') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="modal-footer gopit-modal-footer">
                        <button type="button" class="btn gopit-outline-btn" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn gopit-cta-btn" data-loading-label="Saving...">Save Sparepart</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        @if ($errors->storeSparepart->any())
            const addSparepartModalEl = document.getElementById('addSparepartModal');
            if (addSparepartModalEl) {
                new bootstrap.Modal(addSparepartModalEl).show();
            }
        @endif
    });
</script>
@endpush
