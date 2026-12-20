<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'role' => ['required', 'in:admin,editor'],
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'role.required' => 'Pilih role akun (Admin atau Editor).',
            'role.in' => 'Role akun tidak valid.',
        ]);

        $login = trim($data['login']);
        $user = User::where('email', $login)->orWhere('username', $login)->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return back()->withErrors(['credentials' => 'Email/username atau kata sandi tidak sesuai.']);
        }

        if ($user->role !== $data['role']) {
            return back()->withErrors(['credentials' => 'Role yang dipilih tidak sesuai dengan akun ini.']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari panel.');
    }
}
