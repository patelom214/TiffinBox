@extends('layouts.app')
@section('title','My Subscriptions')
@section('page-title','My Subscriptions')
@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-file-contract text-primary"></i> My Subscriptions</div>
        <a href="{{ route('plans.index') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> New Plan</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Plan</th><th>Period</th><th>Delivery</th><th>Preference</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($subscriptions as $sub)
                <tr>
                    <td>
                        <div style="font-weight:700">{{ $sub->plan->name }}</div>
                        <span class="badge badge-{{ $sub->plan->type }}">{{ $sub->plan->type }}</span>
                    </td>
                    <td style="font-size:12px;color:var(--muted)">{{ $sub->start_date->format('d M') }} → {{ $sub->end_date->format('d M Y') }}<br><span style="color:var(--primary);font-weight:600">{{ $sub->days_remaining }} days left</span></td>
                    <td style="font-size:13px">{{ ucfirst($sub->delivery_time) }}</td>
                    <td><span class="badge badge-veg">🥦 Veg</span></td>
                    <td><span class="badge badge-{{ $sub->status }}">{{ $sub->status }}</span></td>
                    <td>
                        @if($sub->status === 'active')
                        <form action="{{ route('subscriptions.pause', $sub) }}" method="POST" style="display:inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-secondary btn-sm"><i class="fas fa-pause"></i></button>
                        </form>
                        <form action="{{ route('subscriptions.cancel', $sub) }}" method="POST" style="display:inline" onsubmit="return confirm('Cancel?')">
                            @csrf @method('PATCH')
                            <button class="btn btn-danger btn-sm"><i class="fas fa-times"></i></button>
                        </form>
                        @elseif($sub->status === 'pending')
                        <span style="font-size:12px;color:var(--muted)">Awaiting payment verification</span>
                        @elseif($sub->status === 'paused')
                        <form action="{{ route('subscriptions.resume', $sub) }}" method="POST" style="display:inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-success btn-sm"><i class="fas fa-play"></i> Resume</button>
                        </form>
                        @else
                        <span style="font-size:12px;color:var(--muted)">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:48px">
                    <section class="empty-state" style="padding:0">
                        <i class="fas fa-box-open"></i><p>No subscriptions yet</p>
                        <a href="{{ route('plans.index') }}" class="btn btn-primary mt-4">Browse Plans</a>
                    </section>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $subscriptions->links() }}</div>
</div>
@endsection
