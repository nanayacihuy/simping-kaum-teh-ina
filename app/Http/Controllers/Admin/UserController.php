<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Manajemen User — khusus Editor (role:editor di routes/web.php). */
class UserController extends Controller
{
    /** Tampilkan daftar akun. */
    public function index()
    {
        return view('admin.users', ['users' => User::orderBy('role')->orderBy('name')->get()]);
    }

    /** Simpan akun baru. */
    public function store(Request $request)
    {
        $rules = $this->accountRules();
        $rules['password'] = ['required', 'confirmed', 'string', 'min:8', 'regex:/[A-Z]/', 'regex:/[0-9]/', 'regex:/[^A-Za-z0-9]/'];
        $data = $request->validate($rules, ['password.regex' => 'Kata sandi wajib mengandung huruf kapital, angka, dan simbol.']);

        User::create($data); // password di-hash otomatis oleh cast "hashed"

        return back()->with('success', 'Akun berhasil ditambahkan.');
    }

    /** Perbarui akun. */
    public function update(Request $request, User $user)
    {
        // Saat mengubah akun, password boleh dikosongkan
        $rules = $this->accountRules($user);
        $rules['password'] = ['nullable', 'confirmed', 'string', 'min:8', 'regex:/[A-Z]/', 'regex:/[0-9]/', 'regex:/[^A-Za-z0-9]/'];
        $data = $request->validate($rules, ['password.regex' => 'Kata sandi wajib mengandung huruf kapital, angka, dan simbol.']);

        $isRoleChanged = $data['role'] !== $user->role;

        // Dilarang mengubah role akun sendiri
        if ($isRoleChanged && $user->is($request->user())) {
            return back()->withErrors(['role' => 'Role akun yang sedang dipakai tidak dapat diubah. Minta Editor lain untuk mengubahnya.']);
        }
        // Dilarang jika ini satu-satunya akun dengan role tersebut
        if ($isRoleChanged && $this->isLastOfRole($user)) {
            return back()->withErrors(['role' => $this->lastOfRoleMessage($user)]);
        }
        // Password kosong berarti password lama tetap dipakai
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return back()->with('success', 'Akun berhasil diperbarui.');
    }

    /** Hapus akun. */
    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['user' => 'Akun yang sedang dipakai tidak dapat dihapus.']);
        }
        if ($this->isLastOfRole($user)) {
            return back()->withErrors(['user' => $this->lastOfRoleMessage($user)]);
        }
        $user->delete();

        return back()->with('success', 'Akun berhasil dihapus.');
    }

    /** Akun terakhir untuk role-nya: Admin menjalankan toko, Editor mengelola konten & akun. */
    private function isLastOfRole(User $user): bool
    {
        return User::where('role', $user->role)->count() <= 1;
    }

    private function lastOfRoleMessage(User $user): string
    {
        return 'Minimal harus ada satu akun '.($user->role === 'admin' ? 'Admin' : 'Editor').'.';
    }

    /** Aturan validasi akun (tanpa password). */
    private function accountRules(?User $user = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'alpha_dash', Rule::unique('users', 'username')->ignore($user?->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'role' => ['required', Rule::in(['admin', 'editor'])],
        ];
    }
}
