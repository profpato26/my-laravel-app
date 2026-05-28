@extends('layouts.main')

@section('title', 'Refer & Earn - SocialViralHub')

@section('content')
<div class="page-header">
    <h1>Refer & Earn</h1>
</div>

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="error">{{ session('error') }}</div>
@endif

<div class="stats-grid">
    <div class="stat-card">
        <h3>Your Referral Code</h3>
        <div class="value" style="font-size: 1.5rem;">{{ $user->referral_code }}</div>
    </div>
    <div class="stat-card">
        <h3>Total Referrals</h3>
        <div class="value"><span>{{ $user->referral_count }}</span></div>
    </div>
    <div class="stat-card">
        <h3>Referral Earnings</h3>
        <div class="value"><span>${{ number_format($user->referral_earnings, 2) }}</span></div>
    </div>
    <div class="stat-card">
        <h3>Main Balance</h3>
        <div class="value"><span>${{ number_format($user->balance, 2) }}</span></div>
    </div>
</div>

@if($user->referral_earnings > 0)
<div class="card">
    <h2>Transfer Referral Earnings</h2>
    <p style="color: rgba(255,255,255,0.7); margin-bottom: 1rem;">You have ${{ number_format($user->referral_earnings, 2) }} in referral earnings. Transfer to main balance to use for services.</p>
    <form method="POST" action="{{ route('referral.transfer') }}" style="display: flex; gap: 1rem; align-items: flex-end;">
        @csrf
        <div class="form-group" style="margin-bottom: 0; flex: 1;">
            <label>Amount to Transfer</label>
            <input type="number" name="amount" value="{{ $user->referral_earnings }}" step="0.01" min="0.01" max="{{ $user->referral_earnings }}">
        </div>
        <button type="submit" class="btn btn-primary">Transfer to Main Balance</button>
    </form>
</div>
@endif

<div class="card">
    <h2>Share Your Referral Link</h2>
    <p style="color: rgba(255,255,255,0.7); margin-bottom: 1rem;">Share your unique referral link with friends and earn ${{ number_format($settings->referrer_bonus, 2) }} for each person who signs up!</p>
    
    <div class="referral-box">
        <h3>Your Referral Link</h3>
        <div class="referral-link">
            <input type="text" value="{{ url('/register?ref=' . $user->referral_code) }}" readonly id="referralLink">
            <button onclick="copyReferralLink()">Copy</button>
        </div>
    </div>
</div>

<div class="card">
    <h2>Your Referrals</h2>
    @if($referrals->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                @foreach($referrals as $referral)
                    <tr>
                        <td>{{ $referral->name }}</td>
                        <td>{{ $referral->email }}</td>
                        <td>{{ $referral->created_at->format('M d, Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="color: rgba(255,255,255,0.5); text-align: center; padding: 2rem;">No referrals yet. Share your link to start earning!</p>
    @endif
</div>

<div class="card">
    <h2>How It Works</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
        <div style="text-align: center; padding: 1rem;">
            <div style="font-size: 2rem; margin-bottom: 0.5rem;">1️⃣</div>
            <h4 style="color: white; margin-bottom: 0.5rem;">Share Your Link</h4>
            <p style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">Send your unique referral link to friends</p>
        </div>
        <div style="text-align: center; padding: 1rem;">
            <div style="font-size: 2rem; margin-bottom: 0.5rem;">2️⃣</div>
            <h4 style="color: white; margin-bottom: 0.5rem;">They Sign Up</h4>
            <p style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">Friends register using your referral code</p>
        </div>
        <div style="text-align: center; padding: 1rem;">
            <div style="font-size: 2rem; margin-bottom: 0.5rem;">3️⃣</div>
            <h4 style="color: white; margin-bottom: 0.5rem;">Earn Rewards</h4>
            <p style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">Get ${{ number_format($settings->referrer_bonus, 2) }} for each referral + they get ${{ number_format($settings->referee_bonus, 2) }}</p>
        </div>
    </div>
</div>
@endsection

@section('extra_scripts')
<script>
function copyReferralLink() {
    const copyText = document.getElementById("referralLink");
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(copyText.value);
    alert("Referral link copied!");
}
</script>
@endsection
