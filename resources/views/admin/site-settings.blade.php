@extends('layouts.main')

@section('title', 'Site Settings - SocialViralHub')

@push('styles')
<style>
.settings-grid { max-width: 800px; }
.setting-card { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 15px; padding: 2rem; margin-bottom: 1.5rem; }
.setting-card h3 { color: white; margin-bottom: 1rem; font-size: 1.2rem; }
.setting-card p { color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-top: 0.5rem; }
.preview-box { background: rgba(0,0,0,0.3); border-radius: 10px; padding: 1.5rem; margin-top: 1rem; text-align: center; }
.preview-box img { max-width: 200px; max-height: 80px; }
.favicon-preview { width: 32px; height: 32px; }
.api-note { background: rgba(0,210,255,0.1); border-left: 3px solid #00d2ff; padding: 15px; margin-top: 15px; }
.api-note p { color: rgba(255,255,255,0.8); margin: 0; font-size: 0.9rem; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>⚙️ Site Settings</h1>
</div>

@if(session('success'))
<div class="success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('admin.site-settings.update') }}" enctype="multipart/form-data" class="settings-grid">
@csrf

<div class="setting-card">
    <h3>💬 WhatsApp Contact</h3>
    <div class="form-group">
        <label>WhatsApp Number (with country code)</label>
        <input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '+27622131095' }}" placeholder="+27622131095" required>
    </div>
    <p>This number will be used for the WhatsApp chat widget on all pages.</p>
</div>

<div class="setting-card" style="border-color: rgba(0,210,255,0.3)">
    <h3>📱 Virtual Numbers API (HeroSMS)</h3>
    <div class="form-group">
        <label>HeroSMS API Key</label>
        <input type="text" name="smsactivate_api_key" value="{{ $settings['smsactivate_api_key'] ?? '' }}" placeholder="Enter your HeroSMS API key">
    </div>
    <div class="api-note">
        <p><strong>Why HeroSMS?</strong></p>
        <p>✅ Shows available numbers BEFORE purchase</p>
        <p>✅ Instant OTP delivery (under 30 seconds)</p>
        <p>✅ 99.5% success rate</p>
        <p>✅ 180+ countries, 700+ services</p>
        <p style="margin-top:10px">Get API key from: <a href="https://hero-sms.com" target="_blank" style="color:#00d2ff">hero-sms.com</a></p>
    </div>
</div>

<div class="setting-card">
    <h3>🖼️ Website Logo</h3>
    <div class="form-group">
        <label>Upload New Logo (SVG, PNG, JPG - max 2MB)</label>
        <input type="file" name="logo" accept="image/*">
    </div>
    <div class="preview-box">
        <p style="color: rgba(255,255,255,0.6); margin-bottom: 0.5rem; font-size: 0.85rem;">Current Logo:</p>
        <img src="{{ asset($settings['logo'] ?? 'logo.svg') }}" alt="Logo">
    </div>
</div>

<div class="setting-card">
    <h3>🔖 Favicon</h3>
    <div class="form-group">
        <label>Upload New Favicon (ICO, PNG - max 512KB)</label>
        <input type="file" name="favicon" accept="image/*">
    </div>
    <div class="preview-box">
        <p style="color: rgba(255,255,255,0.6); margin-bottom: 0.5rem; font-size: 0.85rem;">Current Favicon:</p>
        <img src="{{ asset($settings['favicon'] ?? 'favicon.ico') }}" alt="Favicon" class="favicon-preview">
    </div>
</div>

<button type="submit" class="btn btn-primary" style="padding: 1rem 3rem;">Save All Settings</button>
</form>
@endsection