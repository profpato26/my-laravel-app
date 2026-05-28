@extends('layouts.main')

@php
function getCryptoIcon($type) {
    $icons = [
        'bitcoin' => '₿',
        'ethereum' => 'Ξ',
        'usdt' => '₮',
        'bnb' => '⬡',
        'litecoin' => 'Ł',
        'solana' => '◎',
        'tron' => '♦',
    ];
    return $icons[$type] ?? '◈';
}
@endphp

@section('title', 'Payment Settings - SocialViralHub')

@section('content')
<div class="page-header">
    <h1>Payment Settings</h1>
</div>

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

<div style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
    <button class="btn btn-secondary active" onclick="showTab('crypto')" id="tab-btn-crypto">Cryptocurrency</button>
    <button class="btn btn-secondary" onclick="showTab('bank')" id="tab-btn-bank">Bank Transfer</button>
</div>

<div id="crypto-tab" class="tab-content">
    <div class="card">
        <h2>Add Cryptocurrency Wallet</h2>
        <form method="POST" action="{{ route('admin.payment-settings.store') }}">
            @csrf
            <input type="hidden" name="payment_type" value="crypto">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <div class="form-group">
                    <label>Cryptocurrency</label>
                    <select name="crypto_type" required>
                        <option value="bitcoin">Bitcoin (BTC)</option>
                        <option value="ethereum">Ethereum (ETH)</option>
                        <option value="usdt">USDT (TRC20/ERC20)</option>
                        <option value="bnb">BNB Smart Chain (BNB)</option>
                        <option value="litecoin">Litecoin (LTC)</option>
                        <option value="solana">Solana (SOL)</option>
                        <option value="tron">Tron (TRX)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Network</label>
                    <input type="text" name="network" placeholder="e.g., TRC20, ERC20" required>
                </div>
            </div>
            <div class="form-group">
                <label>Wallet Address</label>
                <input type="text" name="wallet_address" placeholder="Enter wallet address" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Wallet</button>
        </form>
    </div>

    @if($cryptoSettings->count() > 0)
    <div class="card" style="margin-top: 1rem;">
        <h2>Active Crypto Wallets</h2>
        @foreach($cryptoSettings as $setting)
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: rgba(255,255,255,0.05); border-radius: 10px; margin-bottom: 0.75rem;">
                <div>
                    <div style="color: white; font-weight: 600;">{{ getCryptoIcon($setting->crypto_type) }} {{ strtoupper($setting->crypto_type) }} ({{ $setting->network }})</div>
                    <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">{{ $setting->wallet_address }}</div>
                </div>
                <form method="POST" action="{{ route('admin.payment-settings.destroy', $setting->id) }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm" style="background: rgba(255,107,107,0.2); color: #ff6b6b;">Delete</button>
                </form>
            </div>
        @endforeach
    </div>
    @endif
</div>

<div id="bank-tab" class="tab-content" style="display: none;">
    <div class="card">
        <h2>Add Bank Account</h2>
        <form method="POST" action="{{ route('admin.payment-settings.store') }}">
            @csrf
            <input type="hidden" name="payment_type" value="bank_transfer">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <div class="form-group">
                    <label>Bank Name</label>
                    <input type="text" name="bank_name" placeholder="e.g., First Bank" required>
                </div>
                <div class="form-group">
                    <label>Account Number</label>
                    <input type="text" name="account_number" placeholder="1234567890" required>
                </div>
                <div class="form-group">
                    <label>Account Name</label>
                    <input type="text" name="account_name" placeholder="SocialViralHub Inc." required>
                </div>
            </div>
            <div class="form-group">
                <label>Instructions (optional)</label>
                <textarea name="bank_instructions" placeholder="Any additional instructions for users"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Add Bank Account</button>
        </form>
    </div>

    @if($bankSettings->count() > 0)
    <div class="card" style="margin-top: 1rem;">
        <h2>Active Bank Accounts</h2>
        @foreach($bankSettings as $setting)
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: rgba(255,255,255,0.05); border-radius: 10px; margin-bottom: 0.75rem;">
                <div>
                    <div style="color: white; font-weight: 600;">{{ $setting->bank_name }}</div>
                    <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">{{ $setting->account_number }} | {{ $setting->account_name }}</div>
                    @if($setting->bank_instructions)
                        <div style="color: rgba(255,255,255,0.5); font-size: 0.85rem; margin-top: 0.25rem;">{{ $setting->bank_instructions }}</div>
                    @endif
                </div>
                <form method="POST" action="{{ route('admin.payment-settings.destroy', $setting->id) }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm" style="background: rgba(255,107,107,0.2); color: #ff6b6b;">Delete</button>
                </form>
            </div>
        @endforeach
    </div>
    @endif
</div>
@endsection

@section('extra_scripts')
<script>
function showTab(tab) {
    document.getElementById('tab-btn-crypto').classList.remove('active');
    document.getElementById('tab-btn-bank').classList.remove('active');
    document.getElementById('tab-btn-' + tab).classList.add('active');
    document.getElementById('crypto-tab').style.display = 'none';
    document.getElementById('bank-tab').style.display = 'none';
    document.getElementById(tab + '-tab').style.display = 'block';
}
</script>
@endsection