@extends('base.layout')
@section('layout', 'mobile')
@section('page-title', 'Profil')

@section('content')

@php $user = auth()->user(); @endphp

{{-- ── Identity card ─────────────────────────────────── --}}
<div class="card" style="background: linear-gradient(135deg, var(--navy) 0%, #243659 100%); margin-bottom: 1rem; text-align: center; padding: 2rem 1.25rem;">
    <div style="width: 72px; height: 72px; border-radius: 50%; background: rgba(255,255,255,.1); border: 3px solid var(--teal); display: flex; align-items: center; justify-content: center; margin: 0 auto .875rem; font-size: 1.75rem; font-weight: 800; color: var(--teal);">
        {{ strtoupper(substr($user->name, 0, 2)) }}
    </div>
    <h2 style="color: #fff; margin-bottom: .25rem;">{{ $user->name }}</h2>
    <span style="display: inline-block; background: var(--teal); color: #fff; font-size: .75rem; font-weight: 700; padding: .2rem .75rem; border-radius: 99px;">Siswa</span>
</div>

{{-- ── Info card ─────────────────────────────────────── --}}
<div class="card" style="margin-bottom: 1rem; padding: 0; overflow: hidden;">
    <div style="padding: .875rem 1.125rem; border-bottom: 1px solid var(--border);">
        <p style="font-size: .75rem; margin: 0 0 .2rem; text-transform: uppercase; letter-spacing: .05em; font-weight: 700;">NIS</p>
        <div style="font-size: 1.125rem; font-weight: 800; color: var(--navy); font-family: 'Inter', monospace; letter-spacing: .05em;">
            {{ $user->nis }}
        </div>
    </div>
    <div style="padding: .875rem 1.125rem; border-bottom: 1px solid var(--border);">
        <p style="font-size: .75rem; margin: 0 0 .2rem; text-transform: uppercase; letter-spacing: .05em; font-weight: 700;">Nama Lengkap</p>
        <div style="font-size: 1rem; font-weight: 700; color: var(--navy);">{{ $user->name }}</div>
    </div>
    <div style="padding: .875rem 1.125rem;">
        <p style="font-size: .75rem; margin: 0 0 .2rem; text-transform: uppercase; letter-spacing: .05em; font-weight: 700;">Tanggal Lahir</p>
        <div style="font-size: 1rem; font-weight: 700; color: var(--navy);">
            {{ \Carbon\Carbon::parse($user->tanggal_lahir)->translatedFormat('d F Y') }}
        </div>
    </div>
</div>

{{-- ── Change password ───────────────────────────────── --}}
<div class="card" style="padding: 0; overflow: hidden;">
    <div style="padding: .875rem 1.125rem; border-bottom: 1px solid var(--border);">
        <h3 style="color: var(--navy);">Ganti Password</h3>
    </div>
    <div style="padding: 1.125rem;">

        @if(session('pw_success'))
            <div class="alert alert-success" style="margin-bottom: 1rem;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6L9 17l-5-5"/></svg>
                {{ session('pw_success') }}
            </div>
        @endif
        @if(session('pw_error'))
            <div class="alert alert-error" style="margin-bottom: 1rem;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ session('pw_error') }}
            </div>
        @endif

        <form method="POST" action="/profil/ganti-password">
            @csrf

            <div class="form-group">
                <label class="form-label" for="current_password">Password Saat Ini</label>
                <div style="position: relative;">
                    <input class="form-input @error('current_password') form-input--error @enderror"
                        style="padding-right: 2.75rem;"
                        type="password" id="current_password" name="current_password"
                        placeholder="••••••••" required>
                    <button type="button" onclick="togglePw('current_password', 'eye1')" tabindex="-1"
                        style="position: absolute; right: .875rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-muted); padding: 0; cursor: pointer;">
                        <svg id="eye1" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                @error('current_password')
                    <span style="font-size: .8125rem; color: var(--danger); font-weight: 600;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="new_password">Password Baru</label>
                <div style="position: relative;">
                    <input class="form-input @error('new_password') form-input--error @enderror"
                        style="padding-right: 2.75rem;"
                        type="password" id="new_password" name="new_password"
                        placeholder="Min. 8 karakter" required minlength="8">
                    <button type="button" onclick="togglePw('new_password', 'eye2')" tabindex="-1"
                        style="position: absolute; right: .875rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-muted); padding: 0; cursor: pointer;">
                        <svg id="eye2" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                @error('new_password')
                    <span style="font-size: .8125rem; color: var(--danger); font-weight: 600;">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-full" style="height: 48px; margin-top: .25rem;">
                Simpan Password Baru
            </button>
        </form>

    </div>
</div>

{{-- ── Logout ────────────────────────────────────────── --}}
<form method="POST" action="/logout" style="margin-top: 1rem;">
    @csrf
    <button type="submit" class="btn btn-outline btn-full" style="height: 48px; color: var(--danger); border-color: var(--danger);">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
        Keluar
    </button>
</form>

@push('scripts')
<script>
    function togglePw(inputId, iconId) {
        const input  = document.getElementById(inputId);
        const icon   = document.getElementById(iconId);
        const hidden = input.type === 'password';
        input.type   = hidden ? 'text' : 'password';
        icon.innerHTML = hidden
            ? `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>`
            : `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
    }
</script>
@endpush

@endsection