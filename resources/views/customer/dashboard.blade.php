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

    .gopit-panel__heading {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--gopit-ink);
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
        color: #9a5b00;
    }

    .gopit-chip--progress .gopit-chip__dot {
        background-color: #d98a00;
    }

    .gopit-chip--done {
        background-color: #e7f6ec;
        border: 1px solid #b6e2c5;
        color: #1b7a3d;
    }

    .gopit-bike-photo {
        aspect-ratio: 16 / 10;
        width: 100%;
        height: auto;
        object-fit: cover;
        border-radius: 0.6rem;
        background:
            radial-gradient(120% 120% at 30% 20%, #2a2d36 0%, #14151a 70%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #71757f;
        font-size: 0.8rem;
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
        color: var(--gopit-red);
        font-weight: 700;
    }

    .gopit-slot {
        font-size: 0.9rem;
        color: var(--gopit-muted);
    }

    .gopit-slot strong {
        color: var(--gopit-ink);
    }

    .gopit-chat-preview {
        background-color: var(--gopit-surface);
        border: 1px solid var(--gopit-border);
        border-radius: 0.6rem;
        padding: 0.85rem 1rem;
        display: flex;
        gap: 0.75rem;
        align-items: flex-start;
    }

    .gopit-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        flex-shrink: 0;
        background-color: var(--gopit-ink);
        color: #ffffff;
        font-size: 0.85rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .gopit-chat-preview__role {
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--gopit-muted);
    }

    .gopit-chat-preview__text {
        font-size: 0.9rem;
        color: var(--gopit-ink);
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

    .gopit-link-btn {
        background: none;
        border: none;
        padding: 0;
        color: var(--gopit-muted);
        font-size: 0.9rem;
        font-weight: 600;
    }

    .gopit-link-btn:hover {
        color: var(--gopit-ink);
        text-decoration: underline;
    }

    .gopit-link-btn:focus-visible {
        outline: 2px solid var(--gopit-red);
        outline-offset: 2px;
    }

    @media (min-width: 768px) {
        .gopit-panel {
            padding: 1.75rem;
        }
    }
</style>
@endpush

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-7">
            <section class="gopit-panel" aria-labelledby="my-motorcycle-heading">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <h1 class="gopit-panel__heading mb-0" id="my-motorcycle-heading">My Motorcycle</h1>
                    <span class="gopit-tag">Primary Bike</span>
                </div>

                <div class="row g-4 align-items-center">
                    <div class="col-12 col-sm-5">
                        <img
                            src="{{ asset('images/motor.png') }}"
                            alt="Honda Vario 160"
                            width="320"
                            height="200"
                            class="gopit-bike-photo"
                        >
                    </div>

                    <div class="col-12 col-sm-7">
                        <div class="gopit-bike-name mb-2">Honda Vario 160</div>
                        <span class="gopit-plate-tag mb-3">B 4821 KTP</span>

                        <div class="gopit-odo d-flex align-items-center gap-2 mt-3 mb-3">
                            <i class="bi bi-speedometer2" aria-hidden="true"></i>
                            <span>Odometer: <strong>12,450 km</strong></span>
                        </div>

                        <div class="gopit-reminder mb-3">
                            <div class="gopit-reminder__label mb-1">Next Service Reminder</div>
                            <div class="gopit-reminder__value d-flex align-items-center gap-2">
                                <i class="bi bi-calendar-event" aria-hidden="true"></i>
                                <span>15,000 km or 29 Dec 2026</span>
                            </div>
                        </div>

                        <button type="button" class="btn gopit-outline-btn btn-sm" title="Coming soon" aria-disabled="true">
                            View Details
                        </button>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-12 col-lg-5">
            <section class="gopit-panel" aria-labelledby="active-service-heading">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <h2 class="gopit-panel__heading mb-0" id="active-service-heading">Active Service</h2>
                        <div class="small gopit-text-muted">GP-20261217-001</div>
                    </div>
                    <span class="gopit-chip gopit-chip--progress">
                        <span class="gopit-chip__dot" aria-hidden="true"></span> In Progress
                    </span>
                </div>

                <ol class="gopit-progress list-unstyled mb-4" aria-label="Service progress">
                    <li class="gopit-progress__step gopit-progress__step--done">
                        <span class="gopit-progress__mark" aria-hidden="true"></span>
                        <span class="gopit-progress__label">Booked</span>
                    </li>
                    <li class="gopit-progress__step gopit-progress__step--done">
                        <span class="gopit-progress__mark" aria-hidden="true"></span>
                        <span class="gopit-progress__label">Inspection</span>
                    </li>
                    <li class="gopit-progress__step gopit-progress__step--current" aria-current="step">
                        <span class="gopit-progress__mark" aria-hidden="true"></span>
                        <span class="gopit-progress__label">In Service</span>
                    </li>
                    <li class="gopit-progress__step">
                        <span class="gopit-progress__mark" aria-hidden="true"></span>
                        <span class="gopit-progress__label">Ready</span>
                    </li>
                </ol>

                <div class="gopit-slot d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-clock" aria-hidden="true"></i>
                    <span>Service Slot: <strong>Today, 10:00 AM</strong></span>
                </div>

                <div class="gopit-chat-preview mb-3">
                    <span class="gopit-avatar" aria-hidden="true">M</span>
                    <div>
                        <div class="gopit-chat-preview__role">Mechanic</div>
                        <p class="gopit-chat-preview__text mb-0">Ban belakang mulai tipis, setuju diganti?</p>
                    </div>
                </div>

                <button type="button" class="btn gopit-outline-btn w-100" title="Coming soon" aria-disabled="true">
                    <i class="bi bi-chat-dots me-1" aria-hidden="true"></i> Open Chat &amp; Approve
                </button>
            </section>
        </div>
    </div>

    <section class="gopit-panel" aria-labelledby="history-heading">
        <h2 class="gopit-panel__heading mb-1" id="history-heading">Recent Service History</h2>
        <p class="small gopit-text-muted mb-3">Showing last 3 services</p>

        <div class="table-responsive">
            <table class="gopit-history-table">
                <thead>
                    <tr>
                        <th scope="col">Date</th>
                        <th scope="col">Motorcycle</th>
                        <th scope="col">Services Done</th>
                        <th scope="col">Total</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>14 Nov 2026</td>
                        <td>Honda Vario 160</td>
                        <td>Ganti Oli &amp; Servis Rutin</td>
                        <td>Rp 135.000</td>
                        <td><span class="gopit-chip gopit-chip--done">Completed</span></td>
                        <td><button type="button" class="gopit-link-btn" title="Coming soon" aria-disabled="true">Receipt</button></td>
                    </tr>
                    <tr>
                        <td>02 Sep 2026</td>
                        <td>Honda Vario 160</td>
                        <td>Servis CVT &amp; Kampas Rem</td>
                        <td>Rp 210.000</td>
                        <td><span class="gopit-chip gopit-chip--done">Completed</span></td>
                        <td><button type="button" class="gopit-link-btn" title="Coming soon" aria-disabled="true">Receipt</button></td>
                    </tr>
                    <tr>
                        <td>18 Jun 2026</td>
                        <td>Honda Vario 160</td>
                        <td>Ganti Oli Mesin</td>
                        <td>Rp 65.000</td>
                        <td><span class="gopit-chip gopit-chip--done">Completed</span></td>
                        <td><button type="button" class="gopit-link-btn" title="Coming soon" aria-disabled="true">Receipt</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection
