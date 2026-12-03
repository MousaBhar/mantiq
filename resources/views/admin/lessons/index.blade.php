@extends('layouts.admin')
@section('title', __('Lessons') . ' · ' . $content->title)
@section('actions')<a class="btn btn-primary" href="{{ route('admin.contents.lessons.create', $content) }}">＋ {{ __('Add lesson') }}</a><a class="btn btn-ghost" href="{{ route('admin.contents.show', $content) }}">← {{ __('Back') }}</a>@endsection
@section('content')
<div class="card table-wrap"><table class="tbl"><thead><tr><th>#</th><th>{{ __('Title') }}</th><th>{{ __('Video') }}</th><th></th></tr></thead><tbody>
@forelse ($lessons as $l)
<tr><td>{{ $l->sort_order }}</td><td><div class="bold">{{ $l->title_ar ?: $l->title }}</div><div class="muted sm">{{ $l->title }}</div></td><td>{{ $l->video_url ? '🎬' : '—' }} @if($l->is_preview)<span class="badge badge-ok">{{ __('Free preview') }}</span>@endif</td>
<td><div class="flex gap-2"><a class="btn btn-ghost btn-sm" href="{{ route('admin.contents.lessons.show', [$content, $l]) }}">{{ __('Open') }}</a><a class="btn btn-ghost btn-sm" href="{{ route('admin.contents.lessons.edit', [$content, $l]) }}">{{ __('Edit') }}</a>
<form method="POST" action="{{ route('admin.contents.lessons.destroy', [$content, $l]) }}" data-confirm="{{ __('Are you sure?') }}">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">{{ __('Delete') }}</button></form></div></td></tr>
@empty<tr><td colspan="4" class="center muted" style="padding:2rem">{{ __('No lessons yet.') }}</td></tr>@endforelse</tbody></table></div>
<div class="pagination">{{ $lessons->links() }}</div>
@endsection
