@extends('layouts.admin')
@section('title', __('Categories'))
@section('actions')<a class="btn btn-primary" href="{{ route('admin.categories.create') }}">＋ {{ __('New category') }}</a>@endsection
@section('content')
<div class="flex gap-2 mb-4">@foreach ([null => __('All'), 'tech' => __('Tech'), 'business' => __('Business')] as $k => $l)<a class="chip" style="{{ request('track') == $k ? 'background:var(--brand-600);color:#fff' : '' }}" href="{{ route('admin.categories.index', $k ? ['track' => $k] : []) }}">{{ $l }}</a>@endforeach</div>
<div class="card table-wrap"><table class="tbl"><thead><tr><th>{{ __('Name') }}</th><th>{{ __('Track') }}</th><th>{{ __('Order') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead><tbody>
@forelse ($categories as $c)
<tr><td><div class="bold">{{ $c->name_ar }}</div><div class="muted sm">{{ $c->name }}</div></td><td><span class="badge">{{ __(ucfirst($c->track)) }}</span></td><td>{{ $c->sort_order }}</td>
<td><span class="badge {{ $c->is_active ? 'badge-ok' : 'badge-gray' }}">{{ $c->is_active ? __('Active') : __('Inactive') }}</span></td>
<td><div class="flex gap-2"><a class="btn btn-ghost btn-sm" href="{{ route('admin.categories.edit', $c) }}">{{ __('Edit') }}</a>
<form method="POST" action="{{ route('admin.categories.destroy', $c) }}" data-confirm="{{ __('Are you sure?') }}">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">{{ __('Delete') }}</button></form></div></td></tr>
@empty<tr><td colspan="5" class="center muted" style="padding:2rem">{{ __('No categories yet.') }}</td></tr>@endforelse</tbody></table></div>
<div class="pagination">{{ $categories->links() }}</div>
@endsection
