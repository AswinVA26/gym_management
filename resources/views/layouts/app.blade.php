<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GymHub') - {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    @include('partials.theme')

    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
</head>
<body>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<div class="sidebar">
    <div class="sidebar-header">
        <h5 class="mb-0"><i class="fas fa-dumbbell text-white"></i> {{ config('app.name') }}</h5>
        @if(auth()->user()->isSuperAdmin())
            <small>Platform Admin</small>
        @endif
    </div>

    <nav class="sidebar-nav">
        @php $isOverride = auth()->user()->isSuperAdmin() && app(\App\Services\TenantManager::class)->ready(); @endphp

        @if(auth()->user()->isSuperAdmin())
            <div class="nav-section">Platform</div>
            <a href="{{ route('platform.tenants.index') }}" class="{{ request()->routeIs('platform.*') && !request()->routeIs('app.*') ? 'active' : '' }}">
                <i class="fas fa-building"></i> Gyms
            </a>
            @if($isOverride)
                <div class="nav-section">{{ app(\App\Services\TenantManager::class)->get()->name }}</div>
                <a href="{{ route('app.dashboard') }}" class="{{ request()->routeIs('app.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i> Dashboard
                </a>
            @endif
        @endif

        @if($isOverride === false && !auth()->user()->isSuperAdmin())
            <div class="nav-section">{{ app(\App\Services\TenantManager::class)->ready() ? app(\App\Services\TenantManager::class)->get()->name : 'Workspace' }}</div>
            <a href="{{ route('app.dashboard') }}" class="{{ request()->routeIs('app.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
        @endif

        @if($isOverride === false && !auth()->user()->isSuperAdmin())
            <a href="{{ route('app.members.index') }}" class="{{ request()->routeIs('app.members.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Members
            </a>
            @if(auth()->user()->isGymAdmin())
                <a href="{{ route('app.trainers.index') }}" class="{{ request()->routeIs('app.trainers.*') ? 'active' : '' }}">
                    <i class="fas fa-user-tie"></i> Trainers
                </a>
            @endif
            <a href="{{ route('app.plans.index') }}" class="{{ request()->routeIs('app.plans.*') ? 'active' : '' }}">
                <i class="fas fa-id-card-clip"></i> Plans
            </a>
            <a href="{{ route('app.memberships.index') }}" class="{{ request()->routeIs('app.memberships.*') ? 'active' : '' }}">
                <i class="fas fa-id-card"></i> Memberships
            </a>
            <a href="{{ route('app.attendance.index') }}" class="{{ request()->routeIs('app.attendance.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-check"></i> Attendance
            </a>
            <a href="{{ route('app.payments.index') }}" class="{{ request()->routeIs('app.payments.*') ? 'active' : '' }}">
                <i class="fas fa-money-bill-wave"></i> Payments
            </a>
            <a href="{{ route('app.ai.index') }}" class="{{ request()->routeIs('app.ai.*') ? 'active' : '' }}">
                <i class="fas fa-robot"></i> AI Assistant
            </a>
        @endif

        @if($isOverride)
            <div class="nav-section">Gym Sections</div>
            <a href="{{ route('app.members.index') }}" class="{{ request()->routeIs('app.members.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Members
            </a>
            <a href="{{ route('app.memberships.index') }}" class="{{ request()->routeIs('app.memberships.*') ? 'active' : '' }}">
                <i class="fas fa-id-card"></i> Memberships
            </a>
            <a href="{{ route('app.ai.index') }}" class="{{ request()->routeIs('app.ai.*') ? 'active' : '' }}">
                <i class="fas fa-robot"></i> AI Assistant
            </a>
        @endif

        <div class="nav-section">Account</div>
        @if(auth()->user()->isSuperAdmin() && !$isOverride)
            <a href="{{ route('platform.settings') }}" class="{{ request()->routeIs('platform.settings*') ? 'active' : '' }}">
                <i class="fas fa-gear"></i> Platform
            </a>
        @else
            <a href="{{ route('app.settings') }}" class="{{ request()->routeIs('app.settings') ? 'active' : '' }}">
                <i class="fas fa-gear"></i> {{ auth()->user()->isSuperAdmin() ? 'Gym Settings' : 'Settings' }}
            </a>
        @endif
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-logout">
                <i class="fas fa-right-from-bracket"></i> Logout
            </button>
        </form>
    </nav>
</div>

<div class="content">
    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="sidebar-toggle" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
            <h4 class="mb-0">@yield('title')</h4>
        </div>
        <div class="d-flex align-items-center gap-3">
            @if($isOverride)
                <span class="badge text-bg-warning badge-soft">
                    <i class="fas fa-eye me-1"></i> Viewing {{ app(\App\Services\TenantManager::class)->get()->name }}
                </span>
                <form method="POST" action="{{ route('platform.tenants.leave') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-secondary">Back to Gyms</button>
                </form>
            @endif
            @include('partials.theme-toggle')
            <div class="text-end">
                <strong>{{ auth()->user()->name }}</strong><br>
                <span class="badge text-bg-secondary badge-soft">{{ \App\Models\User::roleLabel(auth()->user()->role) }}</span>
            </div>
        </div>
    </div>

    @include('partials.flash')

    @php $activeTenant = app(\App\Services\TenantManager::class)->get(); @endphp
    @if($activeTenant && $activeTenant->isPending())
        <div class="alert alert-warning d-flex align-items-start gap-2" role="alert">
            <i class="fas fa-hourglass-half mt-1"></i>
            <div>
                @if($activeTenant->hasTrialExpired())
                    <strong>Your free trial ended on {{ $activeTenant->trial_ends_at?->format('M j, Y') }}.</strong>
                    A platform admin must approve this gym before you can continue using the workspace.
                @else
                    <strong>Free trial: {{ $activeTenant->trialDaysLeft() }} {{ \Illuminate\Support\Str::plural('day', $activeTenant->trialDaysLeft()) }} left.</strong>
                    Trial ends {{ $activeTenant->trial_ends_at?->format('M j, Y') }}. A platform admin will review
                    {{ $activeTenant->name }} and can approve it at any time.
                @endif
            </div>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
@include('partials.confirm-dialog')
<script>
    (function () {
        if (!window.bootstrap) return;
        document.querySelectorAll('[data-bs-toggle="tooltip"], [data-tooltip]').forEach(function (element) {
            if (bootstrap.Tooltip.getInstance(element)) return;
            var custom = element.getAttribute('data-tooltip');
            new bootstrap.Tooltip(element, {
                container: 'body',
                trigger: 'hover focus',
                title: custom || element.getAttribute('title') || '',
            });
        });
    })();
</script>
<script>
    (function () {
        var toggle = document.querySelector('.sidebar-toggle');
        var backdrop = document.getElementById('sidebarBackdrop');
        if (!toggle || !backdrop) return;

        function close() { document.body.classList.remove('sidebar-open'); }

        toggle.addEventListener('click', function () {
            document.body.classList.toggle('sidebar-open');
        });
        backdrop.addEventListener('click', close);
        document.querySelectorAll('.sidebar a').forEach(function (link) {
            link.addEventListener('click', close);
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') close();
        });
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 992) close();
        });
    })();
</script>
@include('partials.password-toggle-script')
@stack('scripts')

</body>
</html>