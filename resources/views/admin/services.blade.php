@extends('layouts.main')

@section('title', 'Manage Services - SocialViralHub')

@section('content')
<?php use App\Helpers\PriceHelper; ?>
<div class="page-header">
    <h1>Manage Services</h1>
</div>

<div style="background: linear-gradient(135deg, rgba(0,210,255,0.1), rgba(138,43,226,0.1)); border: 1px solid rgba(0,210,255,0.3); border-radius: 15px; padding: 1rem; margin-bottom: 1.5rem;">
    <div style="display: flex; align-items: center; gap: 1rem;">
        <span style="font-size: 1.5rem;">💱</span>
        <div>
            <div style="color: white; font-weight: 600;">Exchange Rate</div>
            <div style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">1 USD = ₦{{ number_format(PriceHelper::getExchangeRate()) }} (Nigerian Naira)</div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

<div class="card">
    <h2>Add New Service</h2>
    <form method="POST" action="{{ route('admin.services.store') }}">
        @csrf
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <div class="form-group">
                <label>Service Name</label>
                <input type="text" name="service_name" placeholder="e.g., Instagram Likes" required>
            </div>
            <div class="form-group">
                <label>Service Type</label>
                <select name="service_type" required>
                    <option value="">Select type</option>
                    <option value="likes">Instagram Likes</option>
                    <option value="followers">Instagram Followers</option>
                    <option value="comments">Instagram Comments</option>
                    <option value="bluetick">Bluetick Verification</option>
                    <option value="bulk_email">Bulk Email</option>
                    <option value="whatsapp">WhatsApp Marketing</option>
                    <option value="fb_likes">Facebook Likes</option>
                    <option value="fb_followers">Facebook Followers</option>
                    <option value="tiktok_likes">TikTok Likes</option>
                    <option value="tiktok_followers">TikTok Followers</option>
                    <option value="youtube_subs">YouTube Subscribers</option>
                    <option value="youtube_views">YouTube Views</option>
                </select>
            </div>
            <div class="form-group">
                <label>Price Per Unit (USD)</label>
                <input type="number" name="price_per_unit" step="0.01" min="0" placeholder="0.01" required>
                <small style="color: rgba(255,255,255,0.5);">Enter price in US Dollars</small>
            </div>
            <div class="form-group">
                <label>Description</label>
                <input type="text" name="description" placeholder="Brief description">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Add Service</button>
    </form>
</div>

<div class="card">
    <h2>All Services</h2>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Type</th>
                <th>Price (USD)</th>
                <th>Price (Naira)</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($services as $service)
            <tr>
                <td>{{ $service->service_name }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $service->service_type)) }}</td>
                <td style="color: #00d2ff; font-weight: 600;">${{ number_format($service->price_per_unit, 2) }}</td>
                <td style="color: #00ff88; font-weight: 600;">₦{{ number_format($service->price_per_unit * PriceHelper::getExchangeRate(), 2) }}</td>
                <td>
                    <span class="status-badge {{ $service->is_active ? 'status-active' : 'status-rejected' }}">
                        {{ $service->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <form method="POST" action="{{ route('admin.services.destroy', $service->id) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm" style="background: rgba(255,107,107,0.2); color: #ff6b6b;">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
