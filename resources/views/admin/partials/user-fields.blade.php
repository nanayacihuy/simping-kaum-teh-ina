<div><label class="a-label" for="u-name-{{ $k }}">Nama</label><input class="a-input" id="u-name-{{ $k }}" name="name" value="{{ $u?->name }}" required autocomplete="off"></div>
<div><label class="a-label" for="u-username-{{ $k }}">Username</label><input class="a-input" id="u-username-{{ $k }}" name="username" value="{{ $u?->username }}" required autocomplete="off"></div>
<div><label class="a-label" for="u-email-{{ $k }}">Email</label><input class="a-input" id="u-email-{{ $k }}" name="email" type="email" value="{{ $u?->email }}" required autocomplete="off"></div>
<div>
    <label class="a-label" for="u-role-{{ $k }}">Role</label>
    <select class="a-input" id="u-role-{{ $k }}" name="role" required>
        <option value="editor" @selected($u?->role === 'editor')>Editor</option>
        <option value="admin" @selected($u?->role === 'admin')>Admin</option>
    </select>
</div>
<div><label class="a-label" for="u-pass-{{ $k }}">Kata Sandi {{ $u ? '(opsional)' : '' }}</label><input class="a-input" id="u-pass-{{ $k }}" name="password" type="password" minlength="8" autocomplete="new-password" @unless ($u) required @endunless></div>
<div><label class="a-label" for="u-pass2-{{ $k }}">Ulangi Kata Sandi</label><input class="a-input" id="u-pass2-{{ $k }}" name="password_confirmation" type="password" autocomplete="new-password"></div>
