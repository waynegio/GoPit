@props([
    'customerName' => Auth::user()?->name ?? '',
    'today' => now(),
])

<header class="gopit-header">
    <div class="gopit-container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 gap-md-3 py-2 py-md-3">
            <a href="{{ Auth::user()?->isAdmin() ? route('admin.dashboard') : (Auth::user()?->isMechanic() ? route('mechanic.dashboard') : route('customer.dashboard')) }}" class="gopit-brand text-decoration-none flex-shrink-0 order-1">
                Go<span>Pit</span>
            </a>

            @if ($customerName !== '')
                <div class="gopit-header__meta order-3 order-md-2 d-flex align-items-center justify-content-between justify-content-md-start gap-2 gap-md-3 min-w-0">
                    <div class="dropdown min-w-0">
                        <button
                            type="button"
                            class="btn gopit-profile-btn dropdown-toggle"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            aria-label="Profile menu for {{ $customerName }}"
                        >
                            <span class="text-truncate">Hello, {{ $customerName }}!</span>
                        </button>

                        <ul class="dropdown-menu gopit-dropdown mt-2">
                            @auth
                                <li class="px-3 py-2 border-bottom gopit-dropdown__header">
                                    <div class="fw-semibold small gopit-text-ink">{{ Auth::user()->name }}</div>
                                    <div class="gopit-text-muted" style="font-size: 0.8rem;">{{ Auth::user()->email }}</div>
                                </li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="dropdown-item small fw-semibold py-2 gopit-dropdown__logout">
                                            <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Sign out
                                        </button>
                                    </form>
                                </li>
                            @endauth
                        </ul>
                    </div>

                    <span class="d-none d-md-inline-block gopit-header__dot" aria-hidden="true"></span>

                    <time datetime="{{ $today->toDateString() }}" class="small gopit-text-muted text-nowrap">
                        {{ $today->format('D, d M Y') }}
                    </time>
                </div>
            @endif

            @if (Auth::user()?->isAdmin())
                <nav class="d-flex flex-wrap align-items-center gap-2 flex-shrink-1 w-100 w-md-auto order-2 order-md-3 ms-md-auto" aria-label="Admin navigation">
                    <span class="badge text-bg-dark px-2 py-2">Admin</span>
                    <a href="{{ route('admin.dashboard') }}" class="btn {{ request()->routeIs('admin.dashboard') ? 'gopit-outline-btn border-dark' : 'gopit-outline-btn' }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                        Overview
                    </a>
                    <a href="{{ route('admin.mechanics.index') }}" class="btn {{ request()->routeIs('admin.mechanics.*') ? 'gopit-outline-btn border-dark' : 'gopit-outline-btn' }}" @if (request()->routeIs('admin.mechanics.*')) aria-current="page" @endif>
                        Mechanics
                    </a>
                    <a href="{{ route('admin.spareparts.index') }}" class="btn {{ request()->routeIs('admin.spareparts.*') ? 'gopit-outline-btn border-dark' : 'gopit-outline-btn' }}" @if (request()->routeIs('admin.spareparts.*')) aria-current="page" @endif>
                        Spareparts
                    </a>
                    <a href="{{ route('admin.customers.index') }}" class="btn {{ request()->routeIs('admin.customers.*') ? 'gopit-outline-btn border-dark' : 'gopit-outline-btn' }}" @if (request()->routeIs('admin.customers.*')) aria-current="page" @endif>
                        Customers
                    </a>
                    <a href="{{ route('admin.bookings.index') }}" class="btn {{ request()->routeIs('admin.bookings.*') ? 'gopit-outline-btn border-dark' : 'gopit-outline-btn' }}" @if (request()->routeIs('admin.bookings.*')) aria-current="page" @endif>
                        Booking History
                    </a>
                </nav>
            @elseif (Auth::user()?->isMechanic())
                <nav class="d-flex align-items-center gap-2 flex-shrink-0 order-2 order-md-3 ms-md-auto" aria-label="Mechanic navigation">
                    <a href="{{ route('mechanic.spareparts.index') }}" class="btn gopit-cta-btn" @if (request()->routeIs('mechanic.spareparts.*')) aria-current="page" @endif>
                        View Spareparts
                    </a>
                </nav>
            @else
                <nav class="d-flex align-items-center gap-2 flex-shrink-0 order-2 order-md-3 ms-md-auto" aria-label="Customer navigation">
                    <a
                        href="{{ route('customer.active-service') }}"
                        class="btn {{ request()->routeIs('customer.active-service') ? 'gopit-outline-btn border-dark' : 'gopit-icon-btn' }}"
                        aria-label="Active service"
                        title="Active service"
                        @if (request()->routeIs('customer.active-service')) aria-current="page" @endif
                    >
                        <i class="bi bi-tools" aria-hidden="true"></i>
                        @if (request()->routeIs('customer.active-service'))
                            <span class="ms-2 d-none d-sm-inline">Active Service</span>
                        @endif
                    </a>

                    <a
                        href="{{ route('customer.history') }}"
                        class="btn {{ request()->routeIs('customer.history') ? 'gopit-outline-btn border-dark' : 'gopit-icon-btn' }}"
                        aria-label="Service history"
                        title="Service history"
                        @if (request()->routeIs('customer.history')) aria-current="page" @endif
                    >
                        <i class="bi bi-clock-history" aria-hidden="true"></i>
                        @if (request()->routeIs('customer.history'))
                            <span class="ms-2 d-none d-sm-inline">History</span>
                        @endif
                    </a>

                    <button
                        type="button"
                        class="btn gopit-cta-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#bookServiceModal"
                    >
                        Book Service
                    </button>
                </nav>
            @endif
        </div>
    </div>
</header>
