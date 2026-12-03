@extends('layouts.admin')
@section('title', __('Edit lesson'))
@section('content')<form method="POST" action="{{ route('admin.contents.lessons.update', [$content, $lesson]) }}" style="max-width:980px">@csrf @method('PUT') @include('admin.lessons._form')</form>@endsection
