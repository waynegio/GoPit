@extends('layouts.app')

@section('title', 'Spareparts Catalog - GoPit')

@push('styles')
<style>
    .gopit-panel {
        padding: 1.25rem;
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.85rem;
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
        vertical-align: top;
        border-bottom: 1px solid var(--gopit-border);
    }

    .gopit-table tr:last-child td {
        border-bottom: 0;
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
    <a href="{{ route('mechanic.dashboard') }}" class="btn gopit-outline-btn mb-3">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to dashboard
    </a>
    
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold gopit-text-ink mb-1">Spareparts Catalog</h1>
            <p class="small gopit-text-muted mb-0">Parts currently available to attach to customer bookings.</p>
        </div>

    </div>

    <section class="gopit-panel" aria-label="Spareparts catalog">
        @if ($spareparts->isEmpty())
            <div class="gopit-empty-box">
                <p class="fw-semibold gopit-text-ink mb-1">No spareparts in catalog</p>
                <p class="small gopit-text-muted mb-0">Ask an admin to add parts before assigning them to a booking.</p>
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
                                <td class="text-nowrap">Rp {{ number_format($part->price, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
