<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    private const ROLES = ['client', 'rider', 'admin'];

    public function index(Request $request): View
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        $selectedRole = $request->query('role');

        if ($selectedRole !== null && ! in_array($selectedRole, self::ROLES, true)) {
            abort(404);
        }

        $users = User::query()
            ->when($selectedRole, fn ($query) => $query->where('role', $selectedRole))
            ->latest()
            ->get();

        $roleCounts = [
            'all' => User::count(),
            'client' => User::where('role', 'client')->count(),
            'rider' => User::where('role', 'rider')->count(),
            'admin' => User::where('role', 'admin')->count(),
            'banned' => User::where('is_banned', true)->count(),
        ];

        return view('admin.users.index', [
            'users' => $users,
            'roleCounts' => $roleCounts,
            'selectedRole' => $selectedRole,
            'roles' => self::ROLES,
        ]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        $validated = $request->validate([
            'role' => ['required', 'in:client,rider,admin'],
        ]);

        if ((int) Auth::id() === (int) $user->id && $validated['role'] !== 'admin') {
            return redirect()
                ->route('admin.users.index', $request->query())
                ->with('error', 'You cannot remove your own admin access.');
        }

        $user->update([
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('admin.users.index', $request->query())
            ->with('success', "{$user->name} is now assigned as {$validated['role']}.");
    }

    public function toggleBan(Request $request, User $user): RedirectResponse
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        if ((int) Auth::id() === (int) $user->id) {
            return redirect()
                ->route('admin.users.index', $request->query())
                ->with('error', 'You cannot suspend your own account.');
        }

        $user->update([
            'is_banned' => ! $user->is_banned,
            'banned_at' => $user->is_banned ? null : Carbon::now(),
        ]);

        $action = $user->is_banned ? 'suspended' : 'reactivated';

        return redirect()
            ->route('admin.users.index', $request->query())
            ->with('success', "{$user->name} has been {$action}.");
    }
}
