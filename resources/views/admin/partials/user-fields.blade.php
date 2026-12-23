{{-- Isian form akun. $k = pembeda id HTML. --}}
<div><label class="a-label" for="u-name-{{ $k }}">Nama</label><input class="a-input" id="u-name-{{ $k }}" name="name" value="{{ $account?->name }}" required autocomplete="off"></div>
<div><label class="a-label" for="u-username-{{ $k }}">Username</label><input class="a-input" id="u-username-{{ $k }}" name="username" value="{{ $account?->username }}" required autocomplete="off"></div>
<div><label class="a-label" for="u-email-{{ $k }}">Email</label><input class="a-input" id="u-email-{{ $k }}" name="email" type="email" value="{{ $account?->email }}" required autocomplete="off"></div>
<div>
    <label class="a-label" for="u-role-{{ $k }}">Role</label>
    <select class="a-input" id="u-role-{{ $k }}" name="role" required>
        <option value="editor" @selected($account?->role === 'editor')>Editor</option>
        <option value="admin" @selected($account?->role === 'admin')>Admin</option>
    </select>
</div>
<div><label class="a-label" for="u-pass-{{ $k }}">Kata Sandi {{ $account ? '(opsional)' : '' }}</label><input class="a-input" id="u-pass-{{ $k }}" name="password" type="password" minlength="8" autocomplete="new-password" pattern="(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}" title="Minimal 8 karakter, ada huruf kapital, angka, dan simbol" @unless ($account) required @endunless></div>
<div><label class="a-label" for="u-pass2-{{ $k }}">Ulangi Kata Sandi</label><input class="a-input" id="u-pass2-{{ $k }}" name="password_confirmation" type="password" autocomplete="new-password"></div>
