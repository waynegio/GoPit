@extends('layouts.app')

@section('title', 'Spareparts Catalog - GoPit')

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
        vertical-align: middle;
    }

    .gopit-table tr:last-child td {
        border-bottom: 0;
    }

    .gopit-desc-cell {
        max-width: 24rem;
        min-width: 12rem;
    }

    .gopit-empty-box {
        background-color: var(--gopit-surface);
        border: 1px dashed var(--gopit-border);
        border-radius: 0.75rem;
        padding: 1.5rem;
        text-align: center;
    }

    .gopit-danger-btn {
        min-height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        color: var(--gopit-red-dark);
        font-weight: 600;
        font-size: 0.92rem;
        padding: 0.5rem 1rem;
        border-radius: 0.6rem;
    }

    .gopit-danger-btn:hover,
    .gopit-danger-btn:active {
        background-color: #fdecee;
        border-color: var(--gopit-red-dark);
        color: var(--gopit-red-dark);
    }

    .gopit-danger-btn:focus-visible {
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
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="status">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->has('deleteSparepart'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            {{ $errors->first('deleteSparepart') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold gopit-text-ink mb-1">Spareparts Catalog</h1>
            <p class="small gopit-text-muted mb-0">Maintain parts available for mechanics to attach to customer bookings.</p>
        </div>
        <button
            type="button"
            class="btn gopit-cta-btn ms-auto"
            data-bs-toggle="modal"
            data-bs-target="#addSparepartModal"
        >
            <i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Add Sparepart
        </button>
    </div>

    <section class="gopit-panel" aria-label="Spareparts list">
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
                            <th scope="col">Used In</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($spareparts as $part)
                            <tr>
                                <td class="fw-semibold text-nowrap">{{ $part->name }}</td>
                                <td class="gopit-desc-cell">{{ $part->description ?? '-' }}</td>
                                <td class="text-nowrap">Rp {{ number_format($part->price, 0, ',', '.') }}</td>
                                <td class="text-nowrap">{{ $part->booking_spareparts_count }} {{ $part->booking_spareparts_count === 1 ? 'record' : 'records' }}</td>
                                <td>
                                    <div class="d-flex justify-content-end gap-2">
                                        <button
                                            type="button"
                                            class="btn gopit-outline-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editSparepartModal"
                                            data-sparepart-id="{{ $part->id }}"
                                            data-sparepart-name="{{ $part->name }}"
                                            data-sparepart-price="{{ $part->price }}"
                                            data-sparepart-description="{{ $part->description }}"
                                            aria-label="Edit {{ $part->name }}"
                                        >
                                            Edit
                                        </button>
                                        <form action="{{ route('admin.spareparts.destroy', $part) }}" method="POST" data-loading-form>
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="btn gopit-danger-btn"
                                                data-loading-label="Deleting..."
                                                aria-label="Delete {{ $part->name }}"
                                                onclick="return confirm('Delete {{ addslashes($part->name) }} from the catalog?')"
                                            >
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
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

                <form action="{{ route('admin.spareparts.store') }}" method="POST" data-loading-form>
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="sparepart_name" class="form-label gopit-label">Part Name</label>
                            <input
                                type="text"
                                id="sparepart_name"
                                name="name"
                                value="{{ $errors->storeSparepart->any() ? old('name') : '' }}"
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
                                value="{{ $errors->storeSparepart->any() ? old('price') : '' }}"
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
                            >{{ $errors->storeSparepart->any() ? old('description') : '' }}</textarea>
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

    <div class="modal fade" id="editSparepartModal" tabindex="-1" aria-labelledby="editSparepartModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content gopit-modal-content">
                <div class="modal-header gopit-modal-header">
                    <h2 class="modal-title h5 fw-bold gopit-text-ink" id="editSparepartModalLabel">Edit Sparepart</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form
                    id="editSparepartForm"
                    action="{{ $errors->updateSparepart->any() && old('edit_sparepart_id') ? url('/admin/spareparts/' . old('edit_sparepart_id')) : '' }}"
                    method="POST"
                    data-loading-form
                >
                    @csrf
                    @method('PATCH')
                    <input type="hidden" id="edit_sparepart_id" name="edit_sparepart_id" value="{{ old('edit_sparepart_id') }}">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_sparepart_name" class="form-label gopit-label">Part Name</label>
                            <input
                                type="text"
                                id="edit_sparepart_name"
                                name="name"
                                value="{{ $errors->updateSparepart->any() ? old('name') : '' }}"
                                class="form-control gopit-input @if($errors->updateSparepart->has('name')) is-invalid @endif"
                                required
                            >
                            @if ($errors->updateSparepart->has('name'))
                                <div class="invalid-feedback">{{ $errors->updateSparepart->first('name') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="edit_sparepart_price" class="form-label gopit-label">Price (Rp)</label>
                            <input
                                type="number"
                                id="edit_sparepart_price"
                                name="price"
                                min="0"
                                value="{{ $errors->updateSparepart->any() ? old('price') : '' }}"
                                class="form-control gopit-input @if($errors->updateSparepart->has('price')) is-invalid @endif"
                                required
                            >
                            @if ($errors->updateSparepart->has('price'))
                                <div class="invalid-feedback">{{ $errors->updateSparepart->first('price') }}</div>
                            @endif
                        </div>

                        <div class="mb-0">
                            <label for="edit_sparepart_description" class="form-label gopit-label">Description <span class="fw-normal gopit-text-muted">(Optional)</span></label>
                            <textarea
                                id="edit_sparepart_description"
                                name="description"
                                rows="2"
                                class="form-control gopit-input @if($errors->updateSparepart->has('description')) is-invalid @endif"
                            >{{ $errors->updateSparepart->any() ? old('description') : '' }}</textarea>
                            @if ($errors->updateSparepart->has('description'))
                                <div class="invalid-feedback">{{ $errors->updateSparepart->first('description') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="modal-footer gopit-modal-footer">
                        <button type="button" class="btn gopit-outline-btn" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn gopit-cta-btn" data-loading-label="Saving...">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const editSparepartModalEl = document.getElementById('editSparepartModal');
        if (editSparepartModalEl) {
            editSparepartModalEl.addEventListener('show.bs.modal', (event) => {
                const button = event.relatedTarget;
                if (!button) return;

                const sparepartId = button.dataset.sparepartId || '';
                document.getElementById('editSparepartForm').action = "{{ url('/admin/spareparts') }}/" + sparepartId;
                document.getElementById('edit_sparepart_id').value = sparepartId;
                document.getElementById('edit_sparepart_name').value = button.dataset.sparepartName || '';
                document.getElementById('edit_sparepart_price').value = button.dataset.sparepartPrice || '';
                document.getElementById('edit_sparepart_description').value = button.dataset.sparepartDescription || '';
            });
        }

        @if ($errors->storeSparepart->any())
            const addSparepartModalEl = document.getElementById('addSparepartModal');
            if (addSparepartModalEl) {
                new bootstrap.Modal(addSparepartModalEl).show();
            }
        @endif

        @if ($errors->updateSparepart->any())
            if (editSparepartModalEl) {
                new bootstrap.Modal(editSparepartModalEl).show();
            }
        @endif
    });
</script>
@endpush
