@extends('layouts.app')

@section('title', 'Admin Dashboard - GoPit')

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

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold gopit-text-ink mb-1">Admin Panel</h1>
            <p class="small gopit-text-muted mb-0">Manage mechanic accounts and maintain the workshop spareparts catalog.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="gopit-stat-card">
                <div class="gopit-stat-card__label mb-1">Mechanic Accounts</div>
                <div class="gopit-stat-card__value">{{ $mechanics->count() }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="gopit-stat-card">
                <div class="gopit-stat-card__label mb-1">Spareparts Catalog</div>
                <div class="gopit-stat-card__value">{{ $spareparts->count() }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="gopit-stat-card">
                <div class="gopit-stat-card__label mb-1">Registered Customers</div>
                <div class="gopit-stat-card__value">{{ $customerCount }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="gopit-stat-card">
                <div class="gopit-stat-card__label mb-1">Total Bookings</div>
                <div class="gopit-stat-card__value">{{ $bookingCount }}</div>
            </div>
        </div>
    </div>

    <section class="gopit-panel mb-4" id="mechanics-section" aria-labelledby="mechanics-heading">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="gopit-panel__heading mb-1" id="mechanics-heading">Mechanic Accounts</h2>
                <p class="small gopit-text-muted mb-0">Create, edit, or remove mechanic accounts that manage the workshop queue.</p>
            </div>
            <button
                type="button"
                class="btn gopit-cta-btn"
                data-bs-toggle="modal"
                data-bs-target="#addMechanicModal"
            >
                <i class="bi bi-person-plus me-2" aria-hidden="true"></i>Add Mechanic
            </button>
        </div>

        @if ($mechanics->isEmpty())
            <div class="gopit-empty-box">
                <p class="fw-semibold gopit-text-ink mb-1">No mechanic accounts yet</p>
                <p class="small gopit-text-muted mb-0">Add a mechanic account so workshop staff can sign in and handle bookings.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="gopit-table">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Assigned Jobs</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mechanics as $mechanic)
                            <tr>
                                <td class="fw-semibold text-nowrap">{{ $mechanic->name }}</td>
                                <td class="text-nowrap">{{ $mechanic->email }}</td>
                                <td class="text-nowrap">{{ $mechanic->phone ?? '-' }}</td>
                                <td class="text-nowrap">{{ $mechanic->assigned_bookings_count }}</td>
                                <td>
                                    <div class="d-flex justify-content-end gap-2">
                                        <button
                                            type="button"
                                            class="btn gopit-outline-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editMechanicModal"
                                            data-mechanic-id="{{ $mechanic->id }}"
                                            data-mechanic-name="{{ $mechanic->name }}"
                                            data-mechanic-email="{{ $mechanic->email }}"
                                            data-mechanic-phone="{{ $mechanic->phone }}"
                                            aria-label="Edit {{ $mechanic->name }}"
                                        >
                                            Edit
                                        </button>
                                        <form action="{{ route('admin.mechanics.destroy', $mechanic) }}" method="POST" data-loading-form>
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="btn gopit-danger-btn"
                                                data-loading-label="Deleting..."
                                                aria-label="Delete {{ $mechanic->name }}"
                                                onclick="return confirm('Delete mechanic account {{ addslashes($mechanic->name) }}?')"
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

    <section class="gopit-panel" id="spareparts-section" aria-labelledby="spareparts-catalog-heading">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="gopit-panel__heading mb-1" id="spareparts-catalog-heading">Spareparts Catalog</h2>
                <p class="small gopit-text-muted mb-0">Add, edit, or remove spareparts available for mechanics to attach to bookings.</p>
            </div>
            <button
                type="button"
                class="btn gopit-cta-btn"
                data-bs-toggle="modal"
                data-bs-target="#addSparepartModal"
            >
                <i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Add Sparepart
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

    <div class="modal fade" id="addMechanicModal" tabindex="-1" aria-labelledby="addMechanicModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content gopit-modal-content">
                <div class="modal-header gopit-modal-header">
                    <h2 class="modal-title h5 fw-bold gopit-text-ink" id="addMechanicModalLabel">Add Mechanic Account</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('admin.mechanics.store') }}" method="POST" data-loading-form>
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="mechanic_name" class="form-label gopit-label">Full Name</label>
                            <input
                                type="text"
                                id="mechanic_name"
                                name="name"
                                value="{{ $errors->storeMechanic->any() ? old('name') : '' }}"
                                placeholder="e.g. Rizky Pratama"
                                class="form-control gopit-input @if($errors->storeMechanic->has('name')) is-invalid @endif"
                                required
                            >
                            @if ($errors->storeMechanic->has('name'))
                                <div class="invalid-feedback">{{ $errors->storeMechanic->first('name') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="mechanic_email" class="form-label gopit-label">Email</label>
                            <input
                                type="email"
                                id="mechanic_email"
                                name="email"
                                value="{{ $errors->storeMechanic->any() ? old('email') : '' }}"
                                placeholder="e.g. mechanic2@gopit.com"
                                class="form-control gopit-input @if($errors->storeMechanic->has('email')) is-invalid @endif"
                                required
                            >
                            @if ($errors->storeMechanic->has('email'))
                                <div class="invalid-feedback">{{ $errors->storeMechanic->first('email') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="mechanic_phone" class="form-label gopit-label">Phone <span class="fw-normal gopit-text-muted">(Optional)</span></label>
                            <input
                                type="text"
                                id="mechanic_phone"
                                name="phone"
                                value="{{ $errors->storeMechanic->any() ? old('phone') : '' }}"
                                placeholder="e.g. 081234567890"
                                class="form-control gopit-input @if($errors->storeMechanic->has('phone')) is-invalid @endif"
                            >
                            @if ($errors->storeMechanic->has('phone'))
                                <div class="invalid-feedback">{{ $errors->storeMechanic->first('phone') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="mechanic_password" class="form-label gopit-label">Password</label>
                            <input
                                type="password"
                                id="mechanic_password"
                                name="password"
                                placeholder="Minimum 8 characters"
                                class="form-control gopit-input @if($errors->storeMechanic->has('password')) is-invalid @endif"
                                required
                            >
                            @if ($errors->storeMechanic->has('password'))
                                <div class="invalid-feedback">{{ $errors->storeMechanic->first('password') }}</div>
                            @endif
                        </div>

                        <div class="mb-0">
                            <label for="mechanic_password_confirmation" class="form-label gopit-label">Confirm Password</label>
                            <input
                                type="password"
                                id="mechanic_password_confirmation"
                                name="password_confirmation"
                                placeholder="Repeat password"
                                class="form-control gopit-input"
                                required
                            >
                        </div>
                    </div>

                    <div class="modal-footer gopit-modal-footer">
                        <button type="button" class="btn gopit-outline-btn" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn gopit-cta-btn" data-loading-label="Creating...">Save Mechanic</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editMechanicModal" tabindex="-1" aria-labelledby="editMechanicModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content gopit-modal-content">
                <div class="modal-header gopit-modal-header">
                    <h2 class="modal-title h5 fw-bold gopit-text-ink" id="editMechanicModalLabel">Edit Mechanic Account</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form
                    id="editMechanicForm"
                    action="{{ $errors->updateMechanic->any() && old('edit_mechanic_id') ? url('/admin/mechanics/' . old('edit_mechanic_id')) : '' }}"
                    method="POST"
                    data-loading-form
                >
                    @csrf
                    @method('PATCH')
                    <input type="hidden" id="edit_mechanic_id" name="edit_mechanic_id" value="{{ old('edit_mechanic_id') }}">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_mechanic_name" class="form-label gopit-label">Full Name</label>
                            <input
                                type="text"
                                id="edit_mechanic_name"
                                name="name"
                                value="{{ $errors->updateMechanic->any() ? old('name') : '' }}"
                                class="form-control gopit-input @if($errors->updateMechanic->has('name')) is-invalid @endif"
                                required
                            >
                            @if ($errors->updateMechanic->has('name'))
                                <div class="invalid-feedback">{{ $errors->updateMechanic->first('name') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="edit_mechanic_email" class="form-label gopit-label">Email</label>
                            <input
                                type="email"
                                id="edit_mechanic_email"
                                name="email"
                                value="{{ $errors->updateMechanic->any() ? old('email') : '' }}"
                                class="form-control gopit-input @if($errors->updateMechanic->has('email')) is-invalid @endif"
                                required
                            >
                            @if ($errors->updateMechanic->has('email'))
                                <div class="invalid-feedback">{{ $errors->updateMechanic->first('email') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="edit_mechanic_phone" class="form-label gopit-label">Phone <span class="fw-normal gopit-text-muted">(Optional)</span></label>
                            <input
                                type="text"
                                id="edit_mechanic_phone"
                                name="phone"
                                value="{{ $errors->updateMechanic->any() ? old('phone') : '' }}"
                                class="form-control gopit-input @if($errors->updateMechanic->has('phone')) is-invalid @endif"
                            >
                            @if ($errors->updateMechanic->has('phone'))
                                <div class="invalid-feedback">{{ $errors->updateMechanic->first('phone') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="edit_mechanic_password" class="form-label gopit-label">New Password <span class="fw-normal gopit-text-muted">(Optional)</span></label>
                            <input
                                type="password"
                                id="edit_mechanic_password"
                                name="password"
                                placeholder="Leave blank to keep current password"
                                class="form-control gopit-input @if($errors->updateMechanic->has('password')) is-invalid @endif"
                            >
                            @if ($errors->updateMechanic->has('password'))
                                <div class="invalid-feedback">{{ $errors->updateMechanic->first('password') }}</div>
                            @endif
                        </div>

                        <div class="mb-0">
                            <label for="edit_mechanic_password_confirmation" class="form-label gopit-label">Confirm New Password</label>
                            <input
                                type="password"
                                id="edit_mechanic_password_confirmation"
                                name="password_confirmation"
                                placeholder="Repeat new password"
                                class="form-control gopit-input"
                            >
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
        const editMechanicModalEl = document.getElementById('editMechanicModal');
        if (editMechanicModalEl) {
            editMechanicModalEl.addEventListener('show.bs.modal', (event) => {
                const button = event.relatedTarget;
                if (!button) return;

                const mechanicId = button.dataset.mechanicId || '';
                document.getElementById('editMechanicForm').action = "{{ url('/admin/mechanics') }}/" + mechanicId;
                document.getElementById('edit_mechanic_id').value = mechanicId;
                document.getElementById('edit_mechanic_name').value = button.dataset.mechanicName || '';
                document.getElementById('edit_mechanic_email').value = button.dataset.mechanicEmail || '';
                document.getElementById('edit_mechanic_phone').value = button.dataset.mechanicPhone || '';
                document.getElementById('edit_mechanic_password').value = '';
                document.getElementById('edit_mechanic_password_confirmation').value = '';
            });
        }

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

        @if ($errors->storeMechanic->any())
            const addMechanicModalEl = document.getElementById('addMechanicModal');
            if (addMechanicModalEl) {
                new bootstrap.Modal(addMechanicModalEl).show();
            }
        @endif

        @if ($errors->updateMechanic->any())
            if (editMechanicModalEl) {
                new bootstrap.Modal(editMechanicModalEl).show();
            }
        @endif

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
