@extends('layouts.auth')
@section('title', __('Reset password'))
@section('content')
    <h1 style="font-size:2rem;font-weight:800">{{ __('Reset password') }}</h1>
    <p class="muted mb-6">{{ __('Choose a new password for your account.') }}</p>
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-field name="email" type="email" :label="__('Email')" :value="$email" required autocomplete="email" />
        <x-field name="password" type="password" :label="__('New password')" required autocomplete="new-password" />
        <x-field name="password_confirmation" type="password" :label="__('Confirm password')" required autocomplete="new-password" />
        <button class="btn btn-primary btn-lg btn-block" type="submit">{{ __('Reset password') }}</button>
    </form>
@endsection
