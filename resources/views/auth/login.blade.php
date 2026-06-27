@extends('base.layout')
@section('layout', 'auth')
@section('auth-subtitle', 'Masuk ke akun Anda')

@section('content')

<form method="POST" action="/login">
    @csrf

    <div class="form-group">
        <label class="form-label" for="email">Email</label>
        <div style="position: relative;">
            <span style="position: absolute; left: .875rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>
                </svg>
            </span>
            <input
                class="form-input @error('email') form-input--error @enderror"
                style="padding-left: 2.5rem;"
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="nama@sekolah.id"
                autocomplete="email"
                required
            >
        </div>
        @error('email')
            <span style="font-size: .8125rem; color: var(--danger); font-weight: 600;">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <label class="form-label" for="password">Password</label>
        </div>
        <div style="position: relative;">
            <span style="position: absolute; left: .875rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
            </span>
            <input
                class="form-input @error('password') form-input--error @enderror"
                style="padding-left: 2.5rem; padding-right: 2.75rem;"
                type="password"
                id="password"
                name="password"
                placeholder="••••••••"
                autocomplete="current-password"
                required
            >
            {{-- Toggle password visibility --}}
            <button type="button" onclick="togglePassword()" tabindex="-1"
                style="position: absolute; right: .875rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-muted); padding: 0; cursor: pointer;">
                <svg id="eye-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                </svg>
            </button>
        </div>
        @error('password')
            <span style="font-size: .8125rem; color: var(--danger); font-weight: 600;">{{ $message }}</span>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary btn-full" style="margin-top: .5rem; height: 48px; font-size: 1rem;">
        Masuk
    </button>

</form>

@push('scripts')
<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon  = document.getElementById('eye-icon');
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        icon.innerHTML = isHidden
            ? `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>`
            : `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
    }
</script>
@endpush

@endsection