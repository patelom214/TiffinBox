@extends('layouts.app')
@section('title','Payments')
@section('page-title','Payments & Verification')
@section('content')
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:start">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-receipt text-primary"></i> Pending UPI Payments / Wallet Top-ups</div>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>User</th><th>Type</th><th>Txn ID</th><th>Amount</th><th>Submitted</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse($pending as $p)
                    <tr>
                        <td style="font-size:13px;font-weight:700">
                            {{ $p->user->name }}<br>
                            <span style="color:var(--muted);font-size:11px">{{ $p->user->email }}</span>
                        </td>
                        <td style="font-size:13px">
                            @if($p->subscription && $p->subscription->plan)
                                {{ $p->subscription->plan->name }}
                            @else
                                Wallet Top-up
                            @endif
                            <br>
                            <span class="badge badge-pending" style="margin-top:6px">Awaiting verify</span>
                        </td>
                        <td style="font-family:monospace;font-size:12px;color:var(--accent)">{{ $p->transaction_id ?? '—' }}</td>
                        <td style="font-weight:800;color:var(--primary)">₹{{ number_format($p->amount,2) }}</td>
                        <td style="font-size:12px;color:var(--muted)">{{ $p->created_at->format('d M Y, h:i A') }}</td>
                        <td style="white-space:nowrap;display:flex;gap:6px">
                            <form id="approve-{{ $p->id }}" action="{{ route('admin.payments.approve', $p) }}" method="POST" class="action-form">
                                @csrf @method('PATCH')
                            </form>
                            <form id="reject-{{ $p->id }}" action="{{ route('admin.payments.reject', $p) }}" method="POST" class="action-form">
                                @csrf @method('PATCH')
                                <input type="hidden" name="reason" value="Marked as invalid by admin">
                            </form>
                            <button type="button"
                                class="btn btn-success btn-sm action-btn"
                                data-form-id="approve-{{ $p->id }}"
                                data-title="Approve payment?"
                                data-body="Mark as completed and activate subscription / credit wallet.">
                                <i class="fas fa-check"></i> Approve
                            </button>
                            <button type="button"
                                class="btn btn-danger btn-sm action-btn"
                                data-form-id="reject-{{ $p->id }}"
                                data-title="Reject payment?"
                                data-body="Flag as invalid. Subscription (if any) will be cancelled.">
                                <i class="fas fa-times"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;padding:32px">
                        <section class="empty-state" style="padding:0"><i class="fas fa-circle-check"></i><p>No pending payments</p></section>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $pending->links() }}</div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-clock-rotate-left text-primary"></i> Recent Payments</div>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>User</th><th>Amount</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($recent as $p)
                    <tr>
                        <td style="font-size:13px;font-weight:700">{{ $p->user->name }}</td>
                        <td style="font-weight:800;color:var(--primary)">₹{{ number_format($p->amount,2) }}</td>
                        <td><span class="badge badge-{{ $p->status }}">{{ $p->status }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align:center;color:var(--muted);padding:20px">No payments yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .modal-backdrop {
        position:fixed; inset:0; background:rgba(0,0,0,.45); display:none; align-items:center; justify-content:center; z-index:1200;
    }
    .modal-card {
        background:var(--bg2); border-radius:14px; padding:20px; width:360px; box-shadow:0 20px 50px rgba(0,0,0,.25); border:1px solid rgba(255,255,255,.05);
    }
    .modal-card h4 { margin:0 0 6px; font-size:18px; }
    .modal-card p { margin:0; color:var(--muted); font-size:14px; line-height:1.5; }
    .modal-actions { display:flex; justify-content:flex-end; gap:10px; margin-top:18px; }
    .btn-ghost { background:var(--bg3); color:var(--text); border:1px solid var(--border); }
</style>
@endpush

@push('scripts')
<script>
    (() => {
        const modal = document.createElement('div');
        modal.id = 'confirmModal';
        modal.className = 'modal-backdrop';
        modal.innerHTML = `
            <div class="modal-card">
                <h4 id="modalTitle">Confirm</h4>
                <p id="modalBody">Are you sure?</p>
                <div class="modal-actions">
                    <button type="button" class="btn btn-ghost btn-sm" id="modalCancel">Cancel</button>
                    <button type="button" class="btn btn-primary btn-sm" id="modalConfirm">Yes, proceed</button>
                </div>
            </div>`;
        document.body.appendChild(modal);

        let targetForm = null;
        document.querySelectorAll('.action-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                targetForm = document.getElementById(btn.dataset.formId);
                document.getElementById('modalTitle').textContent = btn.dataset.title || 'Confirm';
                document.getElementById('modalBody').textContent  = btn.dataset.body || 'Are you sure?';
                modal.style.display = 'flex';
            });
        });

        const closeModal = () => { modal.style.display = 'none'; targetForm = null; };
        document.getElementById('modalCancel').addEventListener('click', closeModal);
        document.getElementById('modalConfirm').addEventListener('click', () => {
            if (targetForm) targetForm.submit();
            closeModal();
        });
        modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    })();
</script>
@endpush
