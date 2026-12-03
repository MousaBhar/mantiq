<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')
            ->latest()
            ->paginate(10);

        $totalUsers = User::count();

        return view('admin.users.index', compact(
            'users',
            'totalUsers'
        ));
    }

    /**
     * Promote a user to teacher (or back to a regular user).
     * Admin accounts are never changed from here.
     */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['role' => ['required', 'in:user,teacher']]);

        abort_if($user->isAdmin(), 403, 'Admin accounts cannot be changed here.');

        $user->role()->associate(Role::where('slug', $data['role'])->firstOrFail());
        $user->save();

        return back()->with('success', 'Role updated.');
    }
}
