@extends('layouts.app')

@section('title', 'Provision New Gym')
@section('content')

<div class="card p-4" style="max-width:720px;">
    <form method="POST" action="{{ route('platform.tenants.store') }}" data-submit-loader>
        @csrf
        <h6 class="mb-3"><i class="fas fa-database me-2 text-primary"></i>Gym &amp; database</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Gym name *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. IronWorks Fitness" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Slug * <span class="text-muted small">(database name: gym_&lt;slug&gt;)</span></label>
                <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug') }}" placeholder="e.g. ironworks" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Custom domain (optional)</label>
                <input type="text" name="domain" class="form-control" value="{{ old('domain') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                    <option value="suspended" @selected(old('status') === 'suspended')>Suspended</option>
                </select>
            </div>
        </div>

        <h6 class="mt-4 mb-3"><i class="fas fa-user-shield me-2 text-success"></i>First gym admin account <span class="text-muted small">(optional; create more later in gym Settings)</span></h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Admin name</label>
                <input type="text" name="admin_name" class="form-control" value="{{ old('admin_name') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Admin email</label>
                <input type="email" name="admin_email" class="form-control @error('admin_email') is-invalid @enderror" value="{{ old('admin_email') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Temporary password (min 10 chars)</label>
                <input type="password" name="admin_password" class="form-control">
            </div>
        </div>

        <div class="mt-4 d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary" data-loading-button>
                <span class="btn-label"><i class="fas fa-rocket me-1"></i> Provision Gym</span>
                <span class="btn-loading d-none"><span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Provisioning gym...</span>
            </button>
            <a href="{{ route('platform.tenants.index') }}" class="btn btn-outline-secondary" data-loading-cancel>Cancel</a>
        </div>
    </form>
</div>

<div class="provision-overlay d-none" data-provision-overlay aria-hidden="true">
    <div class="provision-overlay-card" role="alertdialog" aria-modal="true" aria-labelledby="provision-title" aria-describedby="provision-description">
        <div class="provision-overlay-icon">
            <span class="spinner-border spinner-border-lg" aria-hidden="true"></span>
        </div>
        <h5 id="provision-title" class="mt-3 mb-2">Provisioning your gym</h5>
        <p id="provision-description" class="text-muted mb-3">
            Creating the isolated database, tables, and first admin account.
        </p>
        <div class="provision-overlay-note">
            <i class="fas fa-shield-alt me-2"></i>
            Keep this page open. Do not refresh, close this tab, or click anything.
        </div>
    </div>
</div>

<script>
    (function () {
        var form = document.querySelector('[data-submit-loader]');
        if (!form) return;

        form.addEventListener('submit', function (event) {
            if (form.dataset.submitting === '1') {
                event.preventDefault();
                return;
            }

            var button = form.querySelector('[data-loading-button]');
            var cancel = form.querySelector('[data-loading-cancel]');
            var overlay = document.querySelector('[data-provision-overlay]');

            form.dataset.submitting = '1';

            if (button) {
                button.disabled = true;
                button.classList.add('is-loading');
                button.setAttribute('aria-busy', 'true');
                button.querySelector('.btn-label')?.classList.add('d-none');
                button.querySelector('.btn-loading')?.classList.remove('d-none');
            }

            if (cancel) {
                cancel.classList.add('disabled');
                cancel.setAttribute('aria-disabled', 'true');
                cancel.tabIndex = -1;
            }

            if (overlay) {
                overlay.classList.remove('d-none');
                overlay.setAttribute('aria-hidden', 'false');
            }

            document.body.classList.add('is-provisioning');
            document.querySelectorAll('.sidebar, .topbar').forEach(function (element) {
                element.inert = true;
            });

            window.addEventListener('beforeunload', function (leaveEvent) {
                leaveEvent.preventDefault();
                leaveEvent.returnValue = '';
            });
        });
    })();
</script>

@endsection