@extends('layouts.main')

@section('title', 'Manage Users - SocialViralHub')

@section('content')
<div class="page-header">
    <h1>Manage Users</h1>
</div>

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="error">{{ session('error') }}</div>
@endif

<div class="card">
    <h2>All Users</h2>
    @if($users->count() > 0)
        @foreach($users as $user)
            <div style="background: rgba(255,255,255,0.05); border-radius: 10px; padding: 1rem; margin-bottom: 1rem;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                    <div>
                        <div style="color: white; font-weight: 600; font-size: 1.1rem;">{{ $user->name }}</div>
                        <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">{{ $user->email }}</div>
                        <div style="color: #00d2ff; font-weight: 600;">Balance: ${{ number_format($user->balance, 2) }}</div>
                        <div style="color: rgba(255,255,255,0.5); font-size: 0.8rem;">
                            Referrals: {{ $user->referral_count }} | Earnings: ${{ number_format($user->referral_earnings, 2) }}
                        </div>
                    </div>
                    <span class="status-badge {{ $user->role === 'admin' ? 'badge-admin' : 'badge-user' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
                
                <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1rem; margin-top: 0.5rem;">
                    <div style="font-size: 0.85rem; color: rgba(255,255,255,0.6); margin-bottom: 0.5rem;">Quick Actions:</div>
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        <form method="POST" action="{{ route('admin.users.add-funds', $user->id) }}" style="display: flex; gap: 0.5rem; align-items: center;">
                            @csrf
                            <input type="number" name="amount" placeholder="Amount" step="0.01" min="0.01" style="width: 80px; padding: 0.4rem; border-radius: 5px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: white;" required>
                            <button type="submit" class="btn btn-sm" style="background: rgba(0,255,107,0.2); color: #00ff6b; padding: 0.4rem 0.8rem;">Add Funds</button>
                        </form>
                        
                        <form method="POST" action="{{ route('admin.users.deduct-funds', $user->id) }}" style="display: flex; gap: 0.5rem; align-items: center;">
                            @csrf
                            <input type="number" name="amount" placeholder="Amount" step="0.01" min="0.01" style="width: 80px; padding: 0.4rem; border-radius: 5px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: white;" required>
                            <button type="submit" class="btn btn-sm" style="background: rgba(255,107,107,0.2); color: #ff6b6b; padding: 0.4rem 0.8rem;">Deduct</button>
                        </form>
                        
                        <form method="POST" action="{{ route('admin.users.login-as', $user->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm" style="background: rgba(138,43,226,0.2); color: #8a2be2; padding: 0.4rem 0.8rem;">Login as User</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div style="color: rgba(255,255,255,0.5); text-align: center; padding: 2rem;">No users yet</div>
    @endif
</div>

@if(Session::has('admin_id'))
<div class="card" style="margin-top: 2rem; background: rgba(138,43,226,0.1); border: 1px solid rgba(138,43,226,0.3);">
    <h2>Admin Mode</h2>
    <p style="color: white;">You are currently logged in as a user. </p>
    <a href="{{ route('admin.switch-back') }}" class="btn btn-primary" style="margin-top: 1rem;">Switch Back to Admin</a>
</div>
@endif
@endsection

@section('extra_styles')
<style>
.badge-admin { background: linear-gradient(135deg, #8a2be2, #ff0080); color: white; }
.badge-user { background: linear-gradient(135deg, #00d2ff, #00ff88); color: white; }
</style>
@endsection
