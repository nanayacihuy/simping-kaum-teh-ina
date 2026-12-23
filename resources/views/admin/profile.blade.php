{{-- Ubah profil perusahaan (ProfileController). --}}
@extends('layouts.admin')
@section('title', 'Profil Perusahaan')

@section('content')
    <h1 class="font-display text-3xl font-semibold">Profil Perusahaan</h1>

    <p class="mt-2 text-sm text-warmgray">Perbarui sejarah, tujuan, visi, dan misi. Perubahan tampil di halaman Profil.</p>
    <form class="a-card mt-6 space-y-5" method="POST" action="{{ route('admin.profile.update') }}">
        @csrf @method('PUT')
        <div><label class="a-label" for="h-title">Judul Sejarah</label><input class="a-input" id="h-title" name="history_title" value="{{ old('history_title', $profile?->history_title) }}" required></div>
        <div><label class="a-label" for="h-history">Sejarah</label><textarea class="a-input" id="h-history" name="history" rows="6" required>{{ old('history', $profile?->history) }}</textarea></div>
        <div><label class="a-label" for="h-purpose">Tujuan</label><textarea class="a-input" id="h-purpose" name="purpose" rows="3" required>{{ old('purpose', $profile?->purpose) }}</textarea></div>
        <div class="grid gap-5 md:grid-cols-2">
            <div><label class="a-label" for="h-vision">Visi</label><textarea class="a-input" id="h-vision" name="vision" rows="5" required>{{ old('vision', $profile?->vision) }}</textarea></div>
            <div><label class="a-label" for="h-mission">Misi</label><textarea class="a-input" id="h-mission" name="mission" rows="5" required>{{ old('mission', $profile?->mission) }}</textarea></div>
        </div>
        <button class="a-btn" type="submit">Simpan Profil</button>
    </form>
@endsection
