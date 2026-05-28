@extends('layouts.main')

@section('title', 'Services - SocialViralHub')

@push('styles')
<style>
.order-card { max-width: 600px; margin: 0 auto; }
.service-select { width: 100%; padding: 14px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; color: #fff; font-size: 1rem; margin-bottom: 15px; }
.service-select option { background: #1a1a2e; padding: 10px; }
.total-box { background: linear-gradient(135deg, rgba(0,210,255,0.2), rgba(138,43,226,0.2)); border: 2px solid rgba(0,210,255,0.3); border-radius: 12px; padding: 20px; margin: 20px 0; text-align: center; }
.total-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 1.1rem; }
.total-label { color: rgba(255,255,255,0.7); }
.total-value { color: #fff; font-weight: 600; }
.total-final { border-top: 2px solid rgba(0,210,255,0.3); padding-top: 15px; margin-top: 15px; }
.total-final .total-label { font-weight: 700; color: #fff; font-size: 1.2rem; }
.total-final .total-value { color: #00d2ff; font-size: 1.5rem; font-weight: 700; }
.order-btn { width: 100%; padding: 16px; background: linear-gradient(135deg, #00d2ff, #8a2be2); border: none; border-radius: 8px; color: #fff; font-weight: 700; font-size: 1.1rem; cursor: pointer; }
.order-btn:hover { opacity: 0.9; transform: translateY(-2px); }
.order-btn:disabled { opacity: 0.5; cursor: not-allowed; }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>📦 Order Services</h1>
</div>

<div style="background: linear-gradient(135deg, rgba(0,210,255,0.1), rgba(138,43,226,0.1)); border: 1px solid rgba(0,210,255,0.3); border-radius: 15px; padding: 1.5rem; margin-bottom: 2rem; text-align: center;">
    <p style="color: white; font-size: 1.2rem;">Your Balance: <span style="color: #00d2ff; font-weight: 700; font-size: 1.5rem;">${{ number_format(Auth::user()->balance, 2) }}</span></p>
    <a href="{{ route('deposit') }}" class="btn btn-primary" style="display: inline-block; margin-top: 10px; padding: 12px 30px;">Add Funds</a>
</div>

<div class="card order-card">
    <h2 style="margin-bottom: 20px;">📦 Place Your Order</h2>
    
    <form action="{{ route('order.store') }}" method="POST" id="orderForm">
        @csrf
        
        <div class="form-group">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Select Service</label>
            <select name="service_id" id="serviceSelect" class="service-select" required onchange="updateTotal()">
                <option value="">Choose a service...</option>
                @foreach($services as $service)
                <option value="{{ $service->id }}" data-price="{{ $service->price_per_unit }}" data-name="{{ $service->service_name }}" data-type="{{ $service->service_type }}">
                    {{ $service->service_name }} - ${{ number_format($service->price_per_unit, 2) }}/{{ $service->service_type }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Quantity</label>
            <input type="number" name="quantity" id="quantity" class="service-select" placeholder="Enter quantity" min="1" required onchange="updateTotal()" oninput="updateTotal()">
            <small id="quantityHint" style="color: rgba(255,255,255,0.5); display: block; margin-top: 5px;"></small>
        </div>

        <div class="form-group">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Post/Profile URL</label>
            <input type="url" name="link" id="link" class="service-select" placeholder="https://instagram.com/yourprofile" required>
        </div>

        <div class="form-group">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Platform</label>
            <select name="platform" id="platform" class="service-select" required>
                <option value="">Select Platform</option>
                <option value="instagram">Instagram</option>
                <option value="facebook">Facebook</option>
                <option value="tiktok">TikTok</option>
                <option value="youtube">YouTube</option>
                <option value="twitter">Twitter/X</option>
                <option value="telegram">Telegram</option>
                <option value="snapchat">Snapchat</option>
            </select>
        </div>

        <div class="total-box" id="totalBox" style="display: none;">
            <div class="total-row">
                <span class="total-label">Service Price</span>
                <span class="total-value" id="pricePerUnit">$0.00</span>
            </div>
            <div class="total-row">
                <span class="total-label">Quantity</span>
                <span class="total-value" id="qtyDisplay">0</span>
            </div>
            <div class="total-final">
                <span class="total-label">Total Amount</span>
                <span class="total-value" id="totalAmount">$0.00</span>
            </div>
        </div>

        <button type="submit" class="order-btn" id="orderBtn" disabled>Select Service & Enter Details</button>
    </form>
</div>

<div class="card" style="margin-top: 30px;">
    <h3 style="margin-bottom: 15px;">📋 Available Services</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
        @foreach($services as $service)
        <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 10px; padding: 15px; text-align: center;">
            <h4 style="color: #00d2ff; margin-bottom: 5px; font-size: 0.95rem;">{{ $service->service_name }}</h4>
            <p style="color: #fff; font-weight: 700; font-size: 1.2rem;">${{ number_format($service->price_per_unit, 2) }}</p>
            <p style="color: rgba(255,255,255,0.5); font-size: 0.8rem;">per {{ $service->service_type }}</p>
        </div>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
function updateTotal() {
    var serviceSelect = document.getElementById('serviceSelect');
    var quantity = document.getElementById('quantity').value;
    var selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
    var priceBox = document.getElementById('totalBox');
    var orderBtn = document.getElementById('orderBtn');
    var hint = document.getElementById('quantityHint');
    
    if (serviceSelect.value && quantity > 0) {
        var price = parseFloat(selectedOption.dataset.price);
        var serviceName = selectedOption.dataset.name;
        var serviceType = selectedOption.dataset.type;
        
        document.getElementById('pricePerUnit').textContent = '$' + price.toFixed(2);
        document.getElementById('qtyDisplay').textContent = quantity;
        document.getElementById('totalAmount').textContent = '$' + (price * quantity).toFixed(2);
        
        priceBox.style.display = 'block';
        orderBtn.disabled = false;
        orderBtn.textContent = 'Order Now - $' + (price * quantity).toFixed(2);
        
        hint.textContent = 'Minimum: 1 ' + serviceType + ' | Price: $' + price.toFixed(2) + ' per ' + serviceType;
    } else {
        priceBox.style.display = 'none';
        orderBtn.disabled = true;
        orderBtn.textContent = 'Select Service & Enter Details';
        hint.textContent = '';
    }
}

document.getElementById('quantity').addEventListener('input', updateTotal);
document.getElementById('serviceSelect').addEventListener('change', updateTotal);
</script>
@endpush