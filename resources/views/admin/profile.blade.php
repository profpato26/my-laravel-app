@extends('layouts.main')

@section('title', 'Admin Profile - SocialViralHub')

@push('styles')
<style>
.profile-container {
    max-width: 600px;
    margin: 0 auto;
}
.profile-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(0,210,255,0.2);
    border-radius: 15px;
    padding: 2rem;
    margin-bottom: 1.5rem;
}
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}
.form-group {
    margin-bottom: 1rem;
}
.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    color: rgba(255,255,255,0.8);
}
.form-group input {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid rgba(0,210,255,0.3);
    border-radius: 8px;
    background: rgba(0,0,0,0.3);
    color: white;
    font-size: 1rem;
}
.form-group input:focus {
    outline: none;
    border-color: #00d2ff;
}
.alert {
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1rem;
}
.alert-success {
    background: rgba(0,255,136,0.1);
    border: 1px solid rgba(0,255,136,0.3);
    color: #00ff88;
}
.alert-error {
    background: rgba(255,0,128,0.1);
    border: 1px solid rgba(255,0,128,0.3);
    color: #ff0080;
}
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Admin Profile</h1>
</div>

<div class="profile-container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="profile-card">
        <h2>Update Profile</h2>
        <form method="POST" action="{{ route('admin.profile.update') }}">
            @csrf
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="{{ $admin->name }}" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="{{ $admin->email }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </form>
    </div>

    <div class="profile-card">
        <h2>Change Password</h2>
        <form method="POST" action="{{ route('admin.profile.password') }}">
            @csrf
            <div class="form-group">
                <label>Current Password</label>
                <input type="password" name="current_password" required>
            </div>
            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="new_password" required minlength="6">
            </div>
            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" name="new_password_confirmation" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Password</button>
        </form>
    </div>
</div>
@endsection