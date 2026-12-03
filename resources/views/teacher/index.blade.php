@extends('layouts.app')
@section('title', __('Teacher area'))
@section('content')
<x-page-head :title="__('Teacher area')" :subtitle="__('Your courses, students and invitations.')" />
<div class="container-x section" style="padding-top:2rem">
    @if ($courses->isEmpty())
        <x-empty icon="🧑‍🏫" :title="__('You have no courses yet')" :text="__('Ask an administrator to assign courses to you.')" />
    @else
        <div class="grid-cards">@foreach ($courses as $c)
            <a href="{{ route('teacher.show', $c) }}" class="card card-pad card-hover">
                <span class="badge {{ $c->status === 'published' ? 'badge-ok' : 'badge-gray' }}">{{ __(ucfirst($c->status)) }}</span>
                <div class="bold mt-2" style="font-size:1.15rem">{{ $c->display_title }}</div>
                <div class="muted sm mt-2">👥 {{ $c->course_enrollments_count }} {{ __('students') }} · 📖 {{ $c->lessons_count }} {{ __('lessons') }}</div>
            </a>@endforeach</div>
    @endif
</div>
@endsection
