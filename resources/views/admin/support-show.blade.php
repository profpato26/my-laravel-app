@extends('layouts.main')

@section('title', 'Ticket: ' . $ticket->subject . ' - SocialViralHub')

@section('content')
<div class="page-header">
    <h1>{{ $ticket->subject }}</h1>
    <div style="display: flex; gap: 1rem; align-items: center;">
        @if($ticket->status === 'open')
            <span style="background: rgba(0,255,136,0.2); color: #00ff88; padding: 0.5rem 1rem; border-radius: 20px;">Open</span>
        @elseif($ticket->status === 'pending')
            <span style="background: rgba(255,165,0,0.2); color: #ffa500; padding: 0.5rem 1rem; border-radius: 20px;">Pending</span>
        @else
            <span style="background: rgba(255,107,107,0.2); color: #ff6b6b; padding: 0.5rem 1rem; border-radius: 20px;">Closed</span>
        @endif
    </div>
</div>

<div class="card" style="margin-bottom: 1rem;">
    <p style="color: rgba(255,255,255,0.6);">Ticket from <strong style="color: white;">{{ $ticket->user->name }}</strong> ({{ $ticket->user->email }})</p>
</div>

<div class="card">
    <a href="{{ route('admin.support') }}" class="btn btn-secondary" style="display: inline-block; margin-bottom: 1rem;">&larr; Back to Tickets</a>
</div>

<div class="card">
    <h2>Conversation</h2>
    <div style="display: flex; flex-direction: column; gap: 1rem;">
        @foreach($replies as $reply)
            <div style="padding: 1rem; border-radius: 10px; {{ $reply->is_admin_reply ? 'background: rgba(138,43,226,0.2); margin-left: 2rem;' : 'background: rgba(0,210,255,0.1); margin-right: 2rem;' }}">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <strong style="color: {{ $reply->is_admin_reply ? '#8a2be2' : '#00d2ff' }};">{{ $reply->is_admin_reply ? 'Admin' : $ticket->user->name }}</strong>
                    <span style="color: rgba(255,255,255,0.5); font-size: 0.8rem;">{{ $reply->created_at->format('M d, Y h:i A') }}</span>
                </div>
                <p style="color: rgba(255,255,255,0.9); white-space: pre-wrap;">{{ $reply->message }}</p>
            </div>
        @endforeach
    </div>
</div>

@if($ticket->status !== 'closed')
<div class="card">
    <h2>Reply to Customer</h2>
    <form method="POST" action="{{ route('admin.support.reply', $ticket->id) }}">
        @csrf
        <div class="form-group">
            <textarea name="message" rows="4" placeholder="Type your reply to the customer..." required></textarea>
        </div>
        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">Send Reply</button>
            <form method="POST" action="{{ route('admin.support.close', $ticket->id) }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-secondary" onclick="return confirm('Close this ticket?')">Close Ticket</button>
            </form>
        </div>
    </form>
</div>
@else
<div class="card">
    <form method="POST" action="{{ route('admin.support.open', $ticket->id) }}">
        @csrf
        <button type="submit" class="btn btn-primary">Reopen Ticket</button>
    </form>
</div>
@endif
@endsection