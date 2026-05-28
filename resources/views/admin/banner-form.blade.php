@extends('layouts.main')

@section('title', $banner->exists ? 'Edit Banner' : 'Create Banner')

@section('content')
<div class="page-header">
    <h1>{{ $banner->exists ? 'Edit Banner' : 'Create New Banner' }}</h1>
</div>

<div class="card" style="max-width: 800px;">
    {{-- We check $banner->exists to determine if we are updating or creating --}}
    <form method="POST" action="{{ $banner->exists ? route('admin.banner.update', $banner->id) : route('admin.banner.store') }}" enctype="multipart/form-data">
        @csrf
        
        @if($banner->exists)
            @method('PUT')
        @endif
        
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" value="{{ old('title', $banner->title) }}" required>
        </div>
        
        <div class="form-group">
            <label>Content / Message</label>
            <textarea name="content" rows="4" style="width: 100%; padding: 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; color: #fff;">{{ old('content', $banner->content) }}</textarea>
        </div>
        
        <div class="form-group">
            <label>Image (optional)</label>
            <input type="file" name="image" accept="image/*">
            @if($banner->image)
            <p style="color: rgba(255,255,255,0.5); margin-top: 10px;">
                Current: <img src="{{ asset($banner->image) }}" style="max-height: 100px;">
            </p>
            @endif
        </div>
        
        <div class="form-group">
            <label>Link (optional)</label>
            <input type="url" name="link" value="{{ old('link', $banner->link) }}" placeholder="https://...">
        </div>
        
        <div class="form-group">
            <label>Button Text</label>
            <input type="text" name="button_text" value="{{ old('button_text', $banner->button_text ?? 'Learn More') }}">
        </div>
        
        <div class="form-group">
            <label>Type</label>
            <select name="type" required style="width: 100%; padding: 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; color: #fff;">
                <option value="popup" {{ old('type', $banner->type) == 'popup' ? 'selected' : '' }}>Popup Modal</option>
                <option value="banner" {{ old('type', $banner->type) == 'banner' ? 'selected' : '' }}>Top Banner</option>
                <option value="announcement" {{ old('type', $banner->type) == 'announcement' ? 'selected' : '' }}>Announcement Bar</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Display Duration (seconds)</label>
            <input type="number" name="display_duration" value="{{ old('display_duration', $banner->display_duration ?? 10) }}" min="1" max="300">
            <small style="color: rgba(255,255,255,0.5);">How long to show before auto-close (popup only)</small>
        </div>
        
        <div class="form-group">
            <label>Start Date (optional)</label>
            {{-- We use the ?-> operator to safely handle null dates --}}
            <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $banner->starts_at?->format('Y-m-d\TH:i')) }}">
        </div>
        
        <div class="form-group">
            <label>End Date (optional)</label>
            <input type="datetime-local" name="expires_at" value="{{ old('expires_at', $banner->expires_at?->format('Y-m-d\TH:i')) }}">
        </div>
        
        <div class="form-group">
            <label>
                {{-- Default to checked (true) if it's a new banner --}}
                <input type="checkbox" name="is_active" {{ old('is_active', $banner->exists ? $banner->is_active : true) ? 'checked' : '' }} style="margin-right: 10px;">
                Active (show to users)
            </label>
        </div>
        
        <button type="submit" class="btn btn-primary" style="padding: 15px 40px;">
            {{ $banner->exists ? 'Update Banner' : 'Create Banner' }}
        </button>
    </form>
</div>
@endsection
