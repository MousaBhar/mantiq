@extends('layouts.admin')
@section('title', __('Edit content'))
@section('content')<form method="POST" action="{{ route('admin.contents.update', $content) }}" style="max-width:980px">@csrf @method('PUT') @include('admin.contents._form')</form>@endsection
