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
</head>
<body class="auth-page">
    @include('partials.theme-toggle')

    <div class="card auth-card">
        <div class="card-body auth-card-body">
            <div class="text-center mb-4">
                <h3 class="mb-1"><i class="fas fa-dumbbell text-primary"></i> {{ config('app.name') }}</h3>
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
                First time? Ask your platform administrator for an account.
            </div>
        </div>
    </div>

    <script>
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
</body>
</html>