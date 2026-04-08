@extends('layouts.app')
@section('title','Payment History')
@section('page-title','Payment History')
@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-receipt text-primary"></i> All Payments</div>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Date</th><th>Transaction ID</th><th>Amount</th><th>Method</th><th>Notes</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($payments as $p)
                <tr>
                    <td style="font-size:12px;color:var(--muted)">{{ $p->created_at->format('d M Y, h:i A') }}</td>
                    <td style="font-size:12px;font-family:monospace;color:var(--accent)">{{ $p->transaction_id ?? '—' }}</td>
                    <td style="font-weight:700;font-size:15px;color:var(--primary)">₹{{ number_format($p->amount,2) }}</td>
                    <td><span class="badge" style="background:var(--bg3);color:var(--muted)">{{ ucfirst($p->payment_method) }}</span></td>
                    <td style="font-size:12px;color:var(--muted)">{{ $p->notes ?? '—' }}</td>
                    <td><span class="badge badge-{{ $p->status }}">{{ $p->status }}</span></td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:48px">
                    <section class="empty-state" style="padding:0"><i class="fas fa-receipt"></i><p>No payments yet</p></section>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $payments->links() }}</div>
</div>
@endsection
