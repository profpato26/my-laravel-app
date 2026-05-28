@extends('layouts.main')

@section('title', 'Support - SocialViralHub')

@section('content')
<div class="page-header">
    <h1>Support Tickets</h1>
    <a href="{{ route('support.create') }}" class="btn btn-primary">Create New Ticket</a>
</div>

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

@if($tickets->count() > 0)
    <div class="card">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                        <th style="text-align: left; padding: 1rem; color: rgba(255,255,255,0.6);">Subject</th>
                        <th style="text-align: left; padding: 1rem; color: rgba(255,255,255,0.6);">Status</th>
                        <th style="text-align: left; padding: 1rem; color: rgba(255,255,255,0.6);">Created</th>
                        <th style="text-align: left; padding: 1rem; color: rgba(255,255,255,0.6);">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tickets as $ticket)
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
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
                                <a href="{{ route('support.show', $ticket->id) }}" class="btn btn-sm" style="background: rgba(0,210,255,0.2); color: #00d2ff;">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="card">
        <div style="text-align: center; padding: 3rem; color: rgba(255,255,255,0.5);">
            <p>No support tickets yet.</p>
            <p>Create a ticket to get help from our support team.</p>
            <a href="{{ route('support.create') }}" class="btn btn-primary" style="display: inline-block; margin-top: 1rem;">Create Ticket</a>
        </div>
    </div>
@endif
@endsection