@extends('layouts.main')

@section('title', 'Referral Management - SocialViralHub')

@push('styles')
<style>
.referral-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}
.stat-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(0,210,255,0.2);
    border-radius: 12px;
    padding: 1.5rem;
    text-align: center;
}
.stat-card h3 {
    color: rgba(255,255,255,0.7);
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}
.stat-card .value {
    font-size: 1.5rem;
    font-weight: bold;
    color: #00d2ff;
}
.referral-table {
    width: 100%;
    border-collapse: collapse;
}
.referral-table th,
.referral-table td {
    padding: 1rem;
    text-align: left;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}
.referral-table th {
    color: rgba(255,255,255,0.7);
    font-weight: 500;
}
.referral-table tr:hover {
    background: rgba(255,255,255,0.02);
}
.badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
}
.badge-success {
    background: rgba(0,255,136,0.1);
    color: #00ff88;
}
.card {
    margin-top: 1.5rem;
}
.tabs {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 1rem;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    padding-bottom: 0.5rem;
}
.tab-btn {
    padding: 0.75rem 1.5rem;
    background: transparent;
    border: none;
    color: rgba(255,255,255,0.7);
    cursor: pointer;
    border-radius: 8px;
}
.tab-btn.active {
    background: rgba(0,210,255,0.2);
    color: #00d2ff;
}
.tab-content {
    display: none;
}
.tab-content.active {
    display: block;
}
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Referral Management</h1>
</div>

<div class="referral-stats">
    <div class="stat-card">
        <h3>Total Referrals</h3>
        <div class="value">{{ $referrals->count() }}</div>
    </div>
    <div class="stat-card">
        <h3>Active Referrers</h3>
        <div class="value">{{ $referrers->count() }}</div>
    </div>
    <div class="stat-card">
        <h3>Total Earnings</h3>
        <div class="value">${{ number_format($totalEarnings, 2) }}</div>
    </div>
</div>

<div class="tabs">
    <button class="tab-btn active" onclick="showTab('referred-by')">Who Referred Who</button>
    <button class="tab-btn" onclick="showTab('top-referrers')">Top Referrers</button>
</div>

<div id="referred-by" class="tab-content active">
    <div class="card">
        <h2>Referral History</h2>
        <table class="referral-table">
            <thead>
                <tr>
                    <th>Referred User</th>
                    <th>Email</th>
                    <th>Referred By</th>
                    <th>Referrer Earnings</th>
                    <th>Date Joined</th>
                </tr>
            </thead>
            <tbody>
                @forelse($referrals as $referral)
                    <tr>
                        <td>{{ $referral->name }}</td>
                        <td>{{ $referral->email }}</td>
                        <td>{{ $referral->referrer->name ?? 'N/A' }}</td>
                        <td>${{ number_format($referral->referral_earnings ?? 0, 2) }}</td>
                        <td>{{ $referral->created_at->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: rgba(255,255,255,0.5);">
                            No referrals yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="top-referrers" class="tab-content">
    <div class="card">
        <h2>Top Referrers</h2>
        <table class="referral-table">
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>Total Referrals</th>
                    <th>Total Earnings</th>
                </tr>
            </thead>
            <tbody>
                @forelse($referrers as $index => $user)
                    <tr>
                        <td>#{{ $index + 1 }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->referral_count }}</td>
                        <td>${{ number_format($user->referral_earnings, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: rgba(255,255,255,0.5);">
                            No referrers yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
function showTab(tabId) {
    document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    
    document.getElementById(tabId).classList.add('active');
    event.target.classList.add('active');
}
</script>
@endpush
@endsection