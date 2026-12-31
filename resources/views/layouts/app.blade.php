@php
    $navUser = Auth::user();
    $isCustomerUser = $navUser?->isCustomer() ?? false;
    $navMotorcycles = $isCustomerUser
        ? ($motorcycles ?? $navUser->motorcycles()->with('latestCompletedBooking')->orderBy('id')->get())
        : collect();
    $navSelectedId = $selectedMotorcycle?->id ?? $navMotorcycles->first()?->id;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GoPit')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --gopit-red: #e11d2a;
            --gopit-red-dark: #b21420;
            --gopit-ink: #14151a;
            --gopit-surface: #f4f5f7;
            --gopit-border: #e3e5e9;
            --gopit-label: #2b2d33;
            --gopit-muted: #5b5e66;
            --gopit-hero-muted: #d4d6dc;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: var(--gopit-surface);
            color: var(--gopit-ink);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        a[href],
        button:not(:disabled),
        summary,
        select,
        label[for] {
            cursor: pointer;
        }

        button:disabled {
            cursor: not-allowed;
        }

        .gopit-text-ink {
            color: var(--gopit-ink);
        }

        .gopit-text-muted {
            color: var(--gopit-muted);
        }

        .gopit-header {
            background-color: #ffffff;
            border-bottom: 1px solid var(--gopit-border);
        }

        .gopit-header__meta {
            width: 100%;
            border-top: 1px solid var(--gopit-border);
            padding-top: 0.5rem;
        }

        .gopit-header__dot {
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background-color: var(--gopit-border);
            flex-shrink: 0;
        }

        @media (min-width: 768px) {
            .gopit-header__meta {
                width: auto;
                border-top: 0;
                padding-top: 0;
                border-left: 1px solid var(--gopit-border);
                padding-left: 1rem;
            }
        }

        .gopit-brand {
            font-weight: 800;
            letter-spacing: -0.03em;
            font-size: 1.5rem;
            line-height: 1;
            color: var(--gopit-ink);
            padding: 0.35rem 0;
        }

        .gopit-brand span {
            color: var(--gopit-red);
        }

        .gopit-brand:focus-visible,
        .gopit-cta-btn:focus-visible,
        .gopit-icon-btn:focus-visible,
        .gopit-outline-btn:focus-visible,
        .gopit-profile-btn:focus-visible {
            outline: 2px solid var(--gopit-red);
            outline-offset: 2px;
        }

        .gopit-profile-btn {
            min-height: 44px;
            max-width: 100%;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 0.65rem;
            background-color: transparent;
            border: 1px solid transparent;
            border-radius: 0.6rem;
            color: var(--gopit-ink);
            font-weight: 600;
            font-size: 0.95rem;
        }

        .gopit-profile-btn:hover,
        .gopit-profile-btn:active,
        .gopit-profile-btn[aria-expanded="true"] {
            background-color: var(--gopit-surface);
            border-color: var(--gopit-border);
            color: var(--gopit-ink);
        }

        .gopit-cta-btn {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--gopit-red);
            border: 1px solid var(--gopit-red);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.92rem;
            padding: 0.5rem 1.1rem;
            border-radius: 0.6rem;
        }

        .gopit-cta-btn:hover,
        .gopit-cta-btn:active {
            background-color: var(--gopit-red-dark);
            border-color: var(--gopit-red-dark);
            color: #ffffff;
        }

        .gopit-outline-btn {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #ffffff;
            border: 1px solid var(--gopit-border);
            color: var(--gopit-ink);
            font-weight: 600;
            font-size: 0.92rem;
            padding: 0.5rem 1rem;
            border-radius: 0.6rem;
        }

        .gopit-outline-btn:hover,
        .gopit-outline-btn:active {
            background-color: var(--gopit-surface);
            border-color: var(--gopit-ink);
            color: var(--gopit-ink);
        }

        .gopit-icon-btn {
            min-width: 44px;
            min-height: 44px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--gopit-surface);
            border: 1px solid var(--gopit-border);
            border-radius: 0.6rem;
            color: var(--gopit-ink);
            font-size: 1.08rem;
        }

        .gopit-icon-btn:hover,
        .gopit-icon-btn:active {
            background-color: var(--gopit-border);
            border-color: var(--gopit-border);
            color: var(--gopit-ink);
        }

        .gopit-dropdown {
            border: 1px solid var(--gopit-border);
            border-radius: 0.6rem;
            min-width: 13rem;
            box-shadow: none;
        }

        .gopit-dropdown__header {
            border-color: var(--gopit-border) !important;
        }

        .gopit-dropdown__logout {
            min-height: 44px;
            display: flex;
            align-items: center;
            color: var(--gopit-red);
        }

        .gopit-dropdown__logout:hover {
            background-color: var(--gopit-surface);
            color: var(--gopit-red-dark);
        }

        .gopit-input {
            color: var(--gopit-ink);
            background-color: var(--gopit-surface);
            border: 1px solid var(--gopit-border);
            padding: 0.7rem 0.9rem;
            border-radius: 0.6rem;
        }

        .gopit-input:focus {
            background-color: #ffffff;
            border-color: var(--gopit-red);
            box-shadow: 0 0 0 3px rgba(225, 29, 42, 0.16);
            color: var(--gopit-ink);
        }

        .gopit-label {
            font-weight: 600;
            color: var(--gopit-label);
        }

        .gopit-modal-content {
            border: 1px solid var(--gopit-border);
            border-radius: 0.75rem;
        }

        .gopit-modal-header,
        .gopit-modal-footer {
            border-color: var(--gopit-border);
        }

        .gopit-container {
            width: 100%;
            max-width: 1440px;
            margin-inline: auto;
            padding-inline: 1.25rem;
        }

        @media (min-width: 768px) {
            .gopit-container {
                padding-inline: 4.5rem;
            }
        }

        @media (min-width: 1200px) {
            .gopit-container {
                padding-inline: 8rem;
            }
        }

        .gopit-main {
            flex: 1 0 auto;
        }

        .gopit-footer {
            background-color: #ffffff;
            border-top: 1px solid var(--gopit-border);
        }

        .gopit-footer__text {
            color: var(--gopit-muted);
        }

        .spinner-border {
            --bs-spinner-animation-speed: 1.4s;
            animation-duration: 1.4s;
        }

        .gopit-book-section-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--gopit-ink);
            margin-bottom: 0.75rem;
        }

        .gopit-select-card {
            position: relative;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            width: 100%;
            min-height: 68px;
            padding: 0.9rem 2.25rem 0.9rem 1rem;
            border: 1.5px solid var(--gopit-border);
            border-radius: 0.7rem;
            background-color: #ffffff;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .gopit-select-card:hover {
            border-color: #c5c8d0;
            background-color: var(--gopit-surface);
        }

        .gopit-select-card__icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            color: #4a4d57;
            flex-shrink: 0;
        }

        .gopit-select-card__check {
            position: absolute;
            top: 0.65rem;
            right: 0.75rem;
            font-size: 1.1rem;
            color: var(--gopit-red);
            opacity: 0;
            transition: opacity 0.15s ease;
        }

        .gopit-select-card:has(input:checked) {
            border-color: var(--gopit-red);
            background-color: #fff5f6;
        }

        .gopit-select-card:has(input:checked) .gopit-select-card__icon {
            color: var(--gopit-ink);
        }

        .gopit-select-card:has(input:checked) .gopit-select-card__check {
            opacity: 1;
        }

        .gopit-select-card:has(input:focus-visible) {
            outline: 2px solid var(--gopit-red);
            outline-offset: 2px;
        }

        .gopit-date-input {
            max-width: 240px;
        }

        .gopit-time-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.6rem;
        }

        @media (min-width: 576px) {
            .gopit-time-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        .gopit-time-slot {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0.25rem 0.5rem;
            border: 1px solid var(--gopit-border);
            border-radius: 0.55rem;
            background-color: #ffffff;
            color: var(--gopit-ink);
            font-size: 0.92rem;
            font-weight: 600;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease, color 0.15s ease;
        }

        .gopit-time-slot:hover {
            border-color: #b8bcc7;
            background-color: var(--gopit-surface);
        }

        .gopit-time-slot:has(input:checked) {
            background-color: var(--gopit-red);
            border-color: var(--gopit-red);
            color: #ffffff;
            font-weight: 700;
        }

        .gopit-time-slot:has(input:focus-visible) {
            outline: 2px solid var(--gopit-ink);
            outline-offset: 2px;
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <x-header :customer-name="$navUser?->name ?? ''" :today="$today ?? now()" />

    @if (session('status') || $errors->has('deleteSparepart'))
        <div class="toast-container position-fixed top-0 end-0 p-3" id="gopit-toast-container" style="z-index: 1080;">
            @if (session('status'))
                <div class="toast align-items-center text-bg-success border-0" role="status" aria-live="polite" aria-atomic="true" data-bs-delay="5000">
                    <div class="d-flex">
                        <div class="toast-body">{{ session('status') }}</div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            @endif

            @if ($errors->has('deleteSparepart'))
                <div class="toast align-items-center text-bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="7000">
                    <div class="d-flex">
                        <div class="toast-body">{{ $errors->first('deleteSparepart') }}</div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <main class="gopit-main py-4 py-md-5">
        <div class="gopit-container">
            @yield('content')
        </div>
    </main>

    <x-footer />

    @if ($isCustomerUser)
        <div class="modal fade" id="bookServiceModal" tabindex="-1" aria-labelledby="bookServiceModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content gopit-modal-content">
                    <div class="modal-header gopit-modal-header">
                        <h2 class="modal-title h5 fw-bold gopit-text-ink" id="bookServiceModalLabel">Book Service Slot</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    @if ($navMotorcycles->isEmpty())
                        <div class="modal-body">
                            <p class="mb-0 gopit-text-muted">
                                You need at least one registered motorcycle before booking a service slot.
                            </p>
                        </div>
                        <div class="modal-footer gopit-modal-footer">
                            <button type="button" class="btn gopit-outline-btn" data-bs-dismiss="modal">Close</button>
                        </div>
                    @else
                        @php
                            $selectedBookingBikeId = (string) old('motorcycle_id', $navSelectedId ?? $navMotorcycles->first()?->id);
                            $selectedBookingTime = (string) old('booking_time', '10:00');
                        @endphp
                        <form action="{{ route('customer.bookings.store') }}" method="POST" data-loading-form>
                            @csrf
                            <div class="modal-body">
                                <fieldset class="mb-4 border-0 p-0">
                                    <legend class="gopit-book-section-title">1. Select Motorcycle</legend>
                                    <div class="row g-2">
                                        @foreach ($navMotorcycles as $bike)
                                            <div class="col-12 col-sm-6">
                                                <label class="gopit-select-card">
                                                    <input
                                                        type="radio"
                                                        name="motorcycle_id"
                                                        value="{{ $bike->id }}"
                                                        class="visually-hidden"
                                                        @checked($selectedBookingBikeId === (string) $bike->id)
                                                        required
                                                    >
                                                    <span class="gopit-select-card__icon" aria-hidden="true">
                                                        <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                            <path d="M19 13.5a3.5 3.5 0 1 0 3.5 3.5A3.5 3.5 0 0 0 19 13.5Zm0 5a1.5 1.5 0 1 1 1.5-1.5 1.5 1.5 0 0 1-1.5 1.5ZM5.5 13.5A3.5 3.5 0 1 0 9 17a3.5 3.5 0 0 0-3.5-3.5Zm0 5A1.5 1.5 0 1 1 7 17a1.5 1.5 0 0 1-1.5 1.5Z"/>
                                                            <path d="M16.2 7.2a1 1 0 0 0-.9-.7H13a1 1 0 0 0 0 2h1.5l1 2.2c-.8.4-1.6.8-2.6.8H9.8l-.6-1.4A1.5 1.5 0 0 0 7.8 9.2H4.2a1 1 0 0 0-.9 1.4l.8 1.7a4.6 4.6 0 0 1 1.4-.3 4.5 4.5 0 0 1 4.4 3.5h4.2a4.5 4.5 0 0 1 4.4-3.5h.4l-2.7-4.8Z"/>
                                                        </svg>
                                                    </span>
                                                    <span class="min-w-0">
                                                        <span class="d-block fw-bold gopit-text-ink text-truncate">
                                                            {{ $bike->brand }} {{ $bike->model }}
                                                        </span>
                                                        <span class="d-block small gopit-text-muted">
                                                            {{ $bike->plate_number }}
                                                            @if ($bike->latestCompletedBooking?->odometer !== null)
                                                                &bull; {{ number_format($bike->latestCompletedBooking->odometer, 0, ',', '.') }} km
                                                            @endif
                                                        </span>
                                                    </span>
                                                    <i class="bi bi-check-circle-fill gopit-select-card__check" aria-hidden="true"></i>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    @if ($errors->bookService->has('motorcycle_id'))
                                        <div class="text-danger small mt-2">{{ $errors->bookService->first('motorcycle_id') }}</div>
                                    @endif
                                </fieldset>

                                <fieldset class="mb-4 border-0 p-0">
                                    <legend class="gopit-book-section-title">2. Date &amp; Available Time Slots</legend>
                                    <div class="mb-3">
                                        <label for="booking_date" class="visually-hidden">Preferred Date</label>
                                        <input
                                            type="date"
                                            id="booking_date"
                                            name="booking_date"
                                            min="{{ now()->toDateString() }}"
                                            value="{{ old('booking_date', now()->toDateString()) }}"
                                            class="form-control gopit-input gopit-date-input @if($errors->bookService->has('booking_date')) is-invalid @endif"
                                            required
                                        >
                                        @if ($errors->bookService->has('booking_date'))
                                            <div class="invalid-feedback">{{ $errors->bookService->first('booking_date') }}</div>
                                        @endif
                                    </div>

                                    <div class="gopit-time-grid" role="radiogroup" aria-label="Available time slots">
                                        @foreach (['09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00'] as $time)
                                            <label class="gopit-time-slot">
                                                <input
                                                    type="radio"
                                                    name="booking_time"
                                                    value="{{ $time }}"
                                                    class="visually-hidden"
                                                    @checked($selectedBookingTime === $time)
                                                    required
                                                >
                                                <span>{{ $time }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    @if ($errors->bookService->has('booking_time'))
                                        <div class="text-danger small mt-2">{{ $errors->bookService->first('booking_time') }}</div>
                                    @endif
                                </fieldset>

                                <div class="mb-0">
                                    <label for="booking_complaint" class="form-label gopit-book-section-title">3. Service Notes / Complaint</label>
                                    <textarea
                                        id="booking_complaint"
                                        name="complaint"
                                        rows="3"
                                        placeholder="Describe any symptoms or requested service..."
                                        class="form-control gopit-input @if($errors->bookService->has('complaint')) is-invalid @endif"
                                    >{{ old('complaint') }}</textarea>
                                    @if ($errors->bookService->has('complaint'))
                                        <div class="invalid-feedback">{{ $errors->bookService->first('complaint') }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="modal-footer gopit-modal-footer">
                                <button type="button" class="btn gopit-outline-btn" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn gopit-cta-btn" data-loading-label="Booking...">Confirm Booking</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="modal fade" id="motorcyclesListModal" tabindex="-1" aria-labelledby="motorcyclesListModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content gopit-modal-content">
                    <div class="modal-header gopit-modal-header">
                        <h2 class="modal-title h5 fw-bold gopit-text-ink" id="motorcyclesListModalLabel">My Motorcycles</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @if ($navMotorcycles->isEmpty())
                            <div class="text-center py-4">
                                <p class="fw-semibold gopit-text-ink mb-1">You have not registered a motorcycle yet</p>
                                <p class="small gopit-text-muted mb-0">
                                    Add your motorcycle to view its service schedule and book a workshop slot.
                                </p>
                            </div>
                        @else
                            <div class="d-flex flex-column gap-2">
                                @foreach ($navMotorcycles as $bike)
                                    @php
                                        $isSelected = (int) $navSelectedId === (int) $bike->id;
                                    @endphp
                                    <div
                                        class="p-3 rounded-3 border d-flex flex-wrap align-items-center justify-content-between gap-2"
                                        style="border-color: {{ $isSelected ? 'var(--gopit-ink)' : 'var(--gopit-border)' }} !important; background-color: {{ $isSelected ? '#ffffff' : 'var(--gopit-surface)' }};"
                                    >
                                        <div>
                                            <div class="fw-bold gopit-text-ink">
                                                {{ $bike->brand }} {{ $bike->model }}@if ($bike->year) ({{ $bike->year }})@endif
                                            </div>
                                            <div class="small gopit-text-muted">{{ $bike->plate_number }}</div>
                                        </div>

                                        @if ($isSelected)
                                            <span class="badge text-bg-dark">Selected</span>
                                        @else
                                            <a
                                                href="{{ route('customer.dashboard', ['motorcycle' => $bike->id]) }}"
                                                class="btn gopit-outline-btn btn-sm"
                                            >
                                                Select
                                            </a>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer gopit-modal-footer">
                        <button type="button" class="btn gopit-outline-btn" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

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
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('form[data-loading-form]').forEach((form) => {
                form.addEventListener('submit', () => {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (!submitBtn || submitBtn.disabled) return;
                    const loadingText = submitBtn.getAttribute('data-loading-label') || 'Saving...';
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>' + loadingText;
                });
            });

            document.querySelectorAll('[data-chat-poll-url]').forEach((chatList) => {
                const status = document.getElementById(chatList.dataset.chatStatusId);
                let lastMessageId = Number(chatList.dataset.afterId || 0);

                const pollMessages = async () => {
                    if (document.visibilityState === 'visible') {
                        try {
                            const url = new URL(chatList.dataset.chatPollUrl, window.location.origin);
                            url.searchParams.set('after_id', String(lastMessageId));

                            const response = await fetch(url, {
                                headers: { Accept: 'application/json' },
                                credentials: 'same-origin',
                            });

                            if (!response.ok) {
                                throw new Error('Chat polling request failed.');
                            }

                            const data = await response.json();
                            if (!Array.isArray(data.messages)) {
                                throw new Error('Chat polling response was invalid.');
                            }

                            const wasNearBottom = chatList.scrollHeight - chatList.scrollTop - chatList.clientHeight < 48;
                            let addedMessages = false;

                            data.messages.forEach((message) => {
                                const messageId = Number(message.id);
                                if (!Number.isFinite(messageId) || messageId <= lastMessageId) return;

                                const article = document.createElement('article');
                                article.classList.add(chatList.dataset.messageClass);
                                if (String(message.sender_id) === chatList.dataset.currentUserId) {
                                    article.classList.add(chatList.dataset.ownClass);
                                }

                                const meta = document.createElement('div');
                                meta.classList.add(chatList.dataset.metaClass);

                                const sender = document.createElement('span');
                                sender.classList.add(chatList.dataset.senderClass);
                                sender.textContent = String(message.sender_id) === chatList.dataset.currentUserId
                                    ? 'You'
                                    : String(message.sender_name || 'User');
                                meta.append(sender);

                                if (message.sent_at) {
                                    const time = document.createElement('time');
                                    time.classList.add(chatList.dataset.timeClass);
                                    time.textContent = String(message.sent_at);
                                    if (message.sent_at_iso) {
                                        time.dateTime = String(message.sent_at_iso);
                                    }
                                    meta.append(time);
                                }

                                const body = document.createElement('div');
                                body.classList.add(chatList.dataset.bodyClass);
                                body.textContent = String(message.body || '');
                                article.append(meta, body);

                                chatList.querySelector('[data-chat-empty]')?.remove();
                                chatList.append(article);
                                lastMessageId = messageId;
                                addedMessages = true;
                            });

                            chatList.dataset.afterId = String(lastMessageId);
                            if (addedMessages && wasNearBottom) {
                                chatList.scrollTop = chatList.scrollHeight;
                            }

                            if (status) {
                                status.textContent = 'Chat updates automatically.';
                                status.classList.remove('text-danger');
                            }
                        } catch {
                            if (status) {
                                status.textContent = 'Chat update failed. Check your connection or reload the page.';
                                status.classList.add('text-danger');
                            }
                        }
                    }

                    window.setTimeout(pollMessages, 2000);
                };

                pollMessages();
            });

            document.querySelectorAll('#gopit-toast-container .toast').forEach((toastEl) => {
                bootstrap.Toast.getOrCreateInstance(toastEl).show();
            });

            document.querySelectorAll('[data-booking-poll-url]').forEach((bookingBox) => {
                let currentBookingId = bookingBox.dataset.bookingId || '';
                let currentStatus = bookingBox.dataset.bookingStatus || '';
                let currentMechanicId = bookingBox.dataset.bookingMechanicId || '';

                const pollBookingStatus = async () => {
                    if (document.visibilityState === 'visible') {
                        try {
                            const url = new URL(bookingBox.dataset.bookingPollUrl, window.location.origin);
                            if (currentBookingId) {
                                url.searchParams.set('booking_id', currentBookingId);
                            }

                            const response = await fetch(url, {
                                headers: { Accept: 'application/json' },
                                credentials: 'same-origin',
                            });

                            if (response.ok) {
                                const data = await response.json();
                                const nextBooking = data.booking;

                                if (!nextBooking) {
                                    if (currentBookingId) {
                                        window.location.reload();
                                        return;
                                    }
                                } else {
                                    const nextId = String(nextBooking.id);
                                    const nextStatus = String(nextBooking.status || '');
                                    const nextMechanicId = nextBooking.mechanic_id ? String(nextBooking.mechanic_id) : '';
                                    const terminalChange = (nextStatus === 'completed' || nextStatus === 'cancelled') && currentStatus !== nextStatus;
                                    const assignmentChanged = nextMechanicId !== currentMechanicId;
                                    const newBookingAppeared = !currentBookingId && nextId;

                                    if (terminalChange || assignmentChanged || newBookingAppeared || nextId !== currentBookingId) {
                                        window.location.reload();
                                        return;
                                    }

                                    if (nextStatus !== currentStatus) {
                                        currentStatus = nextStatus;
                                        bookingBox.dataset.bookingStatus = nextStatus;

                                        const statusChip = bookingBox.querySelector('[data-booking-status-chip]');
                                        if (statusChip) {
                                            statusChip.textContent = nextBooking.status_label || nextStatus;
                                        }

                                        const progressList = bookingBox.querySelector('[data-booking-progress]');
                                        if (progressList) {
                                            const stepIndex = Number(nextBooking.step_index ?? 0);
                                            progressList.querySelectorAll('[data-step-index]').forEach((stepEl) => {
                                                const idx = Number(stepEl.dataset.stepIndex);
                                                stepEl.classList.toggle('gopit-progress__step--done', idx < stepIndex);
                                                stepEl.classList.toggle('gopit-progress__step--current', idx === stepIndex);
                                                if (idx === stepIndex) {
                                                    stepEl.setAttribute('aria-current', 'step');
                                                } else {
                                                    stepEl.removeAttribute('aria-current');
                                                }
                                            });
                                        }
                                    }
                                }
                            }
                        } catch {
                            // Keep polling silently on transient network issues.
                        }
                    }

                    window.setTimeout(pollBookingStatus, 2500);
                };

                window.setTimeout(pollBookingStatus, 2500);
            });

            @if ($isCustomerUser && $errors->bookService->any())
                const bookModalEl = document.getElementById('bookServiceModal');
                if (bookModalEl) {
                    new bootstrap.Modal(bookModalEl).show();
                }
            @endif

            @if ($isCustomerUser && $errors->addMotorcycle->any())
                const addMotoModalEl = document.getElementById('addMotorcycleModal');
                if (addMotoModalEl) {
                    new bootstrap.Modal(addMotoModalEl).show();
                }
            @endif
        });
    </script>
    @stack('scripts')
</body>
</html>
