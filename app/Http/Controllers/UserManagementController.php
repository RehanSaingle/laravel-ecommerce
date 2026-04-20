<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function users()
    {
        $query = User::with('role');

        if (request()->filled('search')) {
            $term = trim((string) request('search'));
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', '%'.$term.'%')
                    ->orWhere('email', 'like', '%'.$term.'%')
                    ->orWhere('phone', 'like', '%'.$term.'%');
            });
        }

        if (request()->has('status') && request('status') !== '') {
            $query->where('status', request('status') === '1' ? 1 : 0);
        }

        if (request()->filled('role_id')) {
            $query->where('role_id', (int) request('role_id'));
        }

        $users = $query->latest()->paginate(20)->withQueryString();
        $roles = Role::orderBy('name')->get();

        $adminCount = Schema::hasColumn('users', 'is_admin')
            ? User::where('is_admin', 1)->count()
            : User::whereHas('role', fn ($q) => $q->where('slug', 'admin'))->count();

        $stats = [
            'total' => User::count(),
            'active' => User::where('status', 1)->count(),
            'inactive' => User::where('status', 0)->count(),
            'admins' => $adminCount,
            'new_this_week' => User::where('created_at', '>=', now()->subDays(7))->count(),
        ];

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'html' => (string) view('admin.users.partials.table', compact('users'))->render(),
                'pagination' => (string) $users->links(),
                'stats' => $stats,
            ]);
        }

        return view('admin.users.index', compact('users', 'roles', 'stats'));
    }

    public function userCreate()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    public function userStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'phone' => 'nullable|string|max:20',
            'role_id' => 'nullable|exists:roles,id',
            'is_admin' => 'boolean',
            'status' => 'boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        AuditLog::log('created', $user, [], $validated);

        return redirect()->route('admin.users')->with('success', 'User created successfully!');
    }

    public function userEdit(User $user)
    {
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function userUpdate(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8',
            'phone' => 'nullable|string|max:20',
            'role_id' => 'nullable|exists:roles,id',
            'is_admin' => 'boolean',
            'status' => 'boolean',
        ]);

        $oldValues = $user->toArray();

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        AuditLog::log('updated', $user, $oldValues, $validated);

        return redirect()->route('admin.users')->with('success', 'User updated successfully!');
    }

    public function userDestroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account!');
        }

        $oldValues = $user->toArray();
        AuditLog::log('deleted', $user, $oldValues, []);
        
        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User deleted successfully!');
    }

    public function roles()
    {
        $roles = Role::latest()->paginate(20);
        return view('admin.users.roles', compact('roles'));
    }

    public function roleCreate()
    {
        return view('admin.users.role-create');
    }

public function roleStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'slug' => 'required|string|max:255|unique:roles,slug',
            'description' => 'nullable|string',
        ]);

        $permissions = $request->input('permissions', []);
        
        Role::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? '',
            'permissions' => $permissions,
        ]);

        return redirect()->route('admin.users.roles')->with('success', 'Role created successfully!');
    }

    public function roleEdit(Role $role)
    {
        return view('admin.users.role-edit', compact('role'));
    }

    public function roleUpdate(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'slug' => 'required|string|max:255|unique:roles,slug,' . $role->id,
            'description' => 'nullable|string',
        ]);

        $permissions = $request->input('permissions', []);

        $role->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? '',
            'permissions' => $permissions,
        ]);

        return redirect()->route('admin.users.roles')->with('success', 'Role updated successfully!');
    }

    public function roleDestroy(Role $role)
    {
        if ($role->users()->count() > 0) {
            return back()->with('error', 'Cannot delete role with assigned users!');
        }

        $role->delete();

        return redirect()->route('admin.users.roles')->with('success', 'Role deleted successfully!');
    }
}
