@extends('layouts.main')

@section('title', 'Virtual Number Order - SocialViralHub')

@push('styles')
<style>
.vn-detail{max-width:600px}
.vn-number-box{background:rgba(0,0,0,0.4);border:1px solid rgba(0,210,255,0.3);border-radius:10px;padding:30px;margin:20px 0;text-align:center}
.vn-number{font-size:2rem;font-weight:700;color:#00d2ff;letter-spacing:2px}
.vn-otp{background:rgba(0,255,136,0.1);border:1px solid rgba(0,255,136,0.3);border-radius:10px;padding:20px;text-align:center;margin:20px 0}
.vn-otp-code{font-size:2.5rem;font-weight:700;color:#00ff88;letter-spacing:8px}
.vn-timer{background:rgba(255,165,0,0.15);border:1px solid rgba(255,165,0,0.4);border-radius:8px;padding:15px;text-align:center;color:#ffa500;font-weight:600;font-size:1.1rem;margin-bottom:20px}
.vn-actions{display:flex;gap:10px;margin-top:20px}
.vn-btn{flex:1;padding:15px;border:none;border-radius:8px;color:#fff;font-weight:600;cursor:pointer;text-align:center;text-decoration:none}
.vn-btn-primary{background:linear-gradient(135deg,#00d2ff,#8a2be2)}
.vn-btn-danger{background:rgba(255,107,107,0.2);border:1px solid #ff6b6b;color:#ff6b6b}
.vn-btn:hover{opacity:0.9}
.vn-btn-danger:hover{background:rgba(255,107,107,0.3)}
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Virtual Number Order</h1>
    <a href="{{ route('virtual-numbers') }}" class="btn btn-secondary">Back to Orders</a>
</div>

<div class="card vn-detail">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
        <div>
            <div style="color:rgba(255,255,255,0.6);font-size:0.9rem">Platform</div>
            <div style="color:#00d2ff;font-size:1.2rem;font-weight:600">{{ $order->platform_name }}</div>
        </div>
        <div style="text-align:right">
            <div style="color:rgba(255,255,255,0.6);font-size:0.9rem">Status</div>
            <div style="color:@if($order->status=='active')#00ff88 @elseif($order->status=='completed')#00d2ff @else#ff6b6b @endif;font-weight:600">{{ ucfirst($order->status) }}</div>
        </div>
    </div>

    <div style="color:rgba(255,255,255,0.6);font-size:0.9rem">Country</div>
    <div style="color:#fff;font-size:1rem;margin-bottom:15px">{{ $order->country_name }}</div>

    @if($order->status == 'active')
    <div class="vn-number-box">
        <div style="color:rgba(255,255,255,0.6);font-size:0.9rem;margin-bottom:10px">Your Virtual Number</div>
        <div class="vn-number">{{ $order->phone_number }}</div>
    </div>

    <div class="vn-timer" id="timer">
        Waiting for OTP... Time remaining: <span id="timeLeft">20:00</span>
    </div>

    <div class="vn-otp" id="otpBox" style="display:none">
        <div style="color:rgba(255,255,255,0.6);font-size:0.9rem;margin-bottom:10px">Verification Code</div>
        <div class="vn-otp-code" id="otpCode">------</div>
    </div>

    <button onclick="checkOtp()" class="vn-btn vn-btn-primary" style="width:100%">Check for OTP</button>

    <div class="vn-actions">
        <form method="POST" action="{{ route('virtual.cancel', $order->id) }}">
            @csrf
            <button type="submit" class="vn-btn vn-btn-danger" onclick="return confirm('Cancel this order?')">Cancel Order</button>
        </form>
        <form method="POST" action="{{ route('virtual.complete', $order->id) }}">
            @csrf
            <button type="submit" class="vn-btn vn-btn-primary">Mark Complete</button>
        </form>
    </div>
    @else
    <div class="vn-number-box" style="opacity:0.6">
        <div style="color:rgba(255,255,255,0.6);font-size:0.9rem;margin-bottom:10px">Phone Number</div>
        <div class="vn-number">{{ $order->phone_number }}</div>
    </div>
    @endif

    <div style="margin-top:20px;padding-top:20px;border-top:1px solid rgba(255,255,255,0.1)">
        <div style="display:flex;justify-content:space-between">
            <span style="color:rgba(255,255,255,0.6)">Cost Price</span>
            <span style="color:#fff">${{ number_format($order->cost_price, 2) }}</span>
        </div>
        <div style="display:flex;justify-content:space-between;margin-top:5px">
            <span style="color:rgba(255,255,255,0.6)">Service Fee</span>
            <span style="color:#fff">${{ number_format($order->profit, 2) }}</span>
        </div>
        <div style="display:flex;justify-content:space-between;margin-top:10px;padding-top:10px;border-top:1px solid rgba(255,255,255,0.1)">
            <span style="color:#fff;font-weight:600">Total Paid</span>
            <span style="color:#00d2ff;font-weight:700;font-size:1.2rem">${{ number_format($order->sell_price, 2) }}</span>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
var orderId = {{ $order->id }};
var timeLeft = {{ now()->diffInSeconds($order->expires_at) }};

function updateTimer(){
    if(timeLeft <= 0){
        document.getElementById('timer').innerHTML = 'Order Expired';
        return;
    }
    var mins = Math.floor(timeLeft / 60);
    var secs = timeLeft % 60;
    document.getElementById('timeLeft').textContent = mins + ':' + (secs < 10 ? '0' : '') + secs;
    timeLeft--;
    setTimeout(updateTimer, 1000);
}
updateTimer();

function checkOtp(){
    fetch('/virtual-numbers/' + orderId + '/check-otp', {
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json'}
    })
    .then(r=>r.json())
    .then(d=>{
        if(d.success && d.otp){
            document.getElementById('otpBox').style.display = 'block';
            document.getElementById('otpCode').textContent = d.otp;
            document.getElementById('timer').innerHTML = '<span style="color:#00ff88">OTP Received!</span>';
        }else{
            alert(d.message || 'No OTP received yet. Keep waiting...');
        }
    });
}
</script>
@endpush