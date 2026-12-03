@extends('layouts.admin')
@section('title', __('Content'))
@section('actions')<a class="btn btn-primary" href="{{ route('admin.contents.create') }}">＋ {{ __('New content') }}</a>@endsection
@section('content')
<form class="card card-pad flex gap-3 wrap mb-4" method="GET">
    <input class="input" style="max-width:240px" name="search" value="{{ request('search') }}" placeholder="{{ __('Search…') }}">
    <select class="select" style="max-width:180px" name="track"><option value="">{{ __('All tracks') }}</option>@foreach ($tracks as $t)<option value="{{ $t }}" @selected(request('track') === $t)>{{ __(ucfirst(str_replace('_', ' ', $t))) }}</option>@endforeach</select>
    <select class="select" style="max-width:180px" name="status"><option value="">{{ __('All statuses') }}</option>@foreach ($statuses as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ __(ucfirst($s)) }}</option>@endforeach</select>
    <button class="btn btn-ghost">{{ __('Filter') }}</button>
</form>
<div class="card table-wrap"><table class="tbl"><thead><tr><th>{{ __('Title') }}</th><th>{{ __('Type') }}</th><th>{{ __('Price') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead><tbody>
@forelse ($contents as $c)
<tr><td><div class="bold">{{ $c->title_ar ?: $c->title }}</div><div class="muted sm">{{ $c->title }} · {{ $c->category?->display_name }}</div></td>
<td><span class="badge">{{ __(ucfirst($c->type)) }}</span> @if($c->track)<span class="badge badge-gray">{{ __(ucfirst($c->track)) }}</span>@endif</td>
<td>{{ money($c->price) }}</td>
<td><span class="badge {{ $c->status === 'published' ? 'badge-ok' : ($c->status === 'draft' ? 'badge-warn' : 'badge-gray') }}">{{ __(ucfirst($c->status)) }}</span></td>
<td><div class="flex gap-2 wrap">
    <a class="btn btn-ghost btn-sm" href="{{ route('admin.contents.show', $c) }}">{{ __('Open') }}</a>
    <a class="btn btn-ghost btn-sm" href="{{ route('admin.contents.edit', $c) }}">{{ __('Edit') }}</a>
    @if ($c->type === 'course')<a class="btn btn-ghost btn-sm" href="{{ route('admin.contents.lessons.index', $c) }}">{{ __('Lessons') }}</a>@endif
    <form method="POST" action="{{ route('admin.contents.destroy', $c) }}" data-confirm="{{ __('Are you sure?') }}">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">{{ __('Delete') }}</button></form></div></td></tr>
@empty<tr><td colspan="5" class="center muted" style="padding:2rem">{{ __('No content yet.') }}</td></tr>@endforelse</tbody></table></div>
<div class="pagination">{{ $contents->links() }}</div>
@endsection
