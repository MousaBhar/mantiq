@extends('layouts.admin')
@section('title', $category->name_ar)
@section('actions')<a class="btn btn-primary" href="{{ route('admin.categories.edit', $category) }}">{{ __('Edit') }}</a>@endsection
@section('content')<div class="card card-pad stack" style="max-width:640px"><div><b>{{ $category->name }}</b> / {{ $category->name_ar }}</div><div><span class="badge">{{ __(ucfirst($category->track)) }}</span> <span class="badge {{ $category->is_active ? 'badge-ok' : 'badge-gray' }}">{{ $category->is_active ? __('Active') : __('Inactive') }}</span></div><p class="muted">{{ $category->description }}</p></div>@endsection
