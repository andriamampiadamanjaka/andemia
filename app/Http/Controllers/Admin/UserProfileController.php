<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class UserProfileController extends Controller
{
    public function index(): Response
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user?->isAdmin()) {
            abort(403);
        }

        return Inertia::render('Admin/Profiles/Index', [
            'users' => User::query()
                ->select(['id', 'name', 'email', 'profile_type', 'created_at'])
                ->orderBy('name')
                ->get()
                ->map(fn ($item) => [
                    'id' => $item->id,
                    'name' => $item->name,
                    'email' => $item->email,
                    'profile_type' => $item->profile_type,
                ]),
        ]);
    }

    public function create(): Response
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user?->isAdmin()) {
            abort(403);
        }

        return Inertia::render('Admin/Profiles/Form');
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user?->isAdmin()) {
            abort(403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'profile_type' => ['required', 'in:admin,editor'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'profile_type' => $data['profile_type'],
        ]);

        return redirect()->route('admin.profiles.index')->with('success', 'Profil cree.');
    }

    public function edit(User $user): Response
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();

        if (! $currentUser?->isAdmin()) {
            abort(403);
        }

        return Inertia::render('Admin/Profiles/Form', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'profile_type' => $user->profile_type,
            ],
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();

        if (! $currentUser?->isAdmin()) {
            abort(403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'profile_type' => ['required', 'in:admin,editor'],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->profile_type = $data['profile_type'];

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()->route('admin.profiles.index')->with('success', 'Profil mis a jour.');
    }

    public function destroy(User $user): RedirectResponse
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user();

        if (! $currentUser?->isAdmin() || $user->id === $currentUser->id) {
            abort(403);
        }

        $user->delete();

        return redirect()->route('admin.profiles.index')->with('success', 'Profil supprime.');
    }
}
