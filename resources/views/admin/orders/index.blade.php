@extends('layouts.admin')
@section('title', __('Orders'))
@section('actions')<span class="badge badge-warn">⏳ {{ $pendingCount }}</span><span class="badge badge-ok">💰 {{ money($revenue) }}</span>@endsection
@section('content')
<div class="flex gap-2 mb-4">@foreach ([null => __('All'), 'pending' => __('Pending review'), 'paid' => __('Paid'), 'rejected' => __('Rejected')] as $k => $l)<a class="chip" style="{{ request('status') == $k ? 'background:var(--brand-600);color:#fff' : '' }}" href="{{ route('admin.orders.index', $k ? ['status' => $k] : []) }}">{{ $l }}</a>@endforeach</div>
<div class="card table-wrap"><table class="tbl"><thead><tr><th>{{ __('Reference') }}</th><th>{{ __('Student') }}</th><th>{{ __('Course') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Status') }}</th><th>{{ __('Date') }}</th><th></th></tr></thead><tbody>
@forelse ($orders as $o)
<tr><td><span class="code-box">{{ $o->reference }}</span></td><td><div class="bold">{{ $o->user?->name }}</div><div class="muted sm">{{ $o->user?->email }}</div></td><td>{{ $o->content?->display_title }}</td><td class="bold">{{ money($o->amount) }}</td><td>@include('checkout._status', ['status' => $o->status])</td><td class="muted sm">{{ $o->created_at->translatedFormat('j M, H:i') }}</td><td><a class="btn btn-ghost btn-sm" href="{{ route('admin.orders.show', $o) }}">{{ __('Review') }}</a></td></tr>
@empty<tr><td colspan="7" class="center muted" style="padding:2rem">{{ __('No orders found.') }}</td></tr>@endforelse</tbody></table></div>
<div class="pagination">{{ $orders->links() }}</div>
@endsection
