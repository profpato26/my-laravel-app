@extends('layouts.main')

@section('title', 'Banners - Admin')

@section('content')
<div class="page-header">
    <h1>📢 Banners & Popups</h1>
    <a href="{{ route('admin.banner.create') }}" class="btn btn-primary">+ Add New Banner</a>
</div>

@if(session('success'))
<div class="success">{{ session('success') }}</div>
@endif

<div class="card">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 1px solid rgba(255,255,255, 0.1);">
                <th style="padding: 15px; text-align: left; color: rgba(255,255,255,0.6);">Title</th>
                <th style="padding: 15px; text-align: left; color: rgba(255,255,255,0.6);">Type</th>
                <th style="padding: 15px; text-align: left; color: rgba(255,255,255,0.6);">Duration</th>
                <th style="padding: 15px; text-align: left; color: rgba(255,255,255,0.6);">Status</th>
                <th style="padding: 15px; text-align: left; color: rgba(255,255,255,0.6);">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($banners as $banner)
            <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.05);">
                <td style="padding: 15px;">{{ $banner->title }}</td>
                <td style="padding: 15px;">
                    <span style="background: rgba(0,210,255,0.2); padding: 4px 10px; border-radius: 20px; font-size: 0.8rem;">
                        {{ ucfirst($banner->type) }}
                    </span>
                </td>
                <td style="padding: 15px;">{{ $banner->display_duration }}s</td>
                <td style="padding: 15px;">
                    @if($banner->is_active)
                    <span style="color: #00ff88;">Active</span>
                    @else
                    <span style="color: #ff6b6b;">Inactive</span>
                    @endif
                </td>
                <td style="padding: 15px;">
                    <a href="{{ route('admin.banner.edit', $banner->id) }}" class="btn btn-secondary" style="padding: 5px 15px; font-size: 0.85rem;">Edit</a>
                    <a href="{{ route('admin.banner.toggle', $banner->id) }}" class="btn btn-secondary" style="padding: 5px 15px; font-size: 0.85rem;">
                        {{ $banner->is_active ? 'Disable' : 'Enable' }}
                    </a>
                    <form method="POST" action="{{ route('admin.banner.destroy', $banner->id) }}" style="display: inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn" style="background: rgba(255,107,107,0.2); color: #ff6b6b; padding: 5px 15px; font-size: 0.85rem;" onclick="return confirm('Delete this banner?')">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="padding: 40px; text-align: center; color: rgba(255,255,255,0.5);">
                    No banners yet. Create your first popup or announcement!
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection