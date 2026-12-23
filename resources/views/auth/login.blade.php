{{-- Halaman login Admin / Editor. @csrf melindungi form. --}}
<!DOCTYPE html>
<html lang="id" class="w-full overflow-x-hidden">
<head>
    @include('partials.head')
    <title>Login Admin &amp; Editor — Simping Kaum Teh Ina</title>
</head>
<body class="w-full overflow-x-hidden flex min-h-screen items-center justify-center px-5 py-10 font-sans antialiased">
<main class="w-full max-w-md">
    <a href="{{ route('beranda') }}" class="mx-auto flex w-fit items-center gap-3" aria-label="Kembali ke beranda">
        @include('partials.logo', ['size' => 'h-12 w-12'])
        <span>
            <span class="block font-display text-base font-bold text-terra">SIMPING KAUM</span>
            <span class="mt-1 block text-[10px] uppercase tracking-[0.2em]">TEH INA · PANEL PENGELOLA</span>
        </span>
    </a>

    <section class="mt-8 rounded-3xl border border-[#E6DCCD] bg-white p-6 shadow-xl shadow-cocoa/5 sm:p-9">
        <span class="text-xs font-bold tracking-[0.16em] text-terra">AUTENTIKASI PENGGUNA</span>
        <h1 class="mt-3 font-display text-3xl font-semibold">Login Admin / Editor</h1>
        <p class="mt-3 text-sm leading-6 text-warmgray">Pilih role, lalu masukkan email atau username beserta kata sandi.</p>

        @if (session('success'))
            <div class="mt-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">{{ $errors->first() }}</div>
        @endif

        <form class="mt-7 space-y-5" method="POST" action="{{ route('login.store') }}" autocomplete="off" novalidate>
            @csrf
            <div>
                <label class="mb-2 block text-sm font-semibold" for="role">Role Akun</label>
                <select id="role" name="role" autocomplete="off" required class="w-full rounded-xl border border-[#E6DCCD] bg-cream px-4 py-3 text-sm outline-none focus:border-terra focus:ring-2 focus:ring-terra/15">
                    <option value="" selected>-- Pilih Role (Admin / Editor) --</option>
                    <option value="admin">Admin</option>
                    <option value="editor">Editor</option>
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold" for="login">Email atau Username</label>
                <input id="login" name="login" type="text" value="" autocomplete="off" autocapitalize="none" spellcheck="false" required class="w-full rounded-xl border border-[#E6DCCD] bg-cream px-4 py-3 text-sm outline-none focus:border-terra focus:ring-2 focus:ring-terra/15">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold" for="password">Kata Sandi</label>
                <div class="relative">
                    <input id="password" name="password" type="password" value="" autocomplete="new-password" required class="w-full rounded-xl border border-[#E6DCCD] bg-cream px-4 py-3 pr-20 text-sm outline-none focus:border-terra focus:ring-2 focus:ring-terra/15">
                    <button type="button" id="toggle-password" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg px-2 py-1 text-xs font-semibold text-warmgray hover:text-terra" aria-label="Tampilkan atau sembunyikan kata sandi">Lihat</button>
                </div>
            </div>
            <button type="submit" class="w-full rounded-full bg-terra px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-[#a93d28]">Verifikasi &amp; Masuk</button>
        </form>
    </section>
    <p class="mt-6 text-center text-xs text-warmgray"><a href="{{ route('beranda') }}" class="font-medium hover:text-terra">← Kembali ke website</a></p>
</main>
<script>
    (() => {
        const input = document.getElementById('password');
        const btn = document.getElementById('toggle-password');
        btn.addEventListener('click', () => {
            const hidden = input.type === 'password';
            input.type = hidden ? 'text' : 'password';
            btn.textContent = hidden ? 'Sembunyikan' : 'Lihat';
        });
        // Form selalu kosong saat dibuka, termasuk lewat tombol Back / cache browser.
        window.addEventListener('pageshow', (e) => { if (e.persisted) document.querySelector('form').reset(); });
    })();
</script>
</body>
</html>
