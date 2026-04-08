@extends('layouts.app')
@section('title','Users')
@section('page-title','Manage Users')
@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-users text-primary"></i> All Users ({{ $users->total() }})</div>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Subscriptions</th><th>Wallet</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td style="color:var(--muted);font-size:12px">{{ $user->id }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--primary),#fb923c);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px">{{ strtoupper(substr($user->name,0,1)) }}</div>
                            <span style="font-weight:600;font-size:14px">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td style="font-size:13px;color:var(--muted)">{{ $user->email }}</td>
                    <td style="font-size:13px">{{ $user->phone ?? '—' }}</td>
                    <td><span class="badge badge-active">{{ $user->subscriptions_count }}</span></td>
                    <td style="font-weight:600;color:var(--success)">₹{{ number_format($user->wallet_balance,2) }}</td>
                    <td><span class="badge {{ $user->is_active?'badge-active':'badge-cancelled' }}">{{ $user->is_active?'Active':'Blocked' }}</span></td>
                    <td>
                        <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm {{ $user->is_active?'btn-danger':'btn-success' }}">
                                <i class="fas fa-{{ $user->is_active?'ban':'check' }}"></i> {{ $user->is_active?'Block':'Unblock' }}
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;color:var(--muted);padding:40px">No users found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $users->links() }}</div>
</div>
@endsection
