@extends('layouts.admin')
@section('title', __('Edit category'))
@section('content')<form method="POST" action="{{ route('admin.categories.update', $category) }}" class="card card-pad" style="max-width:760px">@csrf @method('PUT') @include('admin.categories._form')<button class="btn btn-primary">{{ __('Save') }}</button> <a class="btn btn-ghost" href="{{ route('admin.categories.index') }}">{{ __('Cancel') }}</a></form>@endsection
