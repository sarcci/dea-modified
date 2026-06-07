<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index() {

        $users = User::with('roles')->get();
        return Inertia::render('admin/users/index', [
            'users' => $users,
        ]);
    }

    public function setAs(User $user)
    {
        $role = Role::where('name', 'editor')->first();

        if ($user->roles->contains($role)) {
            $user->roles()->detach($role->id);
        } else {
            $user->roles()->attach($role->id);
        }

        return redirect('/users');
    }
}
