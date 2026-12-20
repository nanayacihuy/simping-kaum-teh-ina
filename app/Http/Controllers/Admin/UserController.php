<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Manajemen User — khusus Editor (role:editor di routes/web.php). */
class UserController extends Controller
{
    public function index()
    {
        return view('admin.users', ['users' => User::orderBy('role')->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules() + ['password' => ['required', 'confirmed', 'string', 'min:8']]);
        User::create($data); // password di-hash otomatis oleh cast "hashed"

        return back()->with('success', 'Akun berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate($this->rules($user) + ['password' => ['nullable', 'confirmed', 'string', 'min:8']]);

        if ($data['role'] !== $user->role && $user->is($request->user())) {
            return back()->withErrors(['role' => 'Role akun yang sedang dipakai tidak dapat diubah. Minta Editor lain untuk mengubahnya.']);
        }
        if ($data['role'] !== $user->role && $this->isLastOfRole($user)) {
            return back()->withErrors(['role' => $this->lastOfRoleMessage($user)]);
        }
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return back()->with('success', 'Akun berhasil diperbarui.');
    }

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

    private function rules(?User $user = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'alpha_dash', Rule::unique('users', 'username')->ignore($user?->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'role' => ['required', Rule::in(['admin', 'editor'])],
        ];
    }
}
