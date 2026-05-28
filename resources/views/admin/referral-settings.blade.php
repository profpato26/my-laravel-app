@extends('layouts.main')

@section('title', 'Referral Settings - SocialViralHub')

@section('content')
<div class="page-header">
    <h1>Referral Settings</h1>
</div>

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

<div class="card">
    <h2>Configure Referral Program</h2>
    <form method="POST" action="{{ route('admin.referral-settings.store') }}">
        @csrf
        
        <div class="form-group">
            <label>Referrer Bonus (per referral)</label>
            <input type="number" name="referrer_bonus" value="{{ $settings->referrer_bonus }}" step="0.01" min="0" required>
            <small style="color: rgba(255,255,255,0.5);">Amount the referrer earns when someone signs up using their code</small>
        </div>
        
        <div class="form-group">
            <label>Referee Bonus (new user sign up)</label>
            <input type="number" name="referee_bonus" value="{{ $settings->referee_bonus }}" step="0.01" min="0" required>
            <small style="color: rgba(255,255,255,0.5);">Bonus credited to new user when they sign up with a referral code</small>
        </div>
        
        <div class="form-group">
            <label>Bonus Percentage (on first deposit)</label>
            <input type="number" name="bonus_percentage" value="{{ $settings->bonus_percentage }}" step="0.01" min="0" max="100" required>
            <small style="color: rgba(255,255,255,0.5);">Percentage of deposit amount given as bonus (0-100%)</small>
        </div>
        
        <div class="form-group">
            <label style="display: flex; align-items: center; gap: 10px;">
                <input type="checkbox" name="is_active" value="1" {{ $settings->is_active ? 'checked' : '' }} style="width: auto;">
                Enable Referral Program
            </label>
        </div>
        
        <button type="submit" class="btn btn-primary">Save Settings</button>
    </form>
</div>

<div class="card">
    <h2>Current Settings</h2>
    <table>
        <tr>
            <td><strong>Referrer Bonus:</strong></td>
            <td>${{ number_format($settings->referrer_bonus, 2) }} per referral</td>
        </tr>
        <tr>
            <td><strong>Referee Bonus:</strong></td>
            <td>${{ number_format($settings->referee_bonus, 2) }} on sign up</td>
        </tr>
        <tr>
            <td><strong>Deposit Bonus:</strong></td>
            <td>{{ $settings->bonus_percentage }}% of deposit amount</td>
        </tr>
        <tr>
            <td><strong>Status:</strong></td>
            <td><span class="status-badge {{ $settings->is_active ? 'status-active' : 'status-rejected' }}">{{ $settings->is_active ? 'Active' : 'Inactive' }}</span></td>
        </tr>
    </table>
</div>
@endsection
