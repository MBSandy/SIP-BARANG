<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Bidang;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(): View
    {
        return view('pengguna.index', [
            'users' => User::query()->with('bidang')->orderBy('name')->paginate(15),
            'bidangs' => Bidang::query()->orderBy('nama')->get(),
            'roles' => UserRole::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('createUser', [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'nip' => ['nullable', 'string', 'max:50'],
            'role' => ['required', Rule::in(UserRole::values())],
            'bidang_id' => ['nullable', 'exists:bidangs,id'],
            'password' => ['required', 'string', 'min:6'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nip' => $validated['nip'] ?? null,
            'role' => $validated['role'],
            'bidang_id' => $validated['bidang_id'] ?: null,
            'password' => $validated['password'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $pengguna): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($pengguna->id)],
            'nip' => ['nullable', 'string', 'max:50'],
            'role' => ['required', Rule::in(UserRole::values())],
            'bidang_id' => ['nullable', 'exists:bidangs,id'],
            'password' => ['nullable', 'string', 'min:6'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nip' => $validated['nip'] ?? null,
            'role' => $validated['role'],
            'bidang_id' => $validated['bidang_id'] ?: null,
            'is_active' => $request->boolean('is_active'),
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        $pengguna->update($payload);

        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $pengguna): RedirectResponse
    {
        if ($request->user()->is($pengguna)) {
            return redirect()->route('pengguna.index')->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $pengguna->delete();

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
