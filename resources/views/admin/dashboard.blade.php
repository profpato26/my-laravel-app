@extends('layouts.main')

@section('title', 'Admin Dashboard - SocialViralHub')

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
<div class="page-header">
    <h1>Admin Dashboard</h1>
</div>

<div class="stats-row" style="gap: 0.75rem;">
    <div class="stat-card" style="flex: 1 1 calc(25% - 0.75rem); min-width: 160px;">
        <h3>Pending Deposits</h3>
        <div class="value">{{ $pendingDeposits }}</div>
    </div>
    <div class="stat-card" style="flex: 1 1 calc(25% - 0.75rem); min-width: 160px;">
        <h3>Total Users</h3>
        <div class="value">{{ $totalUsers }}</div>
    </div>
    <div class="stat-card" style="flex: 1 1 calc(25% - 0.75rem); min-width: 160px;">
        <h3>Total Orders</h3>
        <div class="value">{{ $totalOrders }}</div>
    </div>
    <div class="stat-card" style="flex: 1 1 calc(25% - 0.75rem); min-width: 160px;">
        <h3>Total Revenue</h3>
        <div class="value">$<span>{{ number_format($totalRevenue, 2) }}</span></div>
    </div>
</div>

<div class="stats-row" style="gap: 0.75rem;">
    <div class="stat-card" style="flex: 1 1 calc(25% - 0.75rem); min-width: 160px; background: linear-gradient(135deg, #00d2ff 0%, #8a2be2 100%);">
        <h3>Visitors Today</h3>
        <div class="value">{{ $visitorsToday }}</div>
        <p style="font-size: 0.8rem; opacity: 0.8;">Unique: {{ $uniqueToday }}</p>
    </div>
    <div class="stat-card" style="flex: 1 1 calc(25% - 0.75rem); min-width: 160px; background: linear-gradient(135deg, #ff0080 0%, #8a2be2 100%);">
        <h3>This Week</h3>
        <div class="value">{{ $visitorsWeekly }}</div>
        <p style="font-size: 0.8rem; opacity: 0.8;">Unique: {{ $uniqueWeekly }}</p>
    </div>
    <div class="stat-card" style="flex: 1 1 calc(25% - 0.75rem); min-width: 160px; background: linear-gradient(135deg, #00ff88 0%, #00d2ff 100%);">
        <h3>This Month</h3>
        <div class="value">{{ $visitorsMonthly }}</div>
        <p style="font-size: 0.8rem; opacity: 0.8;">Unique: {{ $uniqueMonthly }}</p>
    </div>
    <div class="stat-card" style="flex: 1 1 calc(25% - 0.75rem); min-width: 160px;">
        <h3>Unique Visitors</h3>
        <div class="value">{{ $uniqueMonthly }}</div>
    </div>
</div>

<div class="stat-card card" style="max-width: 100%; overflow: hidden;">
    <h3>Visitor Chart (Last 7 Days)</h3>
    <div style="height: 200px; max-width: 100%;">
        <canvas id="visitorChart"></canvas>
    </div>
</div>

@push('scripts')
<script>
    const dailyStats = @json($dailyStats);
    const labels = dailyStats.map(stat => new Date(stat.date).toLocaleDateString('en-US', { month: 'short', day: 'numeric' }));
    const data = dailyStats.map(stat => stat.count);
    
    new Chart(document.getElementById('visitorChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Visitors',
                data: data,
                backgroundColor: 'rgba(0, 210, 255, 0.7)',
                borderColor: '#00d2ff',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { 
                    beginAtZero: true,
                    grid: { color: 'rgba(255,255,255,0.1)' },
                    ticks: { color: 'rgba(255,255,255,0.6)', font: { size: 10 } }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: 'rgba(255,255,255,0.6)', font: { size: 10 } }
                }
            }
        }
    });
</script>
@endpush

<div class="stats-row" style="gap: 0.75rem; margin-top: 1.5rem;">
    <div class="stat-card" style="flex: 1 1 calc(25% - 0.75rem); min-width: 160px; background: linear-gradient(135deg, #ff6b00 0%, #ff0080 100%);">
        <h3>Total Referrals</h3>
        <div class="value">{{ $totalReferrals }}</div>
        <p style="font-size: 0.8rem; opacity: 0.8;">Referred users</p>
    </div>
    <div class="stat-card" style="flex: 1 1 calc(25% - 0.75rem); min-width: 160px; background: linear-gradient(135deg, #00ff88 0%, #00d2ff 100%);">
        <h3>Active Referrers</h3>
        <div class="value">{{ $activeReferrers }}</div>
        <p style="font-size: 0.8rem; opacity: 0.8;">Users earning</p>
    </div>
    <div class="stat-card" style="flex: 1 1 calc(25% - 0.75rem); min-width: 160px; background: linear-gradient(135deg, #8a2be2 0%, #00d2ff 100%);">
        <h3>Referral Earnings</h3>
        <div class="value">${{ number_format($totalReferralEarnings, 2) }}</div>
        <p style="font-size: 0.8rem; opacity: 0.8;">Total paid</p>
    </div>
    <div class="stat-card" style="flex: 1 1 calc(25% - 0.75rem); min-width: 160px; background: linear-gradient(135deg, #00d2ff 0%, #00ff88 100%);">
        <h3>Top Referrer</h3>
        <div class="value" style="font-size: 1rem;">
            {{ $topReferrer ? $topReferrer->name : 'N/A' }}
        </div>
        <p style="font-size: 0.8rem; opacity: 0.8;">
            {{ $topReferrer ? $topReferrer->referral_count . ' referrals - $' . number_format($topReferrer->referral_earnings, 2) : 'No data' }}
        </p>
    </div>
</div>

<div class="stat-card card" style="margin-top: 1.5rem;">
    <h2>Quick Actions</h2>
    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <a href="{{ route('admin.services') }}" class="btn btn-primary">Manage Services</a>
        <a href="{{ route('admin.deposits') }}" class="btn btn-primary">Review Deposits</a>
        <a href="{{ route('admin.payment-settings') }}" class="btn btn-primary">Payment Settings</a>
        <a href="{{ route('admin.users') }}" class="btn btn-primary">View Users</a>
        <a href="{{ route('admin.referrals') }}" class="btn btn-primary">View Referrals</a>
    </div>
</div>
@endsection