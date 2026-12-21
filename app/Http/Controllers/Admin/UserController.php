<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(Request $request): Response
    {
        $users = User::query()->withCount('articles')->orderBy('id')->get()->map(fn (User $user): array => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'isAdmin' => $user->is_admin,
            'isVerified' => $user->email_verified_at !== null,
            'articles' => $user->articles_count ?? 0,
            'isYou' => $user->is($request->user()),
        ])->values()->all();

        return Inertia::render('admin/Users', ['users' => $users]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $request->validate(['is_admin' => ['required', 'boolean']]);

        // So the last admin cannot lock everyone out
        abort_if($user->is($request->user()), 422, 'You cannot change your own rights.');

        $admin = $request->boolean('is_admin');
        $user->forceFill([
            'is_admin' => $admin,
            'email_verified_at' => $admin ? $user->email_verified_at ?? now() : $user->email_verified_at,
        ])->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => $admin ? __('Admin rights given.') : __('Admin rights removed.')]);

        return back();
    }
}
