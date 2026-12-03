@extends('layouts.app')
@section('title', __('Profile'))
@section('content')
<x-page-head :title="__('Profile')" />
<div class="container-x container-narrow section" style="padding-top:2rem">
    <div class="card card-pad mb-6 flex gap-4 items-center wrap">
        @if ($user->avatarUrl())<img class="avatar avatar-lg" src="{{ $user->avatarUrl() }}" alt="">@else<span class="avatar avatar-lg">{{ $user->initials() }}</span>@endif
        <form method="POST" action="{{ route('profile.avatar') }}" enctype="multipart/form-data" class="flex gap-2 wrap items-center">@csrf
            <input class="input" style="max-width:260px" type="file" name="avatar" accept="image/*" required><button class="btn btn-ghost">{{ __('Change photo') }}</button>
        </form>
        @error('avatar')<div class="err">{{ $message }}</div>@enderror
    </div>
    <form method="POST" action="{{ route('profile.update') }}" class="card card-pad">@csrf @method('PUT')
        <x-field name="name" :label="__('Full name')" :value="$user->name" required />
        <div class="field"><label class="label">{{ __('Email') }}</label><input class="input" value="{{ $user->email }}" disabled></div>
        <x-field name="phone" :label="__('Phone number')" :value="$user->phone" dir="ltr" />
        <button class="btn btn-primary">{{ __('Save changes') }}</button>
    </form>
</div>
@endsection
