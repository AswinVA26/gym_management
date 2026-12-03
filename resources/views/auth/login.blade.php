<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in - {{ config('app.name') }}</title>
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

                    <form method="POST" action="{{ route('register.gym') }}" class="mt-3">
                        @csrf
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

                        <button class="btn btn-primary w-100 py-2 mt-3">
                            <i class="fas fa-rocket me-2"></i>Create gym &amp; start free trial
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

    @include('partials.password-toggle-script')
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
