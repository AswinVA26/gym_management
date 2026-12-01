@extends('layouts.app')

@section('title', 'Provision New Gym')
@section('content')

<div class="card p-4" style="max-width:720px;">
    <form method="POST" action="{{ route('platform.tenants.store') }}" data-submit-loader data-redirect-url="{{ route('platform.tenants.index') }}">
        @csrf
        <div class="alert alert-danger d-none" role="alert" data-provision-error></div>

        <h6 class="mb-3"><i class="fas fa-database me-2 text-primary"></i>Gym &amp; database</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="gym-name">Gym name *</label>
                <input type="text" id="gym-name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. IronWorks Fitness" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="gym-slug">Slug * <span class="text-muted small">(database name: gym_&lt;slug&gt;)</span></label>
                <input type="text" id="gym-slug" name="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug') }}" placeholder="e.g. ironworks" required>
                @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="gym-domain">Custom domain (optional)</label>
                <input type="text" id="gym-domain" name="domain" class="form-control @error('domain') is-invalid @enderror" value="{{ old('domain') }}">
                @error('domain') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="gym-status">Status</label>
                <select id="gym-status" name="status" class="form-select">
                    <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                    <option value="suspended" @selected(old('status') === 'suspended')>Suspended</option>
                </select>
            </div>
        </div>

        <h6 class="mt-4 mb-3"><i class="fas fa-user-shield me-2 text-success"></i>First gym admin account <span class="text-muted small">(optional; create more later in gym Settings)</span></h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="admin-name">Admin name</label>
                <input type="text" id="admin-name" name="admin_name" class="form-control @error('admin_name') is-invalid @enderror" value="{{ old('admin_name') }}">
                @error('admin_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="admin-email">Admin email</label>
                <input type="email" id="admin-email" name="admin_email" class="form-control @error('admin_email') is-invalid @enderror" value="{{ old('admin_email') }}">
                @error('admin_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="admin-password">Temporary password (min 10 chars)</label>
                <div class="password-field">
                    <input type="password" id="admin-password" name="admin_password" class="form-control @error('admin_password') is-invalid @enderror" minlength="10">
                    <button type="button" class="password-toggle" data-password-toggle aria-label="Show password" aria-pressed="false" title="Show password">
                        <i class="fas fa-eye" aria-hidden="true"></i>
                    </button>
                    @error('admin_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary" data-loading-button>
                <span class="btn-label"><i class="fas fa-rocket me-1"></i> Provision Gym</span>
                <span class="btn-loading d-none"><span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Provisioning gym...</span>
            </button>
            <a href="{{ route('platform.tenants.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

<div class="provision-overlay d-none" data-provision-overlay aria-hidden="true">
    <div class="provision-overlay-card" role="alertdialog" aria-modal="true" aria-labelledby="provision-title" aria-describedby="provision-description">
        <div class="provision-overlay-icon">
            <span class="spinner-border spinner-border-lg" aria-hidden="true"></span>
        </div>
        <h5 id="provision-title" class="mt-3 mb-2">Provisioning your gym</h5>
        <p id="provision-description" class="text-muted mb-0">
            Creating the isolated database, tables, and first admin account.
        </p>

        <div class="provision-percent mt-4" data-provision-percent>0%</div>
        <div class="provision-progress">
            <div class="provision-progress-track" role="progressbar" aria-label="Provisioning progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" data-provision-track>
                <div class="provision-progress-bar" data-provision-bar></div>
            </div>
        </div>

        <ul class="provision-steps">
            <li class="provision-step is-active" data-provision-step="0">
                <span class="provision-step-icon"><i class="fas fa-check"></i></span>
                <span>Creating isolated database</span>
            </li>
            <li class="provision-step" data-provision-step="1">
                <span class="provision-step-icon"><i class="fas fa-check"></i></span>
                <span>Running migrations &amp; seed data</span>
            </li>
            <li class="provision-step" data-provision-step="2">
                <span class="provision-step-icon"><i class="fas fa-check"></i></span>
                <span>Setting up the gym admin</span>
            </li>
        </ul>

        <div class="provision-overlay-note mt-3">
            <i class="fas fa-shield-alt me-2"></i>
            Please keep this page open. This only takes a few seconds.
        </div>
    </div>
</div>

<script>
    (function () {
        var form = document.querySelector('[data-submit-loader]');
        if (!form) return;

        var button = form.querySelector('[data-loading-button]');
        var overlay = document.querySelector('[data-provision-overlay]');
        var bar = document.querySelector('[data-provision-bar]');
        var percentEl = document.querySelector('[data-provision-percent]');
        var track = document.querySelector('[data-provision-track]');
        var titleEl = document.getElementById('provision-title');
        var descriptionEl = document.getElementById('provision-description');
        var steps = Array.prototype.slice.call(document.querySelectorAll('[data-provision-step]'));
        var errorBox = document.querySelector('[data-provision-error]');
        var redirectUrl = form.getAttribute('data-redirect-url');
        var timer = null;
        var progress = 0;

        function updateSteps() {
            var doneAt = [35, 75, 100];
            steps.forEach(function (step, index) {
                var start = index === 0 ? 0 : doneAt[index - 1];
                var done = progress >= doneAt[index];
                var active = !done && progress >= start;
                step.classList.toggle('is-done', done);
                step.classList.toggle('is-active', active);
            });
        }

        function setProgress(value) {
            progress = Math.max(0, Math.min(100, value));
            var rounded = Math.round(progress);
            if (bar) bar.style.width = rounded + '%';
            if (percentEl) percentEl.textContent = rounded + '%';
            if (track) track.setAttribute('aria-valuenow', rounded);
            updateSteps();
        }

        function startProgress() {
            clearInterval(timer);
            setProgress(0);
            timer = setInterval(function () {
                var remaining = 92 - progress;
                if (remaining <= 0) return;
                setProgress(progress + Math.max(0.4, remaining * 0.06));
            }, 120);
        }

        function showError(message) {
            if (!errorBox) return;
            errorBox.textContent = message;
            errorBox.classList.remove('d-none');
            errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function hideOverlay() {
            if (overlay) {
                overlay.classList.add('d-none');
                overlay.setAttribute('aria-hidden', 'true');
            }
            document.body.classList.remove('is-provisioning');
        }

        function resetButton() {
            if (!button) return;
            button.disabled = false;
            button.classList.remove('is-loading');
            button.removeAttribute('aria-busy');
            button.querySelector('.btn-label')?.classList.remove('d-none');
            button.querySelector('.btn-loading')?.classList.add('d-none');
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            if (form.dataset.submitting === '1') return;
            form.dataset.submitting = '1';

            if (errorBox) {
                errorBox.classList.add('d-none');
                errorBox.textContent = '';
            }

            if (button) {
                button.disabled = true;
                button.classList.add('is-loading');
                button.setAttribute('aria-busy', 'true');
                button.querySelector('.btn-label')?.classList.add('d-none');
                button.querySelector('.btn-loading')?.classList.remove('d-none');
            }

            if (titleEl) titleEl.textContent = 'Provisioning your gym';
            if (descriptionEl) descriptionEl.textContent = 'Creating the isolated database, tables, and first admin account.';

            if (overlay) {
                overlay.classList.remove('d-none');
                overlay.setAttribute('aria-hidden', 'false');
            }

            document.body.classList.add('is-provisioning');
            startProgress();

            fetch(form.action, {
                method: form.method || 'POST',
                body: new FormData(form),
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            }).then(function (response) {
                return response.json().catch(function () {
                    return {};
                }).then(function (data) {
                    return { response: response, data: data };
                });
            }).then(function (result) {
                if (!result.response.ok) {
                    var data = result.data || {};
                    var messages = [];

                    if (data.errors) {
                        Object.keys(data.errors).forEach(function (key) {
                            messages = messages.concat(data.errors[key]);
                        });
                    }

                    throw new Error(messages.length ? messages.join(' ') : (data.message || 'Could not provision the gym.'));
                }

                clearInterval(timer);
                setProgress(100);

                if (titleEl) titleEl.textContent = 'Gym provisioned!';
                if (descriptionEl) descriptionEl.textContent = 'Everything is ready. Redirecting to the gym list...';

                setTimeout(function () {
                    window.location.href = (result.data && result.data.redirect) || redirectUrl;
                }, 750);
            }).catch(function (error) {
                clearInterval(timer);
                form.dataset.submitting = '';
                hideOverlay();
                resetButton();
                showError(error.message || 'Something went wrong. Please try again.');
            });
        });
    })();

    (function () {
        var button = document.querySelector('[data-password-toggle]');
        if (!button) return;

        var field = button.parentElement.querySelector('input');
        var icon = button.querySelector('i');

        function setVisible(visible) {
            field.type = visible ? 'text' : 'password';
            icon.className = visible ? 'fas fa-eye-slash' : 'fas fa-eye';
            button.setAttribute('aria-pressed', visible ? 'true' : 'false');
            button.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
            button.title = visible ? 'Hide password' : 'Show password';
        }

        button.addEventListener('click', function () {
            setVisible(field.type === 'password');
        });
    })();
</script>

@endsection
