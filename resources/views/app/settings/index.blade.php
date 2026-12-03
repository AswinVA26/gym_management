@extends('layouts.app')

@section('title', 'Settings')
@section('content')

@if($errors->any())
    <div class="alert alert-danger" role="alert">
        <div class="fw-semibold mb-1"><i class="fas fa-circle-exclamation me-2"></i>Please fix the following:</div>
        <ul class="mb-0 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card p-4 mb-3">
            <h5 class="mb-3"><i class="fas fa-building me-2 text-primary"></i>Gym workspace</h5>
            <table class="table mb-0">
                <tr><th class="text-muted">Name</th><td>{{ $tenant->name }}</td></tr>
                <tr><th class="text-muted">Slug</th><td><code>{{ $tenant->slug }}</code></td></tr>
                <tr><th class="text-muted">Database</th><td><code>{{ in_array(config('database.default'), ['sqlite']) ? basename($tenant->db_name) : $tenant->db_name }}</code></td></tr>
                <tr><th class="text-muted">Status</th>
                    <td><span class="badge bg-{{ $tenant->isActive() ? 'success' : 'danger' }}">{{ $tenant->status }}</span></td>
                </tr>
                <tr><th class="text-muted">AI engine</th><td>{{ $aiProviderLabel }}</td></tr>
            </table>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h5 class="mb-0"><i class="fas fa-users-gear me-2 text-primary"></i>Staff accounts</h5>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addStaffModal">
                    <i class="fas fa-plus me-1"></i> Add staff
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @forelse($staff as $staffUser)
                            <tr>
                                <td>{{ $staffUser->name }}
                                    @if($staffUser->id === auth()->id()) <span class="badge text-bg-secondary">you</span> @endif
                                </td>
                                <td>{{ $staffUser->email }}</td>
                                <td>{{ \App\Models\User::roleLabel($staffUser->role) }}</td>
                                <td>
                                    <span class="badge bg-{{ $staffUser->status ? 'success' : 'danger' }}">{{ $staffUser->status ? 'Active' : 'Suspended' }}</span>
                                </td>
                                <td class="text-end">
                                    @if($staffUser->id !== auth()->id())
                                        <div class="action-group">
                                            <button type="button" class="btn btn-sm btn-icon btn-outline-secondary"
                                                data-bs-toggle="modal" data-bs-target="#editStaffModal{{ $staffUser->id }}"
                                                data-tooltip="Edit {{ $staffUser->name }}" aria-label="Edit {{ $staffUser->name }}">
                                                <i class="fas fa-pen"></i>
                                            </button>
                                            <form method="POST" action="{{ route('app.settings.staff.destroy', $staffUser) }}"
                                                data-confirm="Remove {{ $staffUser->name }}'s staff account? They will lose access to this gym."
                                                data-confirm-title="Remove staff account?"
                                                data-confirm-confirm="Remove account"
                                                data-confirm-variant="danger"
                                                data-confirm-icon="fa-user-minus">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-icon btn-outline-danger"
                                                    data-tooltip="Remove {{ $staffUser->name }}" aria-label="Remove {{ $staffUser->name }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-muted small">Current account</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">No staff accounts. Add one to get started.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addStaffModal" tabindex="-1" aria-labelledby="addStaffModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="{{ route('app.settings.staff.store') }}">
                @csrf
                <input type="hidden" name="_form" value="add">
                <div class="modal-header">
                    <h5 class="modal-title" id="addStaffModalLabel"><i class="fas fa-user-plus me-2 text-primary"></i>Add staff account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if($errors->any() && old('_form') === 'add')
                        <div class="alert alert-danger py-2 small" role="alert">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="add-staff-name">Full name</label>
                            <input type="text" id="add-staff-name" name="name" class="form-control" value="{{ old('_form') === 'add' ? old('name') : '' }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="add-staff-email">Email</label>
                            <input type="email" id="add-staff-email" name="email" class="form-control" value="{{ old('_form') === 'add' ? old('email') : '' }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="add-staff-password">Password</label>
                            <div class="password-field">
                                <input type="password" id="add-staff-password" name="password" class="form-control" minlength="10" required>
                                <button type="button" class="password-toggle" data-password-toggle aria-label="Show password" aria-pressed="false" title="Show password">
                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            <div class="form-text">Minimum 10 characters.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="add-staff-role">Role</label>
                            <select id="add-staff-role" name="role" class="form-select">
                                <option value="gym_admin" @selected(old('_form') === 'add' && old('role') === 'gym_admin')>Gym Admin</option>
                                <option value="trainer" @selected(old('_form') === 'add' && old('role') === 'trainer')>Trainer</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Create staff</button>
                </div>
            </form>
        </div>
    </div>
</div>

@foreach($staff as $staffUser)
    @if($staffUser->id !== auth()->id())
        <div class="modal fade" id="editStaffModal{{ $staffUser->id }}" tabindex="-1" aria-labelledby="editStaffModalLabel{{ $staffUser->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form method="POST" action="{{ route('app.settings.staff.update', $staffUser) }}">
                        @csrf @method('PUT')
                        <input type="hidden" name="_form" value="edit-{{ $staffUser->id }}">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editStaffModalLabel{{ $staffUser->id }}"><i class="fas fa-user-pen me-2 text-primary"></i>Edit {{ $staffUser->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @php $editing = old('_form') === 'edit-'.$staffUser->id; @endphp
                            @if($errors->any() && $editing)
                                <div class="alert alert-danger py-2 small" role="alert">
                                    @foreach($errors->all() as $error)
                                        <div>{{ $error }}</div>
                                    @endforeach
                                </div>
                            @endif
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label" for="edit-staff-name-{{ $staffUser->id }}">Full name</label>
                                    <input type="text" id="edit-staff-name-{{ $staffUser->id }}" name="name" class="form-control"
                                        value="{{ $editing ? old('name') : $staffUser->name }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="edit-staff-role-{{ $staffUser->id }}">Role</label>
                                    <select id="edit-staff-role-{{ $staffUser->id }}" name="role" class="form-select">
                                        <option value="gym_admin" @selected(($editing ? old('role') : $staffUser->role) === 'gym_admin')>Gym Admin</option>
                                        <option value="trainer" @selected(($editing ? old('role') : $staffUser->role) === 'trainer')>Trainer</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="edit-staff-password-{{ $staffUser->id }}">New password <span class="text-muted">(optional)</span></label>
                                    <div class="password-field">
                                        <input type="password" id="edit-staff-password-{{ $staffUser->id }}" name="password" class="form-control" minlength="10">
                                        <button type="button" class="password-toggle" data-password-toggle aria-label="Show password" aria-pressed="false" title="Show password">
                                            <i class="fas fa-eye" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                    <div class="form-text">Leave blank to keep the current password. Minimum 10 characters.</div>
                                </div>
                                <div class="col-12">
                                    <input type="hidden" name="status" value="0">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" name="status" value="1"
                                            id="edit-staff-status-{{ $staffUser->id }}"
                                            @checked($editing ? old('status', $staffUser->status) : $staffUser->status)>
                                        <label class="form-check-label" for="edit-staff-status-{{ $staffUser->id }}">Account active</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endforeach

@if($errors->any() && old('_form'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var key = @json(old('_form'));
            var id = key === 'add' ? 'addStaffModal' : 'editStaffModal' + key.replace('edit-', '');
            var element = document.getElementById(id);
            if (element && window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(element).show();
            }
        });
    </script>
@endif

@endsection
