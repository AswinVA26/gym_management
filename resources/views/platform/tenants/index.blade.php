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
    /* Bento KPI Grid */
    .gh-bento-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        grid-auto-rows: 124px;
        gap: 10px;
        padding: 10px;
        border: 1px solid var(--gh-border);
        border-radius: var(--gh-radius-lg);
        background: var(--gh-surface-2);
        box-shadow: var(--gh-shadow-sm);
    }

    .gh-bento-tile {
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--gh-border);
        border-radius: var(--gh-radius);
        background: var(--gh-surface);
    }

    .gh-kpi-card {
        display: flex;
        flex-direction: column;
        padding: 16px;
    }

    .gh-kpi-card .gh-kpi-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .gh-kpi-card .gh-kpi-val {
        font-size: 28px;
        font-weight: 750;
        line-height: 1.15;
        letter-spacing: -0.03em;
    }

    .gh-kpi-card .gh-kpi-meta {
        margin-top: auto;
        font-size: 12px;
        color: var(--gh-muted);
    }

    /* Status Mix Feature Tile */
    .gh-bento-tile--feature {
        grid-column: 3 / span 2;
        grid-row: 1 / span 2;
        display: flex;
        flex-direction: column;
        padding: 18px;
    }

    .gh-status-chart {
        position: relative;
        width: 100%;
        max-width: 210px;
        min-height: 130px;
        margin: 6px auto;
        flex: 1;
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
        font-size: 24px;
        font-weight: 750;
        line-height: 1.2;
        letter-spacing: -0.03em;
    }

    .gh-chart-label {
        font-size: 10px;
        color: var(--gh-muted);
    }

    .gh-status-legend {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px 14px;
        margin-top: 8px;
        color: var(--gh-muted);
        font-size: 11px;
    }

    .gh-status-legend-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .gh-status-legend-item strong {
        color: var(--gh-text);
        font-weight: 700;
    }

    .gh-status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    .gh-status-dot--active {
        background: #10b981;
    }

    .gh-status-dot--pending {
        background: #f59e0b;
    }

    .gh-status-dot--suspended {
        background: #ef4444;
    }

    @media (max-width: 991.98px) {
        .gh-bento-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            grid-auto-rows: 120px;
        }

        .gh-bento-tile--feature {
            grid-column: 1 / -1;
            grid-row: auto;
            min-height: 250px;
        }
    }

    @media (max-width: 575.98px) {
        .gh-bento-grid {
            grid-template-columns: minmax(0, 1fr);
            grid-auto-rows: 112px;
            gap: 8px;
            padding: 8px;
        }

        .gh-bento-tile--feature {
            min-height: 240px;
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

<!-- Bento KPI Grid -->
<div class="gh-bento-grid mb-4">

    <!-- Total Gyms -->
    <div class="gh-bento-tile gh-kpi-card">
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

    <!-- Active Gyms -->
    <div class="gh-bento-tile gh-kpi-card">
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

    <!-- Pending Gyms -->
    <div class="gh-bento-tile gh-kpi-card">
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

    <!-- Suspended Gyms -->
    <div class="gh-bento-tile gh-kpi-card">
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

    <!-- Status Mix Feature -->
    <div class="gh-bento-tile gh-bento-tile--feature">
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

        <div class="gh-status-legend">
            <span class="gh-status-legend-item">
                <span class="gh-status-dot gh-status-dot--active"></span>
                Active <strong>{{ number_format($activeGyms) }}</strong>
            </span>
            <span class="gh-status-legend-item">
                <span class="gh-status-dot gh-status-dot--pending"></span>
                Pending <strong>{{ number_format($pendingGyms) }}</strong>
            </span>
            <span class="gh-status-legend-item">
                <span class="gh-status-dot gh-status-dot--suspended"></span>
                Suspended <strong>{{ number_format($suspendedGyms) }}</strong>
            </span>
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
