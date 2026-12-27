@extends('layouts.app')

@section('title', 'Mechanic Accounts - GoPit')

@push('styles')
<style>
    .gopit-panel {
        background-color: #ffffff;
        border: 1px solid var(--gopit-border);
        border-radius: 0.85rem;
        padding: 1.5rem;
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

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold gopit-text-ink mb-1">Mechanic Accounts</h1>
            <p class="small gopit-text-muted mb-0">Manage workshop accounts and the bookings assigned to each mechanic.</p>
        </div>
        <button
            type="button"
            class="btn gopit-cta-btn ms-auto"
            data-bs-toggle="modal"
            data-bs-target="#addMechanicModal"
        >
            <i class="bi bi-person-plus me-2" aria-hidden="true"></i>Add Mechanic
        </button>
    </div>

    <section class="gopit-panel mb-4" aria-label="Mechanic list">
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

    });
</script>
@endpush
