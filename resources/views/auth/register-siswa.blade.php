@extends('base.layout')
@section('layout', 'auth')
@section('auth-subtitle', 'Daftar akun siswa baru')

@section('content')

<form method="POST" action="/register/siswa">
    @csrf

    <div class="form-group">
        <label class="form-label" for="name">Nama Lengkap</label>
        <div style="position: relative;">
            <span style="position: absolute; left: .875rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" /><circle cx="12" cy="7" r="4" />
                </svg>
            </span>
            <input class="form-input" style="padding-left: 2.5rem;"
                type="text" id="name" name="name"
                value="{{ old('name') }}" placeholder="Nama lengkap"
                minlength="3" autocomplete="name" required>
        </div>
        @error('name')
            <span style="font-size: .8125rem; color: var(--danger); font-weight: 600;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="nis">NIS</label>
        <div style="position: relative;">
            <span style="position: absolute; left: .875rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="4" width="20" height="16" rx="2"/><path d="M7 15h0M2 9.5h20"/>
                </svg>
            </span>
            <input class="form-input" style="padding-left: 2.5rem;"
                type="text" id="nis" name="nis"
                value="{{ old('nis') }}" placeholder="Nomor Induk Siswa"
                inputmode="numeric" pattern="\d*" minlength="3" required>
        </div>
        @error('nis')
            <span style="font-size: .8125rem; color: var(--danger); font-weight: 600;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="tanggal_lahir">Tanggal Lahir</label>
        <input class="form-input" type="date" id="tanggal_lahir" name="tanggal_lahir"
            value="{{ old('tanggal_lahir') }}" max="{{ now()->toDateString() }}" required>
        @error('tanggal_lahir')
            <span style="font-size: .8125rem; color: var(--danger); font-weight: 600;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="no_ortu">Nomor Telepon Orang Tua</label>
        <div style="position: relative;">
            <span style="position: absolute; left: .875rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                </svg>
            </span>
            <input class="form-input" style="padding-left: 2.5rem;"
                type="tel" id="no_ortu" name="no_ortu"
                value="{{ old('no_ortu') }}" placeholder="62816xxxxxxxx"
                inputmode="numeric" oninput="formatPhone(this)" required>
        </div>
        <span style="font-size: .75rem; color: var(--text-muted); margin-top: .25rem; display: block;">Format 08xx akan otomatis diubah ke 628xx. Minimal 10 digit.</span>
        @error('no_ortu')
            <span style="font-size: .8125rem; color: var(--danger); font-weight: 600;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <div style="position: relative;">
            <span style="position: absolute; left: .875rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
            </span>
            <input class="form-input" style="padding-left: 2.5rem; padding-right: 2.75rem;"
                type="password" id="password" name="password"
                placeholder="Min. 6 karakter" minlength="6" autocomplete="new-password" required>
            <button type="button" onclick="togglePassword('password', 'eye-icon-1')" tabindex="-1"
                style="position: absolute; right: .875rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-muted); padding: 0; cursor: pointer;">
                <svg id="eye-icon-1" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                </svg>
            </button>
        </div>
        @error('password')
            <span style="font-size: .8125rem; color: var(--danger); font-weight: 600;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
        <div style="position: relative;">
            <span style="position: absolute; left: .875rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
            </span>
            <input class="form-input" style="padding-left: 2.5rem; padding-right: 2.75rem;"
                type="password" id="password_confirmation" name="password_confirmation"
                placeholder="Ulangi password" minlength="6" autocomplete="new-password" required>
            <button type="button" onclick="togglePassword('password_confirmation', 'eye-icon-2')" tabindex="-1"
                style="position: absolute; right: .875rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-muted); padding: 0; cursor: pointer;">
                <svg id="eye-icon-2" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                </svg>
            </button>
        </div>
    </div>

    <button type="submit" class="btn btn-primary btn-full" style="margin-top: .5rem; height: 48px; font-size: 1rem;">
        Daftar
    </button>

    <p style="text-align: center; font-size: .875rem; color: var(--text-muted); margin-top: 1rem;">
        Sudah punya akun? <a href="/login/siswa" style="color: var(--teal); font-weight: 700;">Masuk di sini</a>
    </p>

</form>

@push('scripts')
<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        icon.innerHTML = isHidden
            ? `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>`
            : `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
    }

    function formatPhone(input) {
        let val = input.value.replace(/\D/g, '');
        if (val.startsWith('0')) {
            val = '62' + val.substring(1);
        }
        input.value = val;
    }
</script>
@endpush

@endsection