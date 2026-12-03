<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in - {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    @include('partials.theme')
    @vite(['resources/css/app.css'])
    <style>
        .auth-card.signup-mode {
            max-width: 700px;
        }

        .auth-divider {
            display: flex;
            align-items: center;
            gap: .75rem;
            color: var(--bs-secondary-color, #6b7280);
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: var(--bs-border-color, #dee2e6);
        }

        .gym-signup-panel {
            border-top: 1px dashed var(--bs-border-color, #dee2e6);
            margin-top: 1rem;
            padding-top: 1rem;
        }
    </style>
</head>
<body class="auth-page">
    @include('partials.theme-toggle')

    @php
        $showSignup = $errors->gymSignup->any()
            || old('gym_name')
            || old('gym_slug')
            || old('gym_owner_email');
    @endphp

    <div class="card auth-card {{ $showSignup ? 'signup-mode' : '' }}" id="authCard">
        <div class="card-body auth-card-body">
            <div class="text-center mb-4">
                <h3 class="mb-1"><i class="fas fa-dumbbell text-white"></i> {{ config('app.name') }}</h3>
                <p class="text-muted mb-0">Multi-tenant Gym Management</p>
            </div>

            @include('partials.flash')

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email address</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}" inputmode="email" autocomplete="username" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <div class="password-field">
                        <input type="password" name="password" id="password" class="form-control" autocomplete="current-password" required>
                        <button type="button" class="password-toggle" data-password-toggle aria-label="Show password" aria-pressed="false" title="Show password">
                            <i class="fas fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" name="remember" id="remember" class="form-check-input">
                    <label for="remember" class="form-check-label">Remember me</label>
                </div>
                <button class="btn btn-primary w-100 py-2">Sign in</button>
            </form>

            <div class="text-center mt-3 text-muted small">
                First time? Create your own gym below.
            </div>

            @if($platformReady)
                <div class="auth-divider my-4">
                    <span>Or start a new gym</span>
                </div>

                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="create-gym-toggle" @checked($showSignup)>
                    <label class="form-check-label" for="create-gym-toggle">
                        I want to create a new gym
                        <span class="badge text-bg-warning ms-1">7-day free trial</span>
                    </label>
                </div>

                <div class="gym-signup-panel {{ $showSignup ? '' : 'd-none' }}" id="gym-signup">
                    @if($errors->gymSignup->any())
                        <div class="alert alert-danger py-2 small" role="alert">
                            <strong>Please fix the following:</strong>
                            <ul class="mb-0 mt-1 ps-3">
                                @foreach($errors->gymSignup->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register.gym') }}" class="mt-3"
                        data-gym-signup-form data-redirect-url="{{ route('app.dashboard') }}">
                        @csrf
                        <div class="alert alert-danger d-none py-2 small" role="alert" data-gym-signup-error></div>
                        <h6 class="mb-1"><i class="fas fa-building me-2 text-primary"></i>Create your gym</h6>
                        <p class="text-muted small mb-3">
                            Your gym is provisioned instantly and can be used free for {{ \App\Models\Tenant::TRIAL_DAYS }} days.
                            A platform admin reviews it and can approve it during the trial too.
                        </p>

                        <div class="row g-2">
                            <div class="col-sm-6">
                                <label class="form-label" for="gym-owner-name">Your name</label>
                                <input type="text" id="gym-owner-name" name="gym_owner_name"
                                    class="form-control @if($errors->gymSignup->has('gym_owner_name')) is-invalid @endif"
                                    value="{{ old('gym_owner_name') }}" required>
                                @error('gym_owner_name', 'gymSignup') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="gym-owner-email">Email address</label>
                                <input type="email" id="gym-owner-email" name="gym_owner_email"
                                    class="form-control @if($errors->gymSignup->has('gym_owner_email')) is-invalid @endif"
                                    value="{{ old('gym_owner_email') }}" autocomplete="email" required>
                                @error('gym_owner_email', 'gymSignup') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="gym-name">Gym name</label>
                                <input type="text" id="gym-name" name="gym_name"
                                    class="form-control @if($errors->gymSignup->has('gym_name')) is-invalid @endif"
                                    value="{{ old('gym_name') }}" placeholder="e.g. IronWorks Fitness" required>
                                @error('gym_name', 'gymSignup') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="gym-slug">Gym URL</label>
                                <input type="text" id="gym-slug" name="gym_slug"
                                    class="form-control @if($errors->gymSignup->has('gym_slug')) is-invalid @endif"
                                    value="{{ old('gym_slug') }}" placeholder="e.g. ironworks" required>
                                @error('gym_slug', 'gymSignup') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <div class="form-text">Lowercase letters, numbers and underscores.</div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="gym-password">Password (min 10 characters)</label>
                                <div class="password-field">
                                    <input type="password" id="gym-password" name="gym_password"
                                        class="form-control @if($errors->gymSignup->has('gym_password')) is-invalid @endif"
                                        autocomplete="new-password" required>
                                    <button type="button" class="password-toggle" data-password-toggle aria-label="Show password" aria-pressed="false" title="Show password">
                                        <i class="fas fa-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                                @error('gym_password', 'gymSignup') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="gym-password-confirmation">Confirm password</label>
                                <div class="password-field">
                                    <input type="password" id="gym-password-confirmation" name="gym_password_confirmation"
                                        class="form-control" autocomplete="new-password" required>
                                    <button type="button" class="password-toggle" data-password-toggle aria-label="Show password" aria-pressed="false" title="Show password">
                                        <i class="fas fa-eye" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <button class="btn btn-primary w-100 py-2 mt-3" data-signup-button>
                            <span class="btn-label"><i class="fas fa-rocket me-2"></i>Create gym &amp; start free trial</span>
                            <span class="btn-loading d-none">
                                <span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>
                                Creating your gym...
                            </span>
                        </button>
                    </form>
                </div>
            @else
                <div class="alert alert-info mt-4 mb-0 small" role="alert">
                    <i class="fas fa-circle-info me-1"></i>
                    The platform is not set up yet.
                    <a href="{{ route('register') }}" class="alert-link">Create the platform owner first</a>.
                </div>
            @endif
        </div>
    </div>

    <div class="provision-overlay d-none" data-provision-overlay aria-hidden="true">
        <div class="provision-overlay-card" role="alertdialog" aria-modal="true" aria-labelledby="provision-title" aria-describedby="provision-description">
            <div class="provision-overlay-icon">
                <span class="spinner-border spinner-border-lg" aria-hidden="true"></span>
            </div>
            <h5 id="provision-title" class="mt-3 mb-2">Creating your gym</h5>
            <p id="provision-description" class="text-muted mb-0">
                Building the isolated database, tables, and your gym admin account.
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
                    <span>Setting up your gym admin</span>
                </li>
            </ul>

            <div class="provision-overlay-note mt-3">
                <i class="fas fa-shield-alt me-2"></i>
                Please keep this page open. This only takes a few seconds.
            </div>
        </div>
    </div>

    @include('partials.password-toggle-script')
    <script>
        (function () {
            var form = document.querySelector('[data-gym-signup-form]');
            if (!form) return;

            var button = form.querySelector('[data-signup-button]');
            var overlay = document.querySelector('[data-provision-overlay]');
            var bar = document.querySelector('[data-provision-bar]');
            var percentEl = document.querySelector('[data-provision-percent]');
            var track = document.querySelector('[data-provision-track]');
            var titleEl = document.getElementById('provision-title');
            var descriptionEl = document.getElementById('provision-description');
            var steps = Array.prototype.slice.call(document.querySelectorAll('[data-provision-step]'));
            var errorBox = document.querySelector('[data-gym-signup-error]');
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

                if (titleEl) titleEl.textContent = 'Creating your gym';
                if (descriptionEl) descriptionEl.textContent = 'Building the isolated database, tables, and your gym admin account.';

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

                        var message = messages.length ? messages.join(' ') : (data.message || 'Could not create your gym.');
                        if (data.debug) message += ' (' + data.debug + ')';

                        throw new Error(message);
                    }

                    clearInterval(timer);
                    setProgress(100);

                    if (titleEl) titleEl.textContent = 'Gym created!';
                    if (descriptionEl) descriptionEl.textContent = 'Everything is ready. Taking you to your dashboard...';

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
    </script>
    <script>
        (function () {
            var toggle = document.getElementById('create-gym-toggle');
            var panel = document.getElementById('gym-signup');
            var card = document.getElementById('authCard');

            if (!toggle || !panel || !card) return;

            function sync() {
                panel.classList.toggle('d-none', !toggle.checked);
                card.classList.toggle('signup-mode', toggle.checked);

                if (toggle.checked) {
                    var first = panel.querySelector('input[name="gym_owner_name"]');
                    if (first && !first.value) first.focus();
                }
            }

            toggle.addEventListener('change', sync);
            sync();

            var nameInput = document.getElementById('gym-name');
            var slugInput = document.getElementById('gym-slug');
            var slugEdited = false;

            if (nameInput && slugInput) {
                if (slugInput.value) slugEdited = true;

                slugInput.addEventListener('input', function () {
                    slugEdited = true;
                });

                nameInput.addEventListener('input', function () {
                    if (slugEdited && slugInput.value.trim() !== '') return;

                    var slug = nameInput.value
                        .toLowerCase()
                        .replace(/[^a-z0-9]+/g, '_')
                        .replace(/^_+|_+$/g, '')
                        .replace(/_+/g, '_')
                        .slice(0, 30);

                    if (slug && !/^[a-z]/.test(slug)) slug = 'gym_' + slug;

                    slugInput.value = slug;
                });
            }
        })();
    </script>
</body>
</html>
