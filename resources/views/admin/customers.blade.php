@extends('layouts.app')

@section('title', 'Customers - GoPit')

@push('styles')
<style>
    .gopit-panel {
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.85rem;
        padding: 1.25rem;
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
    <div class="mb-4">
        <a href="{{ route('admin.dashboard') }}" class="btn gopit-outline-btn mb-3">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to dashboard
        </a>
        <h1 class="h3 fw-bold gopit-text-ink mb-1">Customers</h1>
        <p class="small gopit-text-muted mb-0">Registered customer accounts and their motorcycles.</p>
    </div>

    <section class="gopit-panel" aria-label="Customer list">
        @if ($customers->isEmpty())
            <div class="gopit-empty-box">
                <p class="fw-semibold gopit-text-ink mb-1">No customers registered</p>
                <p class="small gopit-text-muted mb-0">Customer accounts will appear here after registration.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="gopit-table">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Motorcycles</th>
                            <th scope="col">Registered</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $customer)
                            <tr>
                                <td class="fw-semibold">{{ $customer->name }}</td>
                                <td>{{ $customer->email }}</td>
                                <td>{{ $customer->phone ?? '-' }}</td>
                                <td>{{ $customer->motorcycles_count }}</td>
                                <td>{{ $customer->created_at?->format('d M Y') ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
