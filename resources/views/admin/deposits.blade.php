@extends('layouts.main')

@php
$exchangeRate = 1380;
@endphp

@section('title', 'Manage Deposits - SocialViralHub')

@section('content')
<div class="page-header">
    <h1>Manage Deposits</h1>
</div>

<div class="card">
    <h2>All Deposits</h2>
    @if($deposits->count() > 0)
        @foreach($deposits as $deposit)
            @php
                $methodDisplay = $deposit->payment_method === 'bank_transfer' ? 'Bank Transfer (Naira)' : 'Cryptocurrency';
                $nairaAmount = $deposit->payment_method === 'bank_transfer' ? $deposit->amount * $exchangeRate : null;
            @endphp
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: rgba(255,255,255,0.05); border-radius: 10px; margin-bottom: 1rem;">
                <div>
                    <div style="color: white; font-weight: 600;">{{ $deposit->user->name }}</div>
                    <div style="color: #00d2ff; font-size: 1.2rem; font-weight: 700;">${{ number_format($deposit->amount, 2) }}</div>
                    @if($nairaAmount)
                        <div style="color: #00ff88; font-size: 0.9rem;">₦{{ number_format($nairaAmount) }} Naira</div>
                    @endif
                    <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">{{ $methodDisplay }} - {{ $deposit->created_at->format('M d, Y') }}</div>
                    @if($deposit->transaction_proof)
                        <a href="{{ asset('storage/' . $deposit->transaction_proof) }}" target="_blank" style="color: #00d2ff; font-size: 0.85rem;">View Receipt</a>
                    @endif
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <span class="status-badge status-{{ $deposit->status }}">{{ ucfirst($deposit->status) }}</span>
                    @if($deposit->status === 'pending')
                        <form method="POST" action="{{ route('admin.deposits.approve', $deposit->id) }}" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-sm" style="background: rgba(0,255,107,0.2); color: #00ff6b;">Approve</button>
                        </form>
                        <form method="POST" action="{{ route('admin.deposits.reject', $deposit->id) }}" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-sm" style="background: rgba(255,107,107,0.2); color: #ff6b6b;">Reject</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    @else
        <div style="color: rgba(255,255,255,0.5); text-align: center; padding: 2rem;">No deposits yet</div>
    @endif
</div>
@endsection