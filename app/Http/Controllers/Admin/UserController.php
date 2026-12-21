<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Http\Resources\Admin\UserResource;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(): Response
    {
        $users = User::query()->withCount('articles')->orderBy('id')->get();

        return Inertia::render('admin/Users', ['users' => UserResource::collection($users)->resolve()]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        // So the last admin cannot lock everyone out
        abort_if($user->is($request->user()), 422, 'You cannot change your own rights.');

        $isAdmin = $request->boolean('is_admin');
        $user->changeAdminRights($isAdmin);

        Inertia::flash('toast', ['type' => 'success', 'message' => $isAdmin ? __('Admin rights given.') : __('Admin rights removed.')]);

        return back();
    }
}
