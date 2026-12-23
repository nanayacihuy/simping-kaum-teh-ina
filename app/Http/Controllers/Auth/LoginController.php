<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/** Login dan logout Admin / Editor. */
class LoginController extends Controller
{
    /** Tampilkan form login. */
    public function create()
    {
        return view('auth.login');
    }

    /** Proses login. */
    public function store(Request $request)
    {
        // 1. Pastikan semua isian terisi
        $validated = $request->validate([
            'role' => ['required', 'in:admin,editor'],
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'role.required' => 'Pilih role akun (Admin atau Editor).',
            'role.in' => 'Role akun tidak valid.',
        ]);

        // 2. Cari user berdasarkan email ATAU username
        $login = trim($validated['login']);
        $user = User::where('email', $login)->orWhere('username', $login)->first();

        // 3. Cocokkan password dengan hash di database
        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()->withErrors(['credentials' => 'Email/username atau kata sandi tidak sesuai.']);
        }

        // 4. Role yang dipilih harus sama dengan role akun
        if ($user->role !== $validated['role']) {
            return back()->withErrors(['credentials' => 'Role yang dipilih tidak sesuai dengan akun ini.']);
        }

        // 5. Login berhasil. regenerate() membuat ID session baru (keamanan).
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    /** Logout: akhiri login, hapus session, dan buat token CSRF baru. */
    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari panel.');
    }
}
