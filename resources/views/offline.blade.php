@extends('layouts.app')
@section('title', __('Offline'))
@section('content')
<div class="container-x section"><x-empty icon="📡" :title="__('You are offline')" :text="__('Pages you opened before are still available. Reconnect to continue.')" /></div>
@endsection
