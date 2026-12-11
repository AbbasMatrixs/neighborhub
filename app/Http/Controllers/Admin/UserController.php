<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Admin: list/search users, promote/demote, delete. */
class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->q, fn ($q, $t) => $q->where(fn ($w) =>
                $w->where('name', 'like', "%{$t}%")->orWhere('email', 'like', "%{$t}%")))
            ->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /** Toggle between user and admin. */
    public function toggleRole(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot change your own role.');
        }
        $user->role = $user->isAdmin() ? 'user' : 'admin'; // role isn't fillable, so assign directly
        $user->save();

        return back()->with('success', 'Role updated.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }
        $user->delete();

        return back()->with('success', 'User deleted.');
    }
}
