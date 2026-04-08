@extends('layouts.app')
@section('title','Dashboard')
@section('page-title','My Dashboard')
@section('content')

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card orange">
        <div class="stat-icon orange"><i class="fas fa-file-contract"></i></div>
        <div class="stat-value">{{ $totalSubscriptions }}</div>
        <div class="stat-label">Total Subscriptions</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon green"><i class="fas fa-rupee-sign"></i></div>
        <div class="stat-value">₹{{ number_format($totalSpent,0) }}</div>
        <div class="stat-label">Total Spent</div>
    </div>
    <div class="stat-card blue">
        <div class="stat-icon blue"><i class="fas fa-wallet"></i></div>
        <div class="stat-value">₹{{ number_format($user->wallet_balance,2) }}</div>
        <div class="stat-label">Wallet Balance</div>
    </div>
    <div class="stat-card purple">
        <div class="stat-icon purple"><i class="fas fa-forward"></i></div>
        <div class="stat-value">{{ $skippedMeals }}</div>
        <div class="stat-label">Meals Skipped</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">

    <!-- Active Subscription -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-fire text-primary"></i> Active Plan</div>
            <a href="{{ route('plans.index') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Browse Plans</a>
        </div>
        @if($activeSubscription)
        <div style="background:linear-gradient(135deg,rgba(249,115,22,.15),rgba(251,146,60,.08));border:1px solid rgba(249,115,22,.25);border-radius:12px;padding:20px">
            <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:14px">
                <div>
                    <div style="font-size:18px;font-weight:800">{{ $activeSubscription->plan->name }}</div>
                    <div style="font-size:12px;color:var(--muted);margin-top:3px">{{ ucfirst($activeSubscription->plan->type) }} Plan</div>
                </div>
                <span class="badge badge-active">● Active</span>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:13px">
                <div><span style="color:var(--muted)">Started:</span><br><strong>{{ $activeSubscription->start_date->format('d M Y') }}</strong></div>
                <div><span style="color:var(--muted)">Expires:</span><br><strong>{{ $activeSubscription->end_date->format('d M Y') }}</strong></div>
                <div><span style="color:var(--muted)">Days Left:</span><br><strong style="color:var(--primary)">{{ $activeSubscription->days_remaining }} days</strong></div>
                <div><span style="color:var(--muted)">Delivery:</span><br><strong>{{ ucfirst($activeSubscription->delivery_time) }}</strong></div>
            </div>
            <div style="display:flex;gap:8px;margin-top:16px">
                <form action="{{ route('subscriptions.pause', $activeSubscription) }}" method="POST">
                    @csrf @method('PATCH')
                    <button class="btn btn-secondary btn-sm"><i class="fas fa-pause"></i> Pause</button>
                </form>
                <form action="{{ route('subscriptions.cancel', $activeSubscription) }}" method="POST" onsubmit="return confirm('Cancel subscription?')">
                    @csrf @method('PATCH')
                    <button class="btn btn-danger btn-sm"><i class="fas fa-times"></i> Cancel</button>
                </form>
            </div>
        </div>
        @elseif(isset($pendingSubscription) && $pendingSubscription)
        <div style="background:linear-gradient(135deg,rgba(245,158,11,.12),rgba(251,191,36,.05));border:1px dashed rgba(245,158,11,.4);border-radius:12px;padding:20px">
            <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:10px">
                <div>
                    <div style="font-size:18px;font-weight:800">{{ $pendingSubscription->plan->name }}</div>
                    <div style="font-size:12px;color:var(--muted);margin-top:3px">{{ ucfirst($pendingSubscription->plan->type) }} Plan</div>
                </div>
                <span class="badge badge-pending">Payment Pending</span>
            </div>
            <p style="color:var(--muted);font-size:13px;line-height:1.6;margin-bottom:10px">
                We received your UPI payment submission (Txn: {{ $pendingSubscription->payments()->latest()->first()?->transaction_id ?? '—' }}).
                An admin will verify it shortly. You can browse plans but cannot start meals until approval.
            </p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:13px">
                <div><span style="color:var(--muted)">Submitted on:</span><br><strong>{{ $pendingSubscription->created_at->format('d M Y') }}</strong></div>
                <div><span style="color:var(--muted)">Amount:</span><br><strong style="color:var(--primary)">₹{{ number_format($pendingSubscription->plan->price,2) }}</strong></div>
            </div>
        </div>
        @else
        <section class="empty-state">
            <i class="fas fa-box-open"></i>
            <p>No active subscription</p>
            <a href="{{ route('plans.index') }}" class="btn btn-primary mt-4">View Plans</a>
        </section>
        @endif
    </div>

    <!-- Today's Meals -->
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-utensils text-primary"></i> Today's Meals</div>
            <span style="font-size:12px;color:var(--muted)">{{ now()->format('l, d M') }}</span>
        </div>
        @if($todayMeals->count())
            @foreach($todayMeals as $sel)
            <div style="background:var(--bg3);border-radius:10px;padding:14px;margin-bottom:10px;display:flex;align-items:center;gap:14px;{{ $sel->status==='skipped'?'opacity:.45':'' }}">
                @if($sel->meal->image)
                    <img src="{{ asset('storage/' . $sel->meal->image) }}" alt="Meal" style="width:48px;height:48px;border-radius:8px;object-fit:cover;">
                @else
                    <div style="width:42px;height:42px;border-radius:8px;background:rgba(249,115,22,.15);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:20px;">🍽️</div>
                @endif
                <div style="flex:1">
                    <div style="font-weight:700;font-size:14px">{{ $sel->meal->name }}</div>
                    <div style="font-size:11px;color:var(--muted)">{{ ucfirst($sel->meal_time) }} · {{ ucfirst($sel->meal->type) }}</div>
                </div>
                <span class="badge {{ $sel->status==='skipped'?'badge-cancelled':'badge-active' }}">{{ $sel->status }}</span>
            </div>
            @endforeach
        @else
        <section class="empty-state">
            <i class="fas fa-bowl-food"></i>
            <p>No meals scheduled today</p>
            <a href="{{ route('user.meal-selections') }}" class="btn btn-secondary btn-sm mt-4">Select Meals</a>
        </section>
        @endif
    </div>

</div>

<!-- Wallet Top-up + Recent Payments -->
<div style="display:grid;grid-template-columns:340px 1fr;gap:24px;margin-top:24px">
    <div class="card">
        <div class="card-header"><div class="card-title"><i class="fas fa-wallet text-primary"></i> Add Money</div></div>
        <form action="{{ route('wallet.add') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Amount (₹)</label>
                <input type="number" name="amount" class="form-control" placeholder="Enter amount (min ₹10)" min="10" max="10000" required>
            </div>
            <div class="form-group">
                <label class="form-label">Payment Method</label>
                <select name="payment_method" class="form-control">
                    <option value="upi">UPI</option>
                    <option value="card">Credit / Debit Card</option>
                    <option value="netbanking">Net Banking</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">UPI Reference / UTR</label>
                <input type="text" name="transaction_id" class="form-control" placeholder="Enter UPI transaction/UTR (required for UPI)">
                <small style="color:var(--muted)">For UPI, paste the reference number. Admin will verify before crediting.</small>
            </div>
            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-plus-circle"></i> Add to Wallet</button>
        </form>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-receipt text-primary"></i> Recent Payments</div>
            <a href="{{ route('user.payments') }}" class="btn btn-secondary btn-sm">View All</a>
        </div>
        @if($recentPayments->count())
        <div class="table-wrap">
            <table>
                <thead><tr><th>Date</th><th>Amount</th><th>Method</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach($recentPayments as $p)
                    <tr>
                        <td style="font-size:12px;color:var(--muted)">{{ $p->created_at->format('d M Y') }}</td>
                        <td style="font-weight:700">₹{{ number_format($p->amount,2) }}</td>
                        <td style="font-size:12px">{{ ucfirst($p->payment_method) }}</td>
                        <td><span class="badge badge-{{ $p->status }}">{{ $p->status }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <section class="empty-state"><i class="fas fa-receipt"></i><p>No payments yet</p></section>
        @endif
    </div>
</div>
@endsection
