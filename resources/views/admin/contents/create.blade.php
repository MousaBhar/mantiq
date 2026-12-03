@extends('layouts.admin')
@section('title', __('New content'))
@section('content')<form method="POST" action="{{ route('admin.contents.store') }}" style="max-width:980px">@csrf @include('admin.contents._form')</form>@endsection
