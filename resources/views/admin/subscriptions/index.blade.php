@extends('layouts.app')
@section('title','All Subscriptions')
@section('page-title','All Subscriptions')
@section('content')
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>#</th><th>User</th><th>Plan</th><th>Preference</th><th>Delivery</th><th>Start</th><th>End</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($subscriptions as $sub)
                <tr>
                    <td style="color:var(--muted);font-size:12px">{{ $sub->id }}</td>
                    <td>
                        <div style="font-weight:600;font-size:13px">{{ $sub->user->name }}</div>
                        <div style="font-size:11px;color:var(--muted)">{{ $sub->user->email }}</div>
                    </td>
                    <td>
                        <div style="font-weight:600;font-size:13px">{{ $sub->plan->name }}</div>
                        <span class="badge badge-{{ $sub->plan->type }}">{{ $sub->plan->type }}</span>
                    </td>
                    <td><span class="badge badge-veg">🥦 Veg</span></td>
                    <td style="font-size:12px">{{ ucfirst($sub->delivery_time) }}</td>
                    <td style="font-size:12px;color:var(--muted)">{{ $sub->start_date->format('d M Y') }}</td>
                    <td style="font-size:12px;color:var(--muted)">{{ $sub->end_date->format('d M Y') }}</td>
                    <td><span class="badge badge-{{ $sub->status }}">{{ $sub->status }}</span></td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;color:var(--muted);padding:40px">No subscriptions yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $subscriptions->links() }}</div>
</div>
@endsection
