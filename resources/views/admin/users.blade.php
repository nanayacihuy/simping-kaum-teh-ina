{{-- Kelola akun (UserController). --}}
@extends('layouts.admin')
@section('title', 'Manajemen User')

@section('content')
    <h1 class="font-display text-3xl font-semibold">Manajemen User</h1>
    <p class="mt-2 text-sm text-warmgray">Kelola akun Admin dan Editor. Kosongkan kata sandi saat mengubah jika tidak ingin menggantinya.</p>

    <details class="mt-6" @if ($errors->any()) open @endif>
        <summary class="a-btn cursor-pointer">+ Tambah Akun</summary>
        <form class="a-card mt-4 grid gap-4 md:grid-cols-2" method="POST" action="{{ route('admin.users.store') }}" autocomplete="off">
            @csrf
            @include('admin.partials.user-fields', ['account' => null, 'k' => 'new'])
            <div class="md:col-span-2"><button class="a-btn" type="submit">Simpan Akun</button></div>
        </form>
    </details>

    <div class="a-card mt-6 w-full overflow-x-auto">
        <table class="a-table">
            <thead><tr><th>Nama</th><th>Username / Email</th><th>Role</th><th>Aksi</th></tr></thead>
            <tbody>
            @foreach ($users as $account)
                <tr>
                    <td class="font-semibold">{{ $account->name }}</td>
                    <td>{{ $account->username }}<span class="block text-[11px] text-warmgray">{{ $account->email }}</span></td>
                    <td>{{ ucfirst($account->role) }}</td>
                    <td class="min-w-[18rem]">
                        <details>
                            <summary class="a-link">Ubah</summary>
                            <form class="mt-3 grid gap-3" method="POST" action="{{ route('admin.users.update', $account) }}" autocomplete="off">
                                @csrf @method('PUT')
                                @include('admin.partials.user-fields', ['account' => $account, 'k' => $account->id])
                                <button class="a-btn" type="submit">Simpan Perubahan</button>
                            </form>
                        </details>
                        @unless ($account->is(auth()->user()))
                            <form class="mt-2" method="POST" action="{{ route('admin.users.destroy', $account) }}" onsubmit="return confirm('Hapus akun ini?')">@csrf @method('DELETE')<button class="text-xs font-semibold text-red-700 hover:underline" type="submit">Hapus</button></form>
                        @endunless
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
