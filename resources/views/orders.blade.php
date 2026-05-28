@extends('layouts.main')

@section('title', 'Orders - SocialViralHub')

@section('content')
<div class="page-header">
    <h1>Your Orders</h1>
</div>

<div class="card">
    @if($orders->count() > 0)
        @foreach($orders as $order)
            <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background: rgba(255, 255, 255, 0.05); border-radius: 10px; margin-bottom: 1rem;">
                <div>
                    <div style="color: white; font-weight: 600;">{{ $order->service->service_name }}</div>
                    <div style="color: rgba(255, 255, 255, 0.6); font-size: 0.9rem;">{{ $order->platform }} | Qty: {{ $order->quantity }} | {{ $order->link }}</div>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="color: #00d2ff; font-weight: 700;">${{ number_format($order->total_price, 2) }}</div>
                    <span class="status-badge status-{{ $order->status }}">{{ $order->status }}</span>
                </div>
            </div>
        @endforeach
    @else
        <div style="color: rgba(255, 255, 255, 0.5); text-align: center; padding: 3rem;">No orders yet</div>
    @endif
</div>
@endsection
