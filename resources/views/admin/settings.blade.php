{{-- Pengaturan website (SettingController). --}}
@extends('layouts.admin')
@section('title', 'Pengaturan Web')

@section('content')
    <h1 class="font-display text-3xl font-semibold">Pengaturan Web</h1>
    <form class="a-card mt-6 grid gap-4 md:grid-cols-2" method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div><label class="a-label" for="s-name">Nama Usaha</label><input class="a-input" id="s-name" name="company_name" value="{{ old('company_name', $setting->company_name) }}" required></div>
        <div><label class="a-label" for="s-email">Email</label><input class="a-input" id="s-email" name="email" type="email" value="{{ old('email', $setting->email) }}"></div>
        <div class="md:col-span-2"><label class="a-label" for="s-address">Alamat</label><input class="a-input" id="s-address" name="address" value="{{ old('address', $setting->address) }}"></div>
        <div><label class="a-label" for="s-phone">Telepon (tampilan)</label><input class="a-input" id="s-phone" name="phone" value="{{ old('phone', $setting->phone) }}"></div>
        <div><label class="a-label" for="s-wa">Nomor WhatsApp (format 62812...)</label><input class="a-input" id="s-wa" name="whatsapp" value="{{ old('whatsapp', $setting->whatsapp) }}" placeholder="6281284716441"></div>
        <div><label class="a-label" for="s-ig">Instagram (URL)</label><input class="a-input" id="s-ig" name="instagram" type="url" value="{{ old('instagram', $setting->instagram) }}"></div>
        <div><label class="a-label" for="s-fb">Facebook (URL)</label><input class="a-input" id="s-fb" name="facebook" type="url" value="{{ old('facebook', $setting->facebook) }}"></div>
        <div><label class="a-label" for="s-tt">TikTok (URL)</label><input class="a-input" id="s-tt" name="tiktok" type="url" value="{{ old('tiktok', $setting->tiktok) }}"></div>
        <div><label class="a-label" for="s-logo">Logo (opsional, maks. 2MB; kosong = logosimping.png)</label><input class="a-input" id="s-logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp" data-max-kb="{{ min(2048, upload_limit_kb()) }}"></div>
        <div class="md:col-span-2"><button class="a-btn" type="submit">Simpan Pengaturan</button></div>
    </form>
@endsection
