@extends('layouts.app')
@section('title', $content->display_title)
@section('content')
<x-page-head :title="$content->display_title" :subtitle="__('Student progress and invitations')"><x-slot name="crumbs"><div class="crumbs"><a href="{{ route('teacher.index') }}">{{ __('Teacher area') }}</a></div></x-slot></x-page-head>
<div class="container-x section" style="padding-top:2rem">
    <div class="grid-2" style="grid-template-columns:2fr 1fr;align-items:start">
        <div class="card table-wrap"><table class="tbl">
            <thead><tr><th>{{ __('Student') }}</th><th>{{ __('Progress') }}</th><th>{{ __('Quiz average') }}</th><th>{{ __('Enrolled') }}</th></tr></thead>
            <tbody>@forelse ($students as $s)
                <tr><td><div class="bold">{{ $s->user->name }}</div><div class="muted sm" dir="ltr" style="text-align:start">{{ $s->user->email }}</div></td>
                    <td style="min-width:170px"><div class="progress"><span style="width:{{ $s->percent }}%"></span></div><span class="muted sm">{{ $s->done }}/{{ $totalLessons }} · {{ $s->percent }}%</span></td>
                    <td>{{ $s->average !== null ? $s->average . '/20' : '—' }}</td>
                    <td class="muted sm">{{ $s->enrolled_at?->translatedFormat('j M Y') }}</td></tr>
            @empty<tr><td colspan="4" class="muted center" style="padding:2rem">{{ __('No students yet.') }}</td></tr>@endforelse</tbody></table></div>
        <div class="stack">
            <form method="POST" action="{{ route('teacher.invite', $content) }}" class="card card-pad">@csrf
                <b>{{ __('Invite students') }}</b>
                <textarea class="textarea mt-2" name="emails" rows="4" placeholder="a@example.com, b@example.com" dir="ltr" required></textarea>
                @error('emails')<div class="err">{{ $message }}</div>@enderror
                <button class="btn btn-primary btn-block mt-3">{{ __('Send invitations') }}</button>
            </form>
            @if ($invitations->isNotEmpty())<div class="card card-pad"><b>{{ __('Pending invitations') }}</b><ul class="mt-2 sm stack">@foreach ($invitations as $i)<li dir="ltr" style="text-align:start">{{ $i->email }}</li>@endforeach</ul></div>@endif
        </div>
    </div>
</div>
@endsection
