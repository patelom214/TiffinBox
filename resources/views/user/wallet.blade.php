@extends('layouts.app')
@section('title','Wallet')
@section('page-title','Wallet Top-up')
@section('content')

<div style="display:grid;grid-template-columns:340px 1fr;gap:24px;align-items:start">

    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-wallet text-primary"></i> Add Money</div>
            <div class="badge badge-active" style="font-weight:700">Balance: ₹{{ number_format($user->wallet_balance,2) }}</div>
        </div>
        <form action="{{ route('wallet.add') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Amount (₹)</label>
                <input type="number" name="amount" class="form-control" placeholder="Enter amount (min ₹10)" min="10" max="10000" required>
            </div>
            <div class="form-group">
                <label class="form-label">Payment Method</label>
                <select name="payment_method" class="form-control">
                    <option value="upi">UPI (manual verification)</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">UPI Reference / UTR</label>
                <input type="text" name="transaction_id" class="form-control" placeholder="Enter UPI transaction/UTR (required for UPI)">
                <small style="color:var(--muted)">For UPI, pay using the QR/VPA below then paste the reference number. Admin will verify before crediting.</small>
            </div>
             <div style="margin-top:18px;padding:14px;border:1px dashed rgba(16,185,129,.35);border-radius:12px;background:rgba(16,185,129,.08)">
            <div style="display:flex;gap:14px;align-items:center">
                <div style="width:88px;height:88px;border-radius:12px;background:var(--bg3);display:flex;align-items:center;justify-content:center;">
                    @php $qrPath = public_path('upi-qr.jpeg'); @endphp
                    @if(file_exists($qrPath))
                        <img src="{{ asset('upi-qr.jpeg') }}" alt="UPI QR" style="width:88px;height:88px;object-fit:cover;border-radius:10px;">
                    @else
                        <i class="fas fa-qrcode" style="font-size:36px;color:var(--primary)"></i>
                    @endif
                </div>
                <div style="flex:1">
                    <div style="font-weight:800;font-size:15px;margin-bottom:4px">Pay via UPI</div>
                    @php $vpa = config('app.upi_vpa', env('UPI_VPA', 'pom323701@okicici')); @endphp
                    <div style="font-family:monospace;font-size:14px;color:var(--accent)">{{ $vpa }}</div>
                    <button type="button" onclick="navigator.clipboard.writeText('{{ $vpa }}')" class="btn btn-secondary btn-sm" style="margin-top:6px"><i class="fas fa-copy"></i> Copy UPI</button>
                </div>
            </div>
            <ul style="margin:12px 0 0 18px;font-size:12px;color:var(--muted);line-height:1.6">
                <li>Scan the QR or pay to the VPA.</li>
                <li>Enter the UPI ref/UTR above and submit.</li>
                <li>We credit after admin verifies the UTR.</li>
            </ul>
        </div>
            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-plus-circle"></i> Add to Wallet</button>
        </form>

       
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-clock-rotate-left text-primary"></i> Wallet Transactions</div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Date</th><th>Amount</th><th>Method</th><th>Status</th><th>Txn/UTR</th></tr>
                </thead>
                <tbody>
                    @forelse($recent as $p)
                    <tr>
                        <td style="font-size:12px;color:var(--muted)">{{ $p->created_at->format('d M Y, h:i A') }}</td>
                        <td style="font-weight:700">₹{{ number_format($p->amount,2) }}</td>
                        <td style="font-size:12px">{{ ucfirst($p->payment_method) }}</td>
                        <td><span class="badge badge-{{ $p->status }}">{{ $p->status }}</span></td>
                        <td style="font-family:monospace;font-size:12px;color:var(--accent)">{{ $p->transaction_id ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center;padding:24px">
                        <section class="empty-state" style="padding:0"><i class="fas fa-receipt"></i><p>No wallet transactions yet</p></section>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pending->count())
        <div style="margin-top:16px">
            <div class="badge badge-pending">Pending manual verification</div>
            <ul style="margin-top:8px;color:var(--muted);font-size:13px;line-height:1.6">
                @foreach($pending as $p)
                    <li>₹{{ number_format($p->amount,2) }} via UPI (UTR: {{ $p->transaction_id ?? '—' }}) on {{ $p->created_at->format('d M Y, h:i A') }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>
</div>
@endsection
