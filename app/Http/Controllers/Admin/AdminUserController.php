<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    /**
     * Display a listing of the users
     */
    public function index()
    {
        $users = User::all();
        return view('admin.user.index', compact('users'));
    }

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Store a newly created user in database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users|max:255',
            'email' => 'required|email|unique:users|max:255',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,petugas,peminjam',
        ], [
            'name.required' => 'Nama harus diisi',
            'username.required' => 'Username harus diisi',
            'username.unique' => 'Username sudah digunakan',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sesuai',
            'role.required' => 'Role harus dipilih',
            'role.in' => 'Role tidak valid',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('admin.user.index')
                        ->with('success', 'User berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified user
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    /**
     * Update the specified user in database
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => ['required','string','max:255', Rule::unique('users','username')->ignore($user->id_user, 'id_user')],
            'email' => ['required','email','max:255', Rule::unique('users','email')->ignore($user->id_user, 'id_user')],
            'role' => 'required|in:admin,petugas,peminjam',
            'password' => 'nullable|string|min:8|confirmed',
        ], [
            'name.required' => 'Nama harus diisi',
            'username.required' => 'Username harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sesuai',
            'role.required' => 'Role harus dipilih',
            'role.in' => 'Role tidak valid',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Check if there are any actual changes compared to existing user
        $compareKeys = array_keys($validated);
        $original = $user->only($compareKeys);

        $hasChanges = false;
        foreach ($validated as $key => $value) {
            if ($key === 'password') {
                // password provided -> treat as change
                $hasChanges = true;
                break;
            }

            if (!array_key_exists($key, $original) || $original[$key] != $value) {
                $hasChanges = true;
                break;
            }
        }

        if (! $hasChanges) {
            return redirect()->route('admin.user.index')
                        ->with('error', 'Tidak ada perubahan pada data user');
        }

        $user->update($validated);

        return redirect()->route('admin.user.index')
                        ->with('success', 'User berhasil diperbarui');
    }

    /**
     * Remove the specified user from database
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Jangan hapus user yang sedang login
        if ($user->id_user == Auth::id()) {
            return redirect()->route('admin.user.index')
                            ->with('error', 'Tidak bisa menghapus user yang sedang login');
        }

        $user->delete();

        return redirect()->route('admin.user.index')
                        ->with('success', 'User berhasil dihapus');
    }
}
