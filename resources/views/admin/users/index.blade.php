@extends('layouts.admin')
@section('title', __('Users'))
@section('actions')<span class="badge">{{ $totalUsers }}</span>@endsection
@section('content')
<div class="card table-wrap"><table class="tbl"><thead><tr><th>{{ __('Name') }}</th><th>{{ __('Email') }}</th><th>{{ __('Role') }}</th><th>{{ __('Joined') }}</th><th></th></tr></thead><tbody>
@foreach ($users as $u)
<tr><td class="bold">{{ $u->name }}</td><td dir="ltr" style="text-align:start" class="muted">{{ $u->email }}</td>
<td><span class="badge {{ $u->isAdmin() ? 'badge-bad' : ($u->isTeacher() ? 'badge-ok' : '') }}">{{ __(ucfirst($u->role?->slug ?? 'user')) }}</span></td>
<td class="muted sm">{{ $u->created_at->translatedFormat('j M Y') }}</td>
<td>@unless ($u->isAdmin())<form method="POST" action="{{ route('admin.users.role', $u) }}" class="flex gap-2">@csrf @method('PATCH')<input type="hidden" name="role" value="{{ $u->isTeacher() ? 'user' : 'teacher' }}"><button class="btn btn-ghost btn-sm">{{ $u->isTeacher() ? __('Make regular user') : __('Make teacher') }}</button></form>@endunless</td></tr>
@endforeach</tbody></table></div>
<div class="pagination">{{ $users->links() }}</div>
@endsection
