@extends('layouts.main')

@section('title', 'Notifications - SocialViralHub')

@section('content')
<div class="page-header">
    <h1>Notifications</h1>
    @php $unreadCount = auth()->user()->notifications()->where('is_read', false)->count(); @endphp
    @if($unreadCount > 0)
    <form method="POST" action="{{ route('notifications.mark-all-read') }}">
        @csrf
        <button type="submit" class="btn btn-secondary">Mark All as Read</button>
    </form>
    @endif
</div>

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

@if($notifications->count() > 0)
    @foreach($notifications as $notification)
        <div class="card" style="border-left: 4px solid {{ $notification->is_read ? 'rgba(255,255,255,0.2)' : '#00d2ff' }};">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div style="flex: 1;">
                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                        <span style="font-size: 1.2rem;">
                            @if($notification->type == 'deposit')💰
                            @elseif($notification->type == 'order')📦
                            @elseif($notification->type == 'deduction')💸
                            @elseif($notification->type == 'transfer')🔄
                            @elseif($notification->type == 'campaign')📧
                            @else🔔
                            @endif
                        </span>
                        <h3 style="color: white; margin: 0; font-size: 1rem;">{{ $notification->title }}</h3>
                        @if(!$notification->is_read)
                        <span class="status-badge status-active">New</span>
                        @endif
                    </div>
                    <p style="color: rgba(255,255,255,0.7); margin: 0;">{{ $notification->message }}</p>
                    <div style="color: rgba(255,255,255,0.4); font-size: 0.8rem; margin-top: 0.5rem;">
                        {{ $notification->created_at->format('M d, Y h:i A') }}
                    </div>
                </div>
                @if(!$notification->is_read)
                <form method="POST" action="{{ route('notifications.mark-read', $notification->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-sm" style="background: rgba(255,255,255,0.1); color: white;">Mark Read</button>
                </form>
                @endif
            </div>
        </div>
    @endforeach
    
    <div style="margin-top: 1rem;">
        {{ $notifications->links() }}
    </div>
@else
    <div class="card">
        <div style="color: rgba(255,255,255,0.5); text-align: center; padding: 3rem;">
            <p style="font-size: 3rem; margin-bottom: 1rem;">🔔</p>
            <p>No notifications yet</p>
        </div>
    </div>
@endif
@endsection
