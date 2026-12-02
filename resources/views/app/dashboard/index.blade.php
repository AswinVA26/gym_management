@extends('layouts.app')

@section('title', 'Dashboard')
@section('content')

@php
    $planLabels = array_keys($stats['plan_counts'] ?? []);
    $planValues = array_values($stats['plan_counts'] ?? []);
    $totalPlanActive = array_sum($planValues);
@endphp

<div class="card mb-4" style="padding: 18px 20px;">
    <div class="gh-bento-head d-flex justify-content-between align-items-center">
        <div>
            <p class="gh-eyebrow mb-1">Overview</p>
            <h2 class="gh-page-title mb-1">Dashboard</h2>
            <p class="gh-subtitle mb-0">Live snapshot of your gym performance.</p>
        </div>

        <div class="gh-head-actions">
            <a href="{{ route('app.members.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>New member
            </a>
        </div>
    </div>
</div>

<!-- KPI Bento -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card h-100" style="padding: 16px;">
            <div class="gh-kpi-top">
                <span class="gh-kpi-label">Total Members</span>
                <span class="gh-kpi-ic text-primary"><i class="fas fa-users"></i></span>
            </div>
            <div class="gh-kpi-val">{{ number_format($stats['members_count']) }}</div>
            <div class="gh-kpi-meta mt-auto">All profiles in workspace</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card h-100" style="padding: 16px;">
            <div class="gh-kpi-top">
                <span class="gh-kpi-label">Active Memberships</span>
                <span class="gh-kpi-ic text-success"><i class="fas fa-id-card"></i></span>
            </div>
            <div class="gh-kpi-val">{{ number_format($stats['active_memberships']) }}</div>
            <div class="gh-kpi-meta mt-auto">Currently active plans</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card h-100" style="padding: 16px;">
            <div class="gh-kpi-top">
                <span class="gh-kpi-label">Expiring (30d)</span>
                <span class="gh-kpi-ic text-warning"><i class="fas fa-hourglass-half"></i></span>
            </div>
            <div class="gh-kpi-val {{ $stats['expiring_soon'] ? 'text-danger' : '' }}">{{ number_format($stats['expiring_soon']) }}</div>
            <div class="gh-kpi-meta mt-auto">Needs renewal attention</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card h-100" style="padding: 16px;">
            <div class="gh-kpi-top">
                <span class="gh-kpi-label">Revenue (All time)</span>
                <span class="gh-kpi-ic text-success"><i class="fas fa-money-bill-wave"></i></span>
            </div>
            <div class="gh-kpi-val">₹{{ number_format($stats['revenue_total'], 2) }}</div>
            <div class="gh-kpi-meta mt-auto">This month: ₹{{ number_format($stats['revenue_this_month'], 2) }}</div>
        </div>
    </div>
</div>

<!-- Charts + AI -->
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-5">
        <div class="card h-100" style="padding: 16px;">
            <div class="gh-card-head">
                <div>
                    <p class="gh-eyebrow mb-1">Insights</p>
                    <h5 class="gh-card-title mb-0">Membership mix</h5>
                </div>
                <span class="gh-chip">{{ $totalPlanActive }} active</span>
            </div>
            <div class="gh-chart-wrap">
                <canvas id="planMixChart" aria-label="Membership mix chart" role="img"></canvas>
            </div>
            <div class="gh-mini-list mt-3">
                <div class="gh-mini-row"><span class="text-muted">Attendance today</span><strong>{{ number_format($stats['attendance_today']) }}</strong></div>
                <div class="gh-mini-row"><span class="text-muted">Attendance this week</span><strong>{{ number_format($stats['attendance_this_week']) }}</strong></div>
                <div class="gh-mini-row"><span class="text-muted">Inactive members</span><strong>{{ number_format($stats['inactive_members']) }}</strong></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-7">
        <div class="card h-100" style="padding: 16px;">
            <div class="gh-card-head">
                <div>
                    <p class="gh-eyebrow mb-1">AI</p>
                    <h5 class="gh-card-title mb-0"><i class="fas fa-robot me-2 text-primary"></i>AI Insights</h5>
                </div>
                <span class="badge text-bg-secondary" id="ai-insights-badge">loading</span>
            </div>
            <div data-react-widget="AiInsights" data-endpoint="{{ route('app.ai.insights') }}"></div>
        </div>
    </div>
</div>

<!-- Lists -->
<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="card h-100" style="padding: 16px;">
            <div class="gh-card-head">
                <div>
                    <p class="gh-eyebrow mb-1">Members</p>
                    <h5 class="gh-card-title mb-0">Recent members</h5>
                </div>
                <a href="{{ route('app.members.index') }}" class="gh-link">View all</a>
            </div>
            <div class="gh-list">
                @forelse($recentMembers as $member)
                    <div class="gh-list-item">
                        <div class="gh-list-main">
                            <div class="gh-avatar">{{ strtoupper(substr($member->name,0,1)) }}</div>
                            <div>
                                <div class="gh-list-title">{{ $member->name }}</div>
                                <div class="gh-list-sub">{{ $member->member_code }} · {{ $member->trainer?->name ?? 'No trainer' }}</div>
                            </div>
                        </div>
                        <a href="{{ route('app.members.show', $member) }}" class="btn btn-sm btn-icon btn-outline-primary" data-tooltip="View member" aria-label="View member">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                @empty
                    <p class="text-muted mb-0">No members yet. <a href="{{ route('app.members.create') }}">Add your first member</a>.</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="card h-100" style="padding: 16px;">
            <div class="gh-card-head">
                <div>
                    <p class="gh-eyebrow mb-1">Renewals</p>
                    <h5 class="gh-card-title mb-0">Expiring in 30 days</h5>
                </div>
                <a href="{{ route('app.memberships.index') }}" class="gh-link">Manage</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle gh-table">
                    <thead><tr><th>Member</th><th>Plan</th><th>Expires</th><th class="text-end">Action</th></tr></thead>
                    <tbody>
                    @forelse($expiring as $membership)
                        <tr>
                            <td class="fw-semibold">{{ $membership->member->name }}</td>
                            <td>{{ $membership->plan->plan_name }}</td>
                            <td>{{ $membership->end_date->format('d M Y') }}</td>
                            <td class="text-end">
                                <a href="{{ route('app.memberships.edit', $membership) }}" class="btn btn-sm btn-icon btn-outline-success" data-tooltip="Renew membership" aria-label="Renew membership">
                                    <i class="fas fa-rotate"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted text-center py-3">No memberships expiring soon.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-0">
    <div class="col-12">
        <div class="card" style="padding: 16px;">
            <div class="gh-card-head">
                <div>
                    <p class="gh-eyebrow mb-1">Payments</p>
                    <h5 class="gh-card-title mb-0">Recent payments</h5>
                </div>
                <a href="{{ route('app.payments.index') }}" class="gh-link">View all</a>
            </div>
            <div class="gh-list">
                @forelse($recentPayments as $payment)
                    <div class="gh-list-item">
                        <div class="gh-list-main">
                            <div class="gh-avatar gh-avatar-green"><i class="fas fa-receipt"></i></div>
                            <div>
                                <div class="gh-list-title">{{ $payment->member->name }}</div>
                                <div class="gh-list-sub">{{ ucfirst($payment->method) }} · {{ $payment->paid_at->format('d M Y') }}</div>
                            </div>
                        </div>
                        <span class="gh-amount">₹{{ number_format($payment->amount, 2) }}</span>
                    </div>
                @empty
                    <p class="text-muted mb-0">No payments recorded. <a href="{{ route('app.payments.create') }}">Record one</a>.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const planLabels = {!! json_encode($planLabels, JSON_UNESCAPED_UNICODE) !!};
    const planValues = {!! json_encode($planValues, JSON_UNESCAPED_UNICODE) !!};
    const el = document.getElementById('planMixChart');
    if (!el || !window.Chart) return;

    const hasData = Array.isArray(planValues) && planValues.length > 0 && planValues.some(v => Number(v) > 0);
    const dataValues = hasData ? planValues : [1];
    const dataLabels = hasData ? planLabels : ['No active plans'];

    new Chart(el, {
        type: 'doughnut',
        data: {
            labels: dataLabels,
            datasets: [{
                data: dataValues,
                backgroundColor: ['#6366f1', '#10b981', '#f59e0b', '#06b6d4', '#ec4899', '#8b5cf6'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true, padding: 14 } }
            }
        }
    });
})();
</script>
@endpush

@endsection