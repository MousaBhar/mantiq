@extends('layouts.app')
@section('title', __('My orders'))
@section('content')
<x-page-head :title="__('My orders')" />
<div class="container-x section" style="padding-top:2rem">
    @if ($orders->isEmpty())
        <x-empty icon="🧾" :title="__('No orders yet')" />
    @else
        <div class="card table-wrap"><table class="tbl">
            <thead><tr><th>{{ __('Reference') }}</th><th>{{ __('Course') }}</th><th>{{ __('Amount') }}</th><th>{{ __('Status') }}</th><th>{{ __('Date') }}</th><th></th></tr></thead>
            <tbody>@foreach ($orders as $o)
                <tr><td><span class="code-box">{{ $o->reference }}</span></td><td>{{ $o->content?->display_title }}</td><td>{{ money($o->amount) }}</td>
                <td>@include('checkout._status', ['status' => $o->status])</td><td class="muted sm">{{ $o->created_at->translatedFormat('j M Y') }}</td>
                <td><a class="btn btn-ghost btn-sm" href="{{ route('orders.show', $o) }}">{{ __('View') }}</a></td></tr>
            @endforeach</tbody></table></div>
        <div class="pagination">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
