@extends('layouts.main')

@section('title', 'Page Sections - Admin')

@section('content')
<div class="page-header">
    <h1>📄 Page Sections</h1>
    <p style="color: rgba(255,255,255,0.6); margin-top: 5px;">Edit content on the welcome page</p>
</div>

<div class="card" style="margin-bottom: 20px;">
    <h3>Quick Edit Stats Section</h3>
    <form method="POST" action="{{ route('admin.page-sections.update', 1) }}">
        @csrf @method('PUT')
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px;">
            <div class="form-group">
                <label>Active Users Number</label>
                <input type="text" name="stat_1" value="10K+">
            </div>
            <div class="form-group">
                <label>Likes Delivered</label>
                <input type="text" name="stat_2" value="5M+">
            </div>
            <div class="form-group">
                <label>Followers Gained</label>
                <input type="text" name="stat_3" value="1M+">
            </div>
            <div class="form-group">
                <label>Verified Accounts</label>
                <input type="text" name="stat_4" value="500+">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Update Stats</button>
    </form>
</div>

<div class="card" style="margin-bottom: 20px;">
    <h3>Quick Edit Headlines</h3>
    <form method="POST" action="{{ route('admin.page-sections.update', 2) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Hero Headline</label>
            <input type="text" name="headline" value="Boost Your Social Media Presence" style="width: 100%; padding: 12px;">
        </div>
        <div class="form-group">
            <label>Hero Subheadline</label>
            <textarea name="subheadline" rows="2" style="width: 100%; padding: 12px;">Get real followers, likes, views, and comments for Instagram, TikTok, Facebook & more.</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update Headlines</button>
    </form>
</div>

<div class="card">
    <h3>Trust Logos</h3>
    <form method="POST" action="{{ route('admin.page-sections.update', 3) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Featured In (comma separated)</label>
            <input type="text" name="logos" value="Men's Journal, US Weekly, Forbes, TechCrunch" style="width: 100%; padding: 12px;">
        </div>
        <button type="submit" class="btn btn-primary">Update Logos</button>
    </form>
</div>
@endsection

@push('styles')
<style>
.form-group { margin-bottom: 15px; }
.form-group label { display: block; margin-bottom: 5px; font-weight: 600; color: rgba(255,255,255,0.8); }
.form-group input, .form-group textarea { width: 100%; padding: 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; color: #fff; }
</style>
@endpush