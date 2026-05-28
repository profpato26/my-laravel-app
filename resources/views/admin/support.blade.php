@extends('layouts.main')

@section('title', 'Support Tickets - SocialViralHub')

@section('content')
<div class="page-header">
    <h1>Support Tickets</h1>
</div>

<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 2rem;">
    <div class="card" style="text-align: center;">
        <div style="font-size: 2rem; font-weight: bold; color: #00d2ff;">{{ $openCount }}</div>
        <div style="color: rgba(255,255,255,0.6);">Open Tickets</div>
    </div>
    <div class="card" style="text-align: center;">
        <div style="font-size: 2rem; font-weight: bold; color: #ffa500;">{{ $pendingCount }}</div>
        <div style="color: rgba(255,255,255,0.6);">Pending</div>
    </div>
    <div class="card" style="text-align: center;">
        <div style="font-size: 2rem; font-weight: bold; color: #ff6b6b;">{{ $closedCount }}</div>
        <div style="color: rgba(255,255,255,0.6);">Closed</div>
    </div>
</div>

<div class="card">
    <form method="GET" action="{{ route('admin.support') }}" style="display: flex; gap: 1rem; margin-bottom: 1rem;">
        <input type="text" name="search" placeholder="Search by user name or email..." style="flex: 1;">
        <select name="status" style="width: 150px;">
            <option value="">All Status</option>
            <option value="open">Open</option>
            <option value="pending">Pending</option>
            <option value="closed">Closed</option>
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>
    
    @if($tickets->count() > 0)
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                        <th style="text-align: left; padding: 1rem; color: rgba(255,255,255,0.6);">User</th>
                        <th style="text-align: left; padding: 1rem; color: rgba(255,255,255,0.6);">Subject</th>
                        <th style="text-align: left; padding: 1rem; color: rgba(255,255,255,0.6);">Status</th>
                        <th style="text-align: left; padding: 1rem; color: rgba(255,255,255,0.6);">Created</th>
                        <th style="text-align: left; padding: 1rem; color: rgba(255,255,255,0.6);">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tickets as $ticket)
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                            <td style="padding: 1rem; color: white;">{{ $ticket->user->name }}</td>
                            <td style="padding: 1rem; color: white;">{{ $ticket->subject }}</td>
                            <td style="padding: 1rem;">
                                @if($ticket->status === 'open')
                                    <span style="background: rgba(0,255,136,0.2); color: #00ff88; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem;">Open</span>
                                @elseif($ticket->status === 'pending')
                                    <span style="background: rgba(255,165,0,0.2); color: #ffa500; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem;">Pending</span>
                                @else
                                    <span style="background: rgba(255,107,107,0.2); color: #ff6b6b; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem;">Closed</span>
                                @endif
                            </td>
                            <td style="padding: 1rem; color: rgba(255,255,255,0.6);">{{ $ticket->created_at->format('M d, Y') }}</td>
                            <td style="padding: 1rem;">
                                <a href="{{ route('admin.support.show', $ticket->id) }}" class="btn btn-sm" style="background: rgba(0,210,255,0.2); color: #00d2ff;">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div style="text-align: center; padding: 3rem; color: rgba(255,255,255,0.5);">No support tickets found.</div>
    @endif
</div>
@endsection