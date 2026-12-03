@extends('layouts.app')
@section('title', __('Verify a certificate'))
@section('content')
<x-page-head :title="__('Verify a certificate')" :subtitle="__('Enter the certificate code, or scan the QR code printed on it.')" />
<div class="container-x container-narrow section" style="padding-top:2rem">
    <form class="card card-pad" method="POST" action="{{ route('certificates.lookup.submit') }}">@csrf
        <x-field name="code" :label="__('Certificate code')" placeholder="MNQ-XXXX-XXXX" required dir="ltr" />
        <button class="btn btn-primary btn-lg" type="submit">{{ __('Verify') }}</button>
    </form>
</div>
@endsection
