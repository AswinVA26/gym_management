@extends('layouts.app')

@section('title', 'Gyms (Platform)')
@section('content')

@php
    $totalGyms = $stats['total'];
    $activeGyms = $stats['active'];
    $pendingGyms = $stats['pending'];
    $suspendedGyms = $stats['suspended'];
    $statusTotal = $activeGyms + $pendingGyms + $suspendedGyms;
@endphp

<style>
    /* Compact KPI Cards */
    .gh-kpi-card {
        height: 145px;
        padding: 14px 16px;
        display: flex;
        flex-direction: column;
        margin-bottom: 0;
        overflow: hidden;
    }

    .gh-kpi-card .gh-kpi-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .gh-kpi-card .gh-kpi-val {
        font-size: 27px;
        font-weight: 700;
        line-height: 1.2;
        margin-top: 12px;
    }

    .gh-kpi-card .gh-kpi-meta {
        font-size: 12px;
        color: var(--bs-secondary-color, #64748b);
        margin-top: auto;
    }

    /* Status Mix Doughnut */
    .gh-status-chart {
        position: relative;
        width: 100%;
        max-width: 110px;
        height: 85px;
        margin: auto;
        flex: 1;
        min-height: 0;
    }

    .gh-status-chart canvas {
        width: 100% !important;
        height: 100% !important;
    }

    .gh-chart-center {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }

    .gh-chart-number {
        font-size: 17px;
        font-weight: 700;
        line-height: 1.2;
    }

    .gh-chart-label {
        font-size: 9px;
        color: var(--bs-secondary-color, #64748b);
    }

    @media (max-width: 575.98px) {
        .gh-kpi-card {
            height: 135px;
        }
    }
</style>

<!-- Page Header -->
<div class="card mb-4" style="padding: 18px 20px;">
    <div class="gh-bento-head d-flex justify-content-between align-items-center">
        <div>
            <p class="gh-eyebrow mb-1">Platform</p>
            <h2 class="gh-page-title mb-1">Gyms</h2>
            <p class="gh-subtitle mb-0">Manage tenants, status, and quick actions.</p>
        </div>

        <div class="gh-head-actions">
            <a href="{{ route('platform.tenants.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>New Gym
            </a>
        </div>
    </div>
</div>

<!-- KPI Cards -->
<div class="row g-3 mb-4">

    <!-- Total Gyms -->
    <div class="col-12 col-sm-6 col-lg">
        <div class="card gh-kpi-card">
            <div class="gh-kpi-top">
                <span class="gh-kpi-label">Total gyms</span>
                <span class="gh-kpi-ic text-primary">
                    <i class="fas fa-building"></i>
                </span>
            </div>

            <div class="gh-kpi-val">
                {{ number_format($totalGyms) }}
            </div>

            <div class="gh-kpi-meta">All registered tenants</div>
        </div>
    </div>

    <!-- Active Gyms -->
    <div class="col-12 col-sm-6 col-lg">
        <div class="card gh-kpi-card">
            <div class="gh-kpi-top">
                <span class="gh-kpi-label">Active</span>
                <span class="gh-kpi-ic text-success">
                    <i class="fas fa-circle-check"></i>
                </span>
            </div>

            <div class="gh-kpi-val text-success">
                {{ number_format($activeGyms) }}
            </div>

            <div class="gh-kpi-meta">Approved and active</div>
        </div>
    </div>

    <!-- Pending Gyms -->
    <div class="col-12 col-sm-6 col-lg">
        <div class="card gh-kpi-card">
            <div class="gh-kpi-top">
                <span class="gh-kpi-label">Pending</span>
                <span class="gh-kpi-ic text-warning">
                    <i class="fas fa-hourglass-half"></i>
                </span>
            </div>

            <div class="gh-kpi-val text-warning">
                {{ number_format($pendingGyms) }}
            </div>

            <div class="gh-kpi-meta">Free trials awaiting review</div>
        </div>
    </div>

    <!-- Suspended Gyms -->
    <div class="col-12 col-sm-6 col-lg">
        <div class="card gh-kpi-card">
            <div class="gh-kpi-top">
                <span class="gh-kpi-label">Suspended</span>
                <span class="gh-kpi-ic text-danger">
                    <i class="fas fa-ban"></i>
                </span>
            </div>

            <div class="gh-kpi-val text-danger">
                {{ number_format($suspendedGyms) }}
            </div>

            <div class="gh-kpi-meta">Access has been paused</div>
        </div>
    </div>

    <!-- Status Mix -->
    <div class="col-12 col-sm-6 col-lg">
        <div class="card gh-kpi-card">
            <div class="gh-kpi-top">
                <span class="gh-kpi-label">Status mix</span>
                <span class="gh-kpi-ic text-primary">
                    <i class="fas fa-chart-pie"></i>
                </span>
            </div>

            <div class="gh-status-chart">
                <canvas id="gymStatusChart"
                    aria-label="Gym status chart"
                    role="img"></canvas>

                <div class="gh-chart-center">
                    <span class="gh-chart-number">
                        {{ number_format($statusTotal) }}
                    </span>
                    <span class="gh-chart-label">Total gyms</span>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- All Gyms Table -->
<div class="card" style="padding: 16px;">
    <div class="gh-card-head">
        <div>
            <h5 class="gh-card-title mb-2">All gyms</h5>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle gh-table">
            <thead>
                <tr>
                    <th>Gym</th>
                    <th>Slug / DB</th>
                    <th>Staff</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($gyms as $gym)
                    <tr>
                        <td>
                            <div class="gh-list-title">{{ $gym->name }}</div>
                            <div class="text-muted small">
                                {{ $gym->domain ?? '—' }}
                            </div>
                        </td>

                        <td>
                            <code>{{ $gym->slug }}</code><br>
                            <span class="text-muted small">
                                <code>{{ in_array(config('database.default'), ['sqlite']) ? basename($gym->db_name) : $gym->db_name }}</code>
                            </span>
                        </td>

                        <td>{{ $gym->users_count }}</td>

                        <td>
                            <span class="badge bg-{{ $gym->statusBadgeClass() }}">
                                {{ $gym->statusLabel() }}
                            </span>
                            @if($gym->isPending())
                                <div class="text-muted small mt-1">
                                    @if($gym->hasTrialExpired())
                                        <span class="text-danger">
                                            Trial ended {{ $gym->trial_ends_at?->format('M j, Y') }}
                                        </span>
                                    @else
                                        Trial ends {{ $gym->trial_ends_at?->format('M j, Y') }}
                                        ({{ $gym->trialDaysLeft() }}d left)
                                    @endif
                                </div>
                            @endif
                        </td>

                        <td class="text-end">
                            <div class="action-group justify-content-end">

                                @if($gym->isPending())
                                    <form method="POST" action="{{ route('platform.tenants.approve', $gym) }}"
                                        data-confirm="Approve {{ $gym->name }}? The gym will become active and its free trial will end."
                                        data-confirm-title="Approve gym?"
                                        data-confirm-confirm="Approve gym"
                                        data-confirm-variant="success"
                                        data-confirm-icon="fa-circle-check">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-sm btn-icon btn-success"
                                            data-tooltip="Approve gym"
                                            aria-label="Approve gym">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                @else
                                    @if($gym->isActive())
                                        <form method="POST" action="{{ route('platform.tenants.switch', $gym) }}"
                                            data-confirm="Open the {{ $gym->name }} workspace in platform admin mode?"
                                            data-confirm-title="Manage gym?"
                                            data-confirm-confirm="Open workspace"
                                            data-confirm-variant="primary"
                                            data-confirm-icon="fa-eye">
                                            @csrf
                                            <button type="submit"
                                                class="btn btn-sm btn-icon btn-primary"
                                                data-tooltip="Manage gym"
                                                aria-label="Manage gym">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('platform.tenants.toggle', $gym) }}"
                                        data-confirm="{{ $gym->isActive() ? 'Suspend '.$gym->name.'? Staff will lose access until the gym is reactivated.' : 'Activate '.$gym->name.' and restore staff access?' }}"
                                        data-confirm-title="{{ $gym->isActive() ? 'Suspend gym?' : 'Activate gym?' }}"
                                        data-confirm-confirm="{{ $gym->isActive() ? 'Suspend gym' : 'Activate gym' }}"
                                        data-confirm-variant="{{ $gym->isActive() ? 'warning' : 'success' }}"
                                        data-confirm-icon="{{ $gym->isActive() ? 'fa-pause' : 'fa-play' }}">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-sm btn-icon btn-outline-warning"
                                            data-tooltip="{{ $gym->isActive() ? 'Suspend gym' : 'Activate gym' }}"
                                            aria-label="{{ $gym->isActive() ? 'Suspend gym' : 'Activate gym' }}">
                                            <i class="fas {{ $gym->isActive() ? 'fa-pause' : 'fa-play' }}"></i>
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('platform.tenants.edit', $gym) }}"
                                    class="btn btn-sm btn-icon btn-outline-secondary"
                                    data-tooltip="Edit gym"
                                    aria-label="Edit gym">
                                    <i class="fas fa-pen"></i>
                                </a>

                                <form method="POST"
                                    action="{{ route('platform.tenants.destroy', $gym) }}"
                                    data-confirm="Permanently delete {{ $gym->name }} and its entire database? This cannot be undone."
                                    data-confirm-title="Delete gym permanently?"
                                    data-confirm-confirm="Delete gym"
                                    data-confirm-variant="danger"
                                    data-confirm-icon="fa-trash">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="btn btn-sm btn-icon btn-outline-danger"
                                        data-tooltip="Delete gym"
                                        aria-label="Delete gym">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            No gyms yet. Create your first gym to provision an isolated database.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $gyms->links() }}
    </div>
</div>

@push('scripts')
<script>
(function () {
    const el = document.getElementById('gymStatusChart');

    if (!el || !window.Chart) return;

    const active = Number({!! json_encode((int) $activeGyms) !!});
    const pending = Number({!! json_encode((int) $pendingGyms) !!});
    const suspended = Number({!! json_encode((int) $suspendedGyms) !!});
    const hasData = (active + pending + suspended) > 0;

    new Chart(el, {
        type: 'doughnut',

        data: {
            labels: hasData
                ? ['Active', 'Pending', 'Suspended']
                : ['No data'],

            datasets: [{
                data: hasData
                    ? [active, pending, suspended]
                    : [1],

                backgroundColor: hasData
                    ? ['#10b981', '#f59e0b', '#ef4444']
                    : ['#9aa3b5'],

                borderWidth: 0,
                hoverOffset: 3
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '76%',
            radius: '95%',

            plugins: {
                legend: {
                    display: false
                },

                tooltip: {
                    enabled: hasData
                }
            }
        }
    });
})();
</script>
@endpush

@endsection
