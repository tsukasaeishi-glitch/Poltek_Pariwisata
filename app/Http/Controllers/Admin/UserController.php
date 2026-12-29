<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $q = trim((string) $request->query('q', ''));
        $role = (string) $request->query('role', '');

        $users = User::query()
            ->when(array_key_exists($role, User::ROLES), fn ($qb) => $qb->where('role', $role))
            ->when($q !== '', function ($qb) use ($q) {
                $escaped = addcslashes($q, '%_\\');
                $qb->where(function ($sub) use ($escaped) {
                    $sub->whereLike('name', "%{$escaped}%", caseSensitive: false)
                        ->orWhereLike('email', "%{$escaped}%", caseSensitive: false);
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $adminCount = User::query()->where('role', User::ROLE_ADMIN)->count();

        return view('admin.users.index', compact('users', 'q', 'role', 'adminCount'));
    }

    public function create(): View
    {
        Gate::authorize('create', User::class);

        return view('admin.users.form', [
            'targetUser' => new User(['role' => User::ROLE_EDITOR]),
            'roles' => User::ROLES,
            'isEdit' => false,
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        Gate::authorize('update', $user);

        return view('admin.users.form', [
            'targetUser' => $user,
            'roles' => User::ROLES,
            'isEdit' => true,
        ]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if ($user->isAdmin() && $data['role'] !== User::ROLE_ADMIN) {
            $adminCount = User::query()->where('role', User::ROLE_ADMIN)->count();
            if ($adminCount <= 1) {
                return back()
                    ->withInput()
                    ->withErrors(['role' => 'Tidak dapat menurunkan peran akun admin aktif terakhir.']);
            }
        }

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
        ];

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);

        return redirect()->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);

        $currentAdmin = $request->user();

        if ($currentAdmin->id === $user->id) {
            return redirect()->route('admin.users.index')
                ->withErrors(['user' => 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.']);
        }

        if ($user->isAdmin()) {
            $adminCount = User::query()->where('role', User::ROLE_ADMIN)->count();
            if ($adminCount <= 1) {
                return redirect()->route('admin.users.index')
                    ->withErrors(['user' => 'Tidak dapat menghapus akun admin aktif terakhir.']);
            }
        }

        DB::transaction(function () use ($user, $currentAdmin) {
            $user->posts()->update(['author_id' => $currentAdmin->id]);
            $user->delete();
        });

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
