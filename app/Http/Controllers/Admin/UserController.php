<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Laravel 11+ tidak pakai $this->middleware() di constructor
    // Gate check langsung di setiap method

    private function checkAdmin()
    {
        if (!auth()->user()->isAdmin()) abort(403, 'Hanya admin yang dapat mengakses halaman ini.');
    }

    public function index()
    {
        $this->checkAdmin();
        $users = User::withCount('articles')->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $this->checkAdmin();
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'username'              => 'required|string|max:50|unique:users|alpha_dash',
            'email'                 => 'required|email|unique:users',
            'password'              => 'required|string|min:8|confirmed',
            'role'                  => 'required|in:admin,editor',
            'is_active'             => 'boolean',
        ]);
        $validated['password']  = Hash::make($validated['password']);
        $validated['is_active'] = $request->boolean('is_active');
        User::create($validated);
        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $this->checkAdmin();
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'username'              => 'required|string|max:50|alpha_dash|unique:users,username,' . $user->id,
            'email'                 => 'required|email|unique:users,email,' . $user->id,
            'password'              => 'nullable|string|min:8|confirmed',
            'role'                  => 'required|in:admin,editor',
            'is_active'             => 'boolean',
        ]);
        if (!$request->filled('password')) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }
        $validated['is_active'] = $request->boolean('is_active');
        $user->update($validated);
        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $this->checkAdmin();
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')->with('error', 'Tidak bisa menghapus akun sendiri.');
        }
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
