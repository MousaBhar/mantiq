@extends('layouts.admin')
@section('title', __('New category'))
@section('content')<form method="POST" action="{{ route('admin.categories.store') }}" class="card card-pad" style="max-width:760px">@csrf @include('admin.categories._form')<button class="btn btn-primary">{{ __('Save') }}</button> <a class="btn btn-ghost" href="{{ route('admin.categories.index') }}">{{ __('Cancel') }}</a></form>@endsection
