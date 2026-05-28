@extends('layouts.main')

@section('title', 'Dashboard - SocialViralHub')

@section('content')
<div class="page-header">
    <h1>Welcome, {{ $user->name }}!</h1>
</div>

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

<div class="stats-grid">
    <div class="stat-card">
        <h3>Your Balance</h3>
        <div class="value">$<span>{{ number_format($user->balance, 2) }}</span></div>
    </div>
    <div class="stat-card">
        <h3>Total Orders</h3>
        <div class="value">{{ $user->orders->count() }}</div>
    </div>
    <div class="stat-card">
        <h3>Total Deposits</h3>
        <div class="value">{{ $user->deposits->count() }}</div>
    </div>
    <div class="stat-card">
        <h3>Referral Earnings</h3>
        <div class="value">$<span>{{ number_format($user->referral_earnings, 2) }}</span></div>
    </div>
</div>

<div class="grid-2" style="grid-template-columns: 1fr 1fr;">
    <div class="card">
        <h2>Quick Services</h2>
        <a href="{{ route('services') }}" class="service-btn">
            <span class="icon">👍</span>
            <span class="name">Likes</span>
            <span class="desc">Boost your post likes</span>
        </a>
        <a href="{{ route('services') }}" class="service-btn">
            <span class="icon">💬</span>
            <span class="name">Comments</span>
            <span class="desc">Increase engagement</span>
        </a>
        <a href="{{ route('services') }}" class="service-btn">
            <span class="icon">👥</span>
            <span class="name">Followers</span>
            <span class="desc">Grow your audience</span>
        </a>
        <a href="{{ route('services') }}" class="service-btn">
            <span class="icon">✅</span>
            <span class="name">Bluetick</span>
            <span class="desc">Get verified</span>
        </a>
    </div>

    <div class="card">
        <h2>App Preview</h2>
        <div style="display: flex; justify-content: center;">
            <div class="phone-demo" style="width: 220px; height: 440px;">
                <div class="phone-frame" style="box-shadow: 0 0 0 2px #2a2a4a, 0 15px 40px rgba(0,0,0,0.4);">
                    <div class="phone-screen">
                        <div class="demo-content" style="padding: 50px 12px 15px;">
                            <div class="demo-slide active" data-slide="0">
                                <div style="text-align: center; margin-bottom: 15px;">
                                    <span style="font-size: 2rem;">👋</span>
                                    <h4 style="color: white; font-size: 0.8rem;">Welcome!</h4>
                                    <p style="font-size: 0.55rem; color: rgba(255,255,255,0.6);">{{ $user->name }}</p>
                                </div>
                                <div class="demo-balance" style="padding: 10px;">
                                    <p style="font-size: 0.5rem;">Balance</p>
                                    <span style="font-size: 1rem;">${{ number_format($user->balance, 2) }}</span>
                                </div>
                                <div class="demo-service" style="margin-bottom: 5px;">
                                    <div style="width: 25px; height: 25px; background: linear-gradient(135deg, #00d2ff, #8a2be2); border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 0.7rem;">📦</div>
                                    <div style="flex: 1;">
                                        <h5 style="color: white; font-size: 0.6rem;">{{ $user->orders->count() }} Orders</h5>
                                    </div>
                                </div>
                                <div class="demo-service" style="margin-bottom: 5px;">
                                    <div style="width: 25px; height: 25px; background: linear-gradient(135deg, #00ff88, #00d2ff); border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 0.7rem;">🎁</div>
                                    <div style="flex: 1;">
                                        <h5 style="color: white; font-size: 0.6rem;">{{ $user->referral_count }} Referrals</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 6px 10px; background: rgba(0,0,0,0.8); display: flex; justify-content: space-around; border-radius: 0 0 30px 30px;">
                            <span style="font-size: 0.55rem;">🏠</span>
                            <span style="font-size: 0.55rem;">🚀</span>
                            <span style="font-size: 0.55rem;">📧</span>
                            <span style="font-size: 0.55rem;">💰</span>
                            <span style="font-size: 0.55rem;">👤</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p style="text-align: center; color: rgba(255,255,255,0.5); font-size: 0.8rem; margin-top: 10px;">Your dashboard at a glance</p>
    </div>
</div>

<div class="card">
        <h2>Recent Orders</h2>
        @if($recentOrders->count() > 0)
            @foreach($recentOrders as $order)
                <div class="order-item">
                    <div class="info">
                        <div class="service">{{ $order->service->service_name }}</div>
                        <div class="details">{{ $order->quantity }} @ {{ $order->platform }} - ${{ number_format($order->total_price, 2) }}</div>
                    </div>
                    <span class="status {{ $order->status }}">{{ $order->status }}</span>
                </div>
            @endforeach
        @else
            <div class="empty">No orders yet</div>
        @endif
    </div>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <h2>Recent Deposits</h2>
    @if($recentDeposits->count() > 0)
        @foreach($recentDeposits as $deposit)
            <div class="deposit-item">
                <div class="info">
                    <div class="amount">${{ number_format($deposit->amount, 2) }}</div>
                    <div class="method">{{ $deposit->payment_method }} - {{ $deposit->created_at->format('M d, Y') }}</div>
                </div>
                <span class="status {{ $deposit->status }}">{{ $deposit->status }}</span>
            </div>
        @endforeach
    @else
        <div class="empty">No deposits yet</div>
    @endif
</div>
@endsection

@section('extra_styles')
<style>
.service-btn {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    margin-bottom: 0.75rem;
    text-decoration: none;
    transition: all 0.3s;
}
.service-btn:hover {
    background: rgba(0, 210, 255, 0.1);
    border-color: #00d2ff;
    transform: translateX(5px);
}
.service-btn .icon {
    font-size: 1.5rem;
}
.service-btn .name {
    color: white;
    font-weight: 600;
}
.service-btn .desc {
    color: rgba(255, 255, 255, 0.6);
    font-size: 0.85rem;
}
.order-item, .deposit-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 10px;
    margin-bottom: 0.75rem;
}
.order-item .info, .deposit-item .info {
    color: white;
}
.order-item .info .service, .deposit-item .info .amount {
    font-weight: 600;
}
.order-item .info .details, .deposit-item .info .method {
    font-size: 0.85rem;
    color: rgba(255, 255, 255, 0.6);
}
.status {
    padding: 0.4rem 1rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}
.status.pending { background: rgba(255, 193, 7, 0.2); color: #ffc107; }
.status.completed { background: rgba(0, 255, 107, 0.2); color: #00ff6b; }
.status.failed { background: rgba(255, 107, 107, 0.2); color: #ff6b6b; }
.status.approved { background: rgba(0, 255, 107, 0.2); color: #00ff6b; }
.status.rejected { background: rgba(255, 107, 107, 0.2); color: #ff6b6b; }
.empty {
    color: rgba(255, 255, 255, 0.5);
    text-align: center;
    padding: 2rem;
}
.grid-2 {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 1.5rem;
}
.phone-demo {
    position: relative;
    width: 100%;
    max-width: 220px;
    margin: 0 auto;
}
.phone-frame {
    width: 100%;
    aspect-ratio: 9/16;
    background: #1a1a2e;
    border-radius: 35px;
    padding: 10px;
    box-shadow: 0 0 0 2px #2a2a4a, 0 15px 40px rgba(0,0,0,0.4);
    position: relative;
    overflow: hidden;
}
.phone-screen {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #0a0e27 0%, #1a237e 50%, #0d1b2a 100%);
    border-radius: 28px;
    overflow: hidden;
    position: relative;
}
.demo-content {
    height: 100%;
    overflow: hidden;
    position: relative;
    padding-top: 40px;
}
.demo-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    padding: 40px 10px 20px;
    display: flex;
    flex-direction: column;
    opacity: 0;
    transition: opacity 0.5s ease;
}
.demo-slide.active {
    opacity: 1;
}
.demo-balance {
    background: linear-gradient(135deg, rgba(0,210,255,0.2), rgba(138,43,226,0.2));
    border-radius: 8px;
    padding: 10px;
    text-align: center;
    margin-bottom: 8px;
}
.demo-balance p {
    color: rgba(255,255,255,0.6);
    font-size: 0.5rem;
    margin: 0;
}
.demo-balance span {
    color: #00d2ff;
    font-size: 1rem;
    font-weight: bold;
}
.demo-service {
    display: flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.05);
    padding: 6px;
    border-radius: 6px;
    margin-bottom: 5px;
}
.demo-service h5 {
    color: white;
    font-size: 0.6rem;
    margin: 0;
}
</style>
@endsection
