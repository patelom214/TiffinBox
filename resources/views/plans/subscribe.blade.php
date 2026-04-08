@extends('layouts.app')
@section('title','Subscribe to '.$plan->name)
@section('page-title','Subscribe to Plan')
@section('content')

<div style="max-width:700px;margin:0 auto">
    <!-- Plan Summary -->
    <div class="card" style="margin-bottom:24px;background:linear-gradient(135deg,rgba(249,115,22,.15),rgba(251,146,60,.05));border-color:rgba(249,115,22,.3)">
        <div style="display:flex;align-items:start;justify-content:space-between">
            <div>
                <span class="badge badge-{{ $plan->type }}">{{ $plan->type }}</span>
                <h2 style="font-size:24px;font-weight:800;margin:10px 0 4px">{{ $plan->name }}</h2>
                <p style="color:var(--muted);font-size:13px">{{ $plan->description }}</p>
            </div>
            <div style="text-align:right">
                <div style="font-size:32px;font-weight:800;color:var(--primary)">₹{{ number_format($plan->price,0) }}</div>
                <div style="font-size:12px;color:var(--muted)">for {{ $plan->duration_days }} days</div>
            </div>
        </div>
    </div>

    <!-- Subscription Form -->
    <div class="card">
        <div class="card-title" style="margin-bottom:24px"><i class="fas fa-clipboard-list text-primary"></i> Subscription Details</div>
        <form action="{{ route('plans.subscribe.post', $plan) }}" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Meal Preference</label>
                    <input type="hidden" name="meal_preference" value="veg">
                    <div style="padding:11px 14px;background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.3);border-radius:9px;display:flex;align-items:center;gap:10px;font-size:14px;font-weight:600;color:var(--success)">
                        <i class="fas fa-leaf"></i> 100% Vegetarian Only
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Delivery Time</label>
                    <select name="delivery_time" class="form-control" required>
                        <option value="morning">🌅 Morning (7–9 AM)</option>
                        <option value="afternoon">☀️ Afternoon (12–2 PM)</option>
                        <option value="evening">🌇 Evening (6–8 PM)</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Delivery Address</label>
                <textarea name="delivery_address" class="form-control" rows="3" placeholder="Enter your full delivery address..." required>{{ auth()->user()->address }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Payment Method</label>
                <select name="payment_method" id="payment_method" class="form-control" required>
                    <option value="wallet">💰 Wallet (Balance: ₹{{ number_format(auth()->user()->wallet_balance,2) }})</option>
                    <option value="upi">📱 UPI (Manual verification)</option>
                    <option value="cash">💵 Cash on Delivery</option>
                </select>
            </div>
            @php $upiQr = file_exists(public_path('upi-qr.jpeg')) ? asset('upi-qr.jpeg') : null; @endphp
            <div id="upi-box" style="display:none;background:var(--bg3);border:1px dashed var(--border);border-radius:12px;padding:16px;margin-bottom:18px">
                <div style="display:flex;gap:16px;align-items:center;flex-wrap:wrap">
                    @if($upiQr)
                        <img src="{{ $upiQr }}" alt="UPI QR" style="width:180px;height:180px;border-radius:12px;object-fit:cover;box-shadow:var(--shadow-md);background:#fff;">
                    @else
                        <div style="width:180px;height:180px;border-radius:12px;border:1px dashed var(--border);display:flex;align-items:center;justify-content:center;color:var(--muted);text-align:center;padding:12px;background:rgba(255,255,255,.02);">
                            Upload your QR as <strong style="display:block;margin-top:6px;color:var(--primary)">public/upi-qr.png</strong>
                        </div>
                    @endif
                    <div style="flex:1;min-width:220px">
                        <div style="font-weight:800;font-size:16px;margin-bottom:6px">Scan & Pay ₹{{ number_format($plan->price,0) }}</div>
                        <p style="color:var(--muted);font-size:13px;line-height:1.5;margin-bottom:10px">
                            Pay using any UPI app (GPay / PhonePe / Paytm), then paste the UPI transaction ID below.
                            Your subscription will be activated after admin approval.
                        </p>
                        <input type="text" name="transaction_id" id="transaction_id" class="form-control" placeholder="Enter UPI Transaction ID" autocomplete="off">
                        <small style="color:var(--muted);display:block;margin-top:8px">Example: UPI Ref no. / UTR / Txn ID visible in your payment receipt.</small>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="form-check">
                    <input type="checkbox" name="auto_renew" id="auto_renew">
                    <label for="auto_renew">Auto-renew this subscription when it expires</label>
                </div>
            </div>

            <!-- Order Summary -->
            <div style="background:var(--bg3);border-radius:12px;padding:18px;margin-bottom:20px">
                <div style="font-weight:700;margin-bottom:12px">Order Summary</div>
                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:8px">
                    <span style="color:var(--muted)">{{ $plan->name }}</span><span>₹{{ number_format($plan->price,2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:8px">
                    <span style="color:var(--muted)">Duration</span><span>{{ $plan->duration_days }} days</span>
                </div>
                <hr style="border-color:var(--border);margin:10px 0">
                <div style="display:flex;justify-content:space-between;font-size:16px;font-weight:800">
                    <span>Total</span><span style="color:var(--primary)">₹{{ number_format($plan->price,2) }}</span>
                </div>
            </div>

            <div style="display:flex;gap:12px">
                <a href="{{ route('plans.index') }}" class="btn btn-secondary" style="flex:1;justify-content:center"><i class="fas fa-arrow-left"></i> Back</a>
                <button type="submit" class="btn btn-primary" style="flex:2;justify-content:center"><i class="fas fa-bolt"></i> Confirm & Subscribe</button>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
    const pmSelect = document.getElementById('payment_method');
    const upiBox   = document.getElementById('upi-box');
    const txnInput = document.getElementById('transaction_id');

    function toggleUpiBox() {
        const isUpi = pmSelect.value === 'upi';
        upiBox.style.display = isUpi ? 'block' : 'none';
        txnInput.required = isUpi;
    }

    pmSelect.addEventListener('change', toggleUpiBox);
    toggleUpiBox();
</script>
@endpush
@endsection
