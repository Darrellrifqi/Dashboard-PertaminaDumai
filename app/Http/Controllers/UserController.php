<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::orderByRaw("FIELD(status, 'pending', 'active', 'inactive')")
            ->orderBy('name')
            ->get();

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'nip' => ['required', 'string', 'max:50', 'unique:users,nip'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', Rule::in(['manager', 'operator'])],
            'status' => ['required', Rule::in(['active', 'inactive', 'pending'])],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $parts = preg_split('/\s+/', trim($validated['name']), 2);

        User::create([
            'nip' => $validated['nip'],
            'name' => $validated['name'],
            'first_name' => $parts[0] ?? $validated['name'],
            'last_name' => $parts[1] ?? '',
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'status' => $validated['status'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'nip' => ['required', 'string', 'max:50', Rule::unique('users', 'nip')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', Rule::in(['manager', 'operator'])],
            'status' => ['required', Rule::in(['active', 'inactive', 'pending'])],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $parts = preg_split('/\s+/', trim($validated['name']), 2);

        $user->name = $validated['name'];
        $user->first_name = $parts[0] ?? $validated['name'];
        $user->last_name = $parts[1] ?? '';
        $user->nip = $validated['nip'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;
        $user->role = $validated['role'];
        $user->status = $validated['status'];

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'Data user berhasil diperbarui.');
    }

    public function approve(User $user): RedirectResponse
    {
        $user->update(['status' => 'active']);

        return redirect()->route('users.index')
            ->with('success', "Akun {$user->name} ({$user->nip}) telah disetujui dan aktif.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return redirect()->route('users.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('users.index')->with('success', "Akun {$name} berhasil dihapus.");
    }
}
