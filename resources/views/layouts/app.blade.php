@php
    $navUser = Auth::user();
    $navMotorcycles = $motorcycles ?? ($navUser ? $navUser->motorcycles()->with('latestCompletedBooking')->orderBy('id')->get() : collect());
    $navSelectedId = $selectedMotorcycle?->id ?? $navMotorcycles->first()?->id;
    $navBookings = $bookings ?? ($navUser
        ? \App\Models\Booking::with(['motorcycle', 'mechanic'])
            ->whereIn('motorcycle_id', $navMotorcycles->pluck('id'))
            ->orderByDesc('booking_date')
            ->orderByDesc('id')
            ->get()
        : collect());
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

    <main class="gopit-main py-4 py-md-5">
        <div class="gopit-container">
            @yield('content')
        </div>
    </main>

    <x-footer />

    @auth
        <div class="modal fade" id="bookServiceModal" tabindex="-1" aria-labelledby="bookServiceModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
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
                            <button
                                type="button"
                                class="btn gopit-cta-btn"
                                data-bs-dismiss="modal"
                                data-bs-toggle="modal"
                                data-bs-target="#addMotorcycleModal"
                            >
                                Add New Motorcycle
                            </button>
                        </div>
                    @else
                        <form action="{{ route('customer.bookings.store') }}" method="POST" data-loading-form>
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="booking_motorcycle_id" class="form-label gopit-label">Motorcycle</label>
                                    <select
                                        id="booking_motorcycle_id"
                                        name="motorcycle_id"
                                        class="form-select gopit-input @if($errors->bookService->has('motorcycle_id')) is-invalid @endif"
                                        required
                                    >
                                        <option value="" disabled @selected(!old('motorcycle_id'))>Select a motorcycle</option>
                                        @foreach ($navMotorcycles as $bike)
                                            <option value="{{ $bike->id }}" @selected((string) old('motorcycle_id') === (string) $bike->id)>
                                                {{ $bike->plate_number }} ({{ $bike->brand }} {{ $bike->model }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->bookService->has('motorcycle_id'))
                                        <div class="invalid-feedback">{{ $errors->bookService->first('motorcycle_id') }}</div>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label for="booking_date" class="form-label gopit-label">Preferred Date</label>
                                    <input
                                        type="date"
                                        id="booking_date"
                                        name="booking_date"
                                        min="{{ now()->toDateString() }}"
                                        value="{{ old('booking_date', now()->toDateString()) }}"
                                        class="form-control gopit-input @if($errors->bookService->has('booking_date')) is-invalid @endif"
                                        required
                                    >
                                    @if ($errors->bookService->has('booking_date'))
                                        <div class="invalid-feedback">{{ $errors->bookService->first('booking_date') }}</div>
                                    @endif
                                </div>

                                <div class="mb-0">
                                    <label for="booking_complaint" class="form-label gopit-label">Service Notes / Complaint</label>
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

        <div class="modal fade" id="serviceHistoryModal" tabindex="-1" aria-labelledby="serviceHistoryModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content gopit-modal-content">
                    <div class="modal-header gopit-modal-header">
                        <h2 class="modal-title h5 fw-bold gopit-text-ink" id="serviceHistoryModalLabel">Service History</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @if ($navBookings->isEmpty())
                            <div class="text-center py-4">
                                <p class="fw-semibold gopit-text-ink mb-1">No service bookings yet</p>
                                <p class="small gopit-text-muted mb-0">
                                    Your past and upcoming bookings will appear here once you book a service slot.
                                </p>
                            </div>
                        @else
                            <div class="d-flex flex-column gap-3">
                                @foreach ($navBookings as $booking)
                                    <div class="p-3 rounded-3 border" style="border-color: var(--gopit-border) !important; background-color: var(--gopit-surface);">
                                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                                            <div>
                                                <div class="fw-bold gopit-text-ink">
                                                    {{ $booking->motorcycle?->plate_number }}
                                                </div>
                                                <div class="small gopit-text-muted">
                                                    {{ $booking->booking_date?->format('d M Y') }} · Queue #{{ $booking->queue_number }}
                                                </div>
                                            </div>
                                            <span class="badge text-bg-dark text-uppercase">{{ str_replace('_', ' ', $booking->status) }}</span>
                                        </div>

                                        @if ($booking->complaint)
                                            <p class="small gopit-text-ink mb-1">{{ $booking->complaint }}</p>
                                        @endif

                                        @if ($booking->mechanic_notes || $booking->odometer !== null)
                                            <div class="small gopit-text-muted">
                                                @if ($booking->odometer !== null)
                                                    Odometer: {{ number_format($booking->odometer, 0, ',', '.') }} km
                                                @endif
                                                @if ($booking->odometer !== null && $booking->mechanic_notes)
                                                    ·
                                                @endif
                                                @if ($booking->mechanic_notes)
                                                    {{ $booking->mechanic_notes }}
                                                @endif
                                            </div>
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
                    <div class="modal-footer gopit-modal-footer justify-content-between">
                        <button
                            type="button"
                            class="btn gopit-cta-btn"
                            data-bs-dismiss="modal"
                            data-bs-toggle="modal"
                            data-bs-target="#addMotorcycleModal"
                        >
                            Add New Motorcycle
                        </button>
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
    @endauth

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

            @if ($errors->bookService->any())
                const bookModalEl = document.getElementById('bookServiceModal');
                if (bookModalEl) {
                    new bootstrap.Modal(bookModalEl).show();
                }
            @endif

            @if ($errors->addMotorcycle->any())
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
