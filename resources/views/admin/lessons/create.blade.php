@extends('layouts.admin')
@section('title', __('Add lesson') . ' · ' . $content->title)
@section('content')<form method="POST" action="{{ route('admin.contents.lessons.store', $content) }}" style="max-width:980px">@csrf @include('admin.lessons._form')</form>@endsection
