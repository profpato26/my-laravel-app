@extends('layouts.main')

@section('title', 'Deposit - SocialViralHub')

@push('styles')
<style>
.gtab{display:flex;gap:8px;margin-bottom:15px}
.gbtn{padding:14px;background:#222;border:2px solid #444;border-radius:8px;color:#888;font-weight:600;cursor:pointer;flex:1;text-align:center}
.gbtn.on{background:#00d2ff;border-color:#00d2ff;color:#000}
.gpan{display:none}
.gpan.on{display:block}
.gcn{padding:8px 14px;background:#222;border:1px solid #444;border-radius:20px;color:#888;font-size:13px;cursor:pointer;margin:0 8px 10px 0;display:inline-block}
.gcn.on{background:#00d2ff;color:#000}
.gqr{background:transparent;padding:15px;text-align:center;margin:15px 0;border-radius:10px}
.gqr img{margin:0 auto;display:block;max-width:150px;width:100%}
.gwl{background:#111;padding:12px;border-radius:6px;word-break:break-all;color:#00d2ff;font-size:11px;margin:12px 0}
.gtm{background:rgba(255,165,0,0.2);border:1px solid #fa0;border-radius:6px;padding:10px;text-align:center;color:#fa0;font-weight:700;margin-bottom:12px}
.gbk{background:rgba(0,210,255,0.1);border:1px solid #00d2ff;border-radius:10px;padding:18px;margin-bottom:12px}
.gbr{display:flex;justify-content:space-between;align-items:center;padding:10px;background:#222;border-radius:5px;margin-bottom:6px}
.gbl{color:#888}
.gbv{color:#fff;font-weight:600}
.gcp{background:rgba(0,210,255,0.2);border:1px solid #00d2ff;color:#00d2ff;padding:4px 10px;border-radius:4px;font-size:11px;cursor:pointer}
.gst{background:rgba(255,165,0,0.15);border:1px solid #fa0;border-radius:8px;padding:12px;color:#fa0}
</style>
@endpush

@section('content')
<?php $xr = 1380; $ci = ['bitcoin'=>'₿','ethereum'=>'Ξ','usdt'=>'₮','bnb'=>'⬡','litecoin'=>'Ł','solana'=>'◎','tron'=>'♦']; ?>
<div class="page-header"><h1>Make a Deposit</h1></div>

<div class="card">
<form method="POST" action="{{ route('deposit.store') }}" enctype="multipart/form-data">
@csrf
<div class="form-group"><label>Amount (USD)</label><input type="number" name="amount" id="amt" min="10" step="0.01" placeholder="Minimum $10" required onchange="upd()"></div>
<p style="color:#0f8" id="nairashow"></p>

<div class="gtab">
<div class="gbtn on" id="bbtn" onclick="chg('bank')">🏦 Bank Transfer</div>
<div class="gbtn" id="cbtn" onclick="chg('crypto')">₿ Cryptocurrency</div>
</div>

<input type="hidden" name="payment_method" id="pmeth" value="bank_transfer">

<div id="bankpan" class="gpan on">
<?php foreach($bankSettings as $bn): ?>
<div class="gbk"><h4 style="color:#00d2ff;margin:0 0 12px 0"><?php echo e($bn->bank_name); ?></h4>
<div class="gbr"><span class="gbl">Account</span><span class="gbv"><?php echo e($bn->account_number); ?></span><span class="gcp" onclick="cp('<?php echo e($bn->account_number); ?>')">Copy</span></div>
<div class="gbr"><span class="gbl">Name</span><span class="gbv"><?php echo e($bn->account_name); ?></span></div>
<?php if($bn->bank_instructions): ?><div class="gbr"><span class="gbl">Note</span><span class="gbv"><?php echo e($bn->bank_instructions); ?></span></div><?php endif; ?>
</div>
<?php endforeach; ?>
<div class="gst"><strong>Steps:</strong><ol style="margin:10px 0 0 1.2rem"><li>Transfer ₦<span id="bankn">0</span></li><li>Keep receipt</li><li>Upload receipt</li><li>Submit</li><li>Admin approves → credited</li></ol></div>
</div>

<div id="cryptopan" class="gpan">
<div>
<?php foreach($cryptoSettings as $ix=>$cs): ?><span class="gcn <?php echo $ix==0?'on':''?>" id="cbtn<?php echo $cs->id;?>" onclick="sel(<?php echo $cs->id;?>)"><?php echo ($ci[$cs->crypto_type]??'◈').' '.strtoupper($cs->crypto_type); ?></span><?php endforeach; ?>
</div>
<?php foreach($cryptoSettings as $ix=>$cs): ?>
<div id="cpan<?php echo $cs->id;?>" class="coinpan" style="<?php echo $ix>0?'display:none':''?>">
<div class="gtm">Pay within <span id="tm<?php echo $cs->id;?>">15:00</span></div>
<div class="gqr"><div id="q<?php echo $cs->id;?>"></div></div>
<p style="color:#000;font-weight:700"><?php echo strtoupper($cs->crypto_type);?> (<?php echo $cs->network;?>)</p>
<div class="gwl"><?php echo e($cs->wallet_address); ?></div>
<span class="gcp" onclick="cp('<?php echo e($cs->wallet_address); ?>')">Copy Address</span>
<div class="gst" style="margin-top:15px"><strong>How to Pay:</strong><ol style="margin:10px 0 0 1.2rem"><li>Copy address or scan QR</li><li>Send $<span id="u<?php echo $cs->id;?>">0</span> <?php echo strtoupper($cs->crypto_type);?></li><li>Wait confirmation</li><li>Screenshot</li><li>Upload & submit</li></ol></div>
</div>
<?php endforeach; ?>
</div>

<div class="form-group" style="margin-top:18px"><label>Upload Payment Proof</label><input type="file" name="transaction_proof" accept="image/*,.pdf" required></div>
<button type="submit" class="btn btn-primary" style="width:100%;padding:15px">Submit Deposit</button>
</form>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
var r = 1380;
var ids = [<?php echo implode(',',$cryptoSettings->pluck('id')->toArray()); ?>];
function upd() {
    var a = parseFloat(document.getElementById('amt').value)||0;
    document.getElementById('nairashow').innerHTML = a>0?'≈ ₦'+(a*r).toLocaleString():'';
    document.getElementById('bankn').innerHTML = (a*r).toLocaleString();
    ids.forEach(function(i){var e=document.getElementById('u'+i); if(e)e.innerHTML=a.toFixed(2);});
}
function chg(t) {
    document.getElementById('pmeth').value = t=='bank'?'bank_transfer':'crypto';
    document.getElementById('bbtn').className = t=='bank'?'gbtn on':'gbtn';
    document.getElementById('cbtn').className = t=='crypto'?'gbtn on':'gbtn';
    document.getElementById('bankpan').className = t=='bank'?'gpan on':'gpan';
    document.getElementById('cryptopan').className = t=='crypto'?'gpan on':'gpan';
    if(t=='crypto') setTimeout(function(){ids.forEach(function(i){qr(i);});},100);
}
function sel(id) {
    ids.forEach(function(i){document.getElementById('cbtn'+i).className='gcn';document.getElementById('cpan'+i).style.display='none';});
    document.getElementById('cbtn'+id).className = 'gcn on';
    document.getElementById('cpan'+id).style.display = 'block';
    setTimeout(function(){qr(id);},50);
}
function qr(id) {
    var el = document.getElementById('q'+id);
    if(!el || el.hasChildNodes()) return;
    var ad = document.getElementById('cpan'+id).querySelector('.gwl').innerText.trim();
    if(ad) new QRCode(el,{text:ad,width:140,height:140,colorDark:"#00d2ff",colorLight:"transparent"});
}
function cp(txt) { navigator.clipboard.writeText(txt).then(function(){alert('Copied!');}); }
ids.forEach(function(id){
    var s = 15*60;
    setInterval(function(){
        s--;
        var t = document.getElementById('tm'+id);
        if(t) t.innerText = Math.floor(s/60)+':'+(s%60<10?'0':'')+(s%60);
        if(s<=0){clearInterval();if(t){t.innerText='EXPIRED';t.style.color='#f66';}}
    },1000);
});
</script>
@endpush