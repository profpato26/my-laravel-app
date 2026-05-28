@extends('layouts.main')

@section('title', 'Virtual Numbers - SocialViralHub')

@push('styles')
<style>
.vn-container{max-width:800px}
.vn-select{width:100%;padding:14px;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);border-radius:8px;color:#fff;margin-bottom:15px;font-size:1rem}
.vn-select optgroup{background:#1a1a2e;color:#fff}
.vn-select option{background:#1a1a2e;color:#fff;padding:10px}
.vn-price{background:linear-gradient(135deg,rgba(0,210,255,0.2),rgba(138,43,226,0.2));border:1px solid rgba(0,210,255,0.3);border-radius:12px;padding:25px;margin:20px 0}
.vn-price-row{display:flex;justify-content:space-between;margin-bottom:12px;font-size:1.1rem}
.vn-price-label{color:rgba(255,255,255,0.7)}
.vn-price-value{color:#00d2ff;font-weight:700;font-size:1.2rem}
.vn-count{background:rgba(0,255,136,0.1);border:1px solid rgba(0,255,136,0.3);border-radius:8px;padding:10px 15px;margin-bottom:15px;display:inline-block}
.vn-count span{color:#00ff88;font-weight:700}
.vn-btn{padding:16px 24px;background:linear-gradient(135deg,#00d2ff,#8a2be2);border:none;border-radius:8px;color:#fff;font-weight:700;cursor:pointer;width:100%;font-size:1.1rem}
.vn-btn:hover{transform:translateY(-2px);box-shadow:0 5px 20px rgba(0,210,255,0.4)}
.vn-btn:disabled{opacity:0.5;cursor:not-allowed;transform:none}
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>📱 Virtual Numbers</h1>
    <p style="color:rgba(255,255,255,0.6);margin-top:10px">Get instant virtual numbers for WhatsApp, Telegram, Instagram, Google verification and more</p>
</div>

<div class="card vn-container">
    <form method="POST" action="{{ route('virtual.order.post') }}">
        @csrf
        
        <div class="form-group">
            <label style="font-weight:600;margin-bottom:10px;display:block">Step 1: Select Country</label>
            <select name="country" id="countrySelect" class="vn-select" required onchange="loadServices()">
                <option value="">Loading countries...</option>
            </select>
            <input type="hidden" name="country_name" id="countryName">
        </div>

        <div class="form-group">
            <label style="font-weight:600;margin-bottom:10px;display:block">Step 2: Select Platform/Service</label>
            <select name="app" id="appSelect" class="vn-select" required onchange="getPrice()" disabled>
                <option value="">Select country first</option>
            </select>
            <input type="hidden" name="app_name" id="appName">
        </div>

        <div class="vn-price" id="priceBox" style="display:none">
            <div class="vn-count">
                Available numbers: <span id="numberCount">0</span>
            </div>
            <div class="vn-price-row">
                <span class="vn-price-label">Wholesale Cost</span>
                <span class="vn-price-value" id="costPrice">$0.00</span>
            </div>
            <div class="vn-price-row">
                <span class="vn-price-label">Service Fee (3x markup)</span>
                <span class="vn-price-value" id="markupPrice">$0.00</span>
            </div>
            <div class="vn-price-row" style="border-top:2px solid rgba(0,210,255,0.3);padding-top:15px;margin-top:15px">
                <span class="vn-price-label" style="font-weight:700;color:#fff;font-size:1.2rem">Total Price</span>
                <span class="vn-price-value" id="totalPrice" style="font-size:1.4rem">$0.00</span>
            </div>
        </div>

        <button type="submit" class="vn-btn" id="orderBtn" disabled>
            Select Country & Service
        </button>
    </form>
    
    <div style="margin-top:20px;padding:15px;background:rgba(0,255,136,0.1);border:1px solid rgba(0,255,136,0.3);border-radius:10px">
        <p style="color:#00ff88;margin:0">✅ No SMS received? Full refund guaranteed</p>
        <p style="color:rgba(255,255,255,0.6);margin:5px 0 0 0;font-size:0.9rem">💡 OTP codes usually arrive in under 30 seconds</p>
    </div>
</div>

<div class="card" style="margin-top:25px">
    <h3>📋 Your Orders</h3>
    @if($orders->count() > 0)
    <div style="display:flex;flex-direction:column;gap:15px">
        @foreach($orders as $order)
        <div style="background:rgba(255,255,255,0.05);border-radius:12px;padding:20px;border:1px solid rgba(255,255,255,0.1)">
            <div style="display:flex;justify-content:space-between;align-items:flex-start">
                <div>
                    <div style="color:#00d2ff;font-weight:700;font-size:1.2rem">{{ $order->platform_name }}</div>
                    <div style="color:rgba(255,255,255,0.6);margin-top:5px">{{ $order->country_name }}</div>
                    @if($order->phone_number)
                    <div style="color:#fff;font-weight:700;margin-top:10px;font-size:1.3rem;letter-spacing:1px">{{ $order->phone_number }}</div>
                    @endif
                </div>
                <div style="text-align:right">
                    <div style="color:#fff;font-weight:700;font-size:1.2rem">${{ number_format($order->sell_price,2) }}</div>
                    <div style="color:@if($order->status=='active')#00ff88 @elseif($order->status=='completed')#00d2ff @else#ff6b6b @endif;margin-top:5px;font-weight:600">{{ ucfirst($order->status) }}</div>
                </div>
            </div>
            @if($order->status=='active')
            <div style="margin-top:15px;padding-top:15px;border-top:1px solid rgba(255,255,255,0.1)">
                <a href="{{ route('virtual.show',$order->id) }}" class="btn btn-primary" style="display:inline-block;padding:12px 25px">View Number & Check OTP</a>
                <form method="POST" action="{{ route('virtual.cancel', $order->id) }}" style="display:inline;margin-left:10px">
                    @csrf
                    <button type="submit" class="btn" style="background:rgba(255,107,107,0.2);border:1px solid #ff6b6b;color:#ff6b6b;padding:12px 25px">Cancel</button>
                </form>
            </div>
            @endif
        </div>
        @endforeach
    </div>
    {{ $orders->links() }}
    @else
    <p style="color:rgba(255,255,255,0.5);text-align:center;padding:40px">No orders yet. Get your first virtual number above!</p>
    @endif
</div>
@endsection

@push('scripts')
<script>
// Service mapping for display names
var serviceNames = {
    'wa': 'WhatsApp', 'tg': 'Telegram', 'ig': 'Instagram', 'fb': 'Facebook',
    'go': 'Google', 'tw': 'Twitter', 'tt': 'TikTok', 'sn': 'Snapchat',
    'ds': 'Discord', 'oi': 'OpenAI', 'am': 'Amazon', 'py': 'PayPal',
    'vk': 'VK', 'ok': 'OK', 'mb': 'Mail.ru', 'li': 'LinkedIn',
    'ap': 'Apple', 'ym': 'Yahoo', 'ms': 'Microsoft', 'tb': 'Tencent'
};

function loadCountries(){
    fetch('{{ route("virtual.api.countries") }}')
    .then(r=>r.json())
    .then(d=>{
        var select = document.getElementById('countrySelect');
        select.innerHTML = '<option value="">Choose Country</option>';
        if(d.success && d.countries && d.countries.length > 0){
            d.countries.forEach(c=>{
                var opt = document.createElement('option');
                opt.value = c.id;
                opt.textContent = c.full_name + (c.count > 0 ? ' (' + c.count + ')' : '');
                select.appendChild(opt);
            });
        }
    }).catch(e=>console.log('Error loading countries:',e));
}

function loadServices(){
    var countryCode = document.getElementById('countrySelect').value;
    var countryName = document.getElementById('countrySelect').options[document.getElementById('countrySelect').selectedIndex].text;
    document.getElementById('countryName').value = countryName;
    
    var appSelect = document.getElementById('appSelect');
    appSelect.innerHTML = '<option value="">Loading services...</option>';
    appSelect.disabled = true;
    document.getElementById('priceBox').style.display = 'none';
    document.getElementById('orderBtn').disabled = true;
    document.getElementById('orderBtn').textContent = 'Select Country & Service';
    
    if(!countryCode) return;
    
    fetch('{{ route("virtual.api.platforms") }}?country_id=' + countryCode)
    .then(r=>r.json())
    .then(d=>{
        appSelect.innerHTML = '<option value="">Choose Platform/Service</option>';
        if(d.success && d.services && d.services.length > 0){
            d.services.forEach(s=>{
                var opt = document.createElement('option');
                opt.value = s.id;
                var displayName = serviceNames[s.id] || s.name || s.id;
                opt.textContent = displayName + (s.count > 0 ? ' (' + s.count + ')' : '');
                opt.dataset.price = s.price;
                appSelect.appendChild(opt);
            });
            appSelect.disabled = false;
        }
    }).catch(e=>console.log('Error:',e));
}

function getPrice(){
    var countryCode = document.getElementById('countrySelect').value;
    var appCode = document.getElementById('appSelect').value;
    var appName = document.getElementById('appSelect').options[document.getElementById('appSelect').selectedIndex].text;
    document.getElementById('appName').value = serviceNames[appCode] || appName;
    
    if(!countryCode || !appCode) return;
    
    document.getElementById('priceBox').style.display = 'none';
    document.getElementById('orderBtn').disabled = true;
    document.getElementById('orderBtn').textContent = 'Loading price...';
    
    fetch('{{ route("virtual.api.price") }}?country=' + countryCode + '&app=' + appCode)
    .then(r=>r.json())
    .then(d=>{
        if(!d.error){
            document.getElementById('costPrice').textContent = '$' + parseFloat(d.cost).toFixed(2);
            document.getElementById('markupPrice').textContent = '$' + parseFloat(d.markup).toFixed(2);
            document.getElementById('totalPrice').textContent = '$' + parseFloat(d.sell_price).toFixed(2);
            document.getElementById('numberCount').textContent = d.count || 'Many';
            document.getElementById('priceBox').style.display = 'block';
            document.getElementById('orderBtn').disabled = false;
            document.getElementById('orderBtn').textContent = 'Order Now - $' + parseFloat(d.sell_price).toFixed(2);
        } else {
            document.getElementById('orderBtn').textContent = 'Price not available';
        }
    }).catch(e=>{
        document.getElementById('orderBtn').textContent = 'Error loading price';
    });
}

loadCountries();
</script>
@endpush