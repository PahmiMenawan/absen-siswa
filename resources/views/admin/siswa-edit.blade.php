@extends('base.layout')
@section('page-title', 'Edit Pengguna')

@section('topbar-actions')
<a href="/admin/siswa" class="btn btn-outline" style="gap: .4rem; height: 36px; font-size: .875rem;">
    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="15 18 9 12 15 6" />
    </svg>
    Kembali
</a>
@endsection

@section('content')

<div style="max-width: 540px;">

    {{-- Identity header --}}
    <div class="card" style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem;">
        <div style="
            width: 52px; height: 52px; border-radius: 50%; flex-shrink: 0;
            background: {{ $user->role === 'SISWA' ? '#EEF2FF' : '#DCFCE7' }};
            color: {{ $user->role === 'SISWA' ? '#4338CA' : '#166534' }};
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 1.125rem;
        ">
            {{ strtoupper(substr($user->name, 0, 2)) }}
        </div>
        <div>
            <div style="font-size: 1.0625rem; font-weight: 800; color: var(--navy);">{{ $user->name }}</div>
            <span class="badge {{ $user->role === 'SISWA' ? '' : 'badge-success' }}" style="{{ $user->role === 'SISWA' ? 'background:#EEF2FF;color:#4338CA;' : '' }}">
                {{ $user->role }}
            </span>
        </div>
    </div>

    <div class="card">
        <form method="POST" action="/admin/siswa/{{ $user->id }}">
            @csrf @method('PUT')

            <div class="form-group">
                <label class="form-label" for="name">Nama Lengkap</label>
                <input class="form-input @error('name') form-input--error @enderror"
                    type="text" id="name" name="name"
                    value="{{ old('name', $user->name) }}" required>
                @error('name') <span style="font-size:.8125rem;color:var(--danger);font-weight:600;">{{ $message }}</span> @enderror
            </div>

            @if($user->role === 'SISWA')

            <div class="form-group">
                <label class="form-label" for="nis">NIS</label>
                <input class="form-input @error('nis') form-input--error @enderror"
                    type="text" id="nis" name="nis"
                    value="{{ old('nis', $user->nis) }}"
                    placeholder="Nomor Induk Siswa" inputmode="numeric">
                @error('nis') <span style="font-size:.8125rem;color:var(--danger);font-weight:600;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="tanggal_lahir">Tanggal Lahir</label>
                <input class="form-input @error('tanggal_lahir') form-input--error @enderror"
                    type="date" id="tanggal_lahir" name="tanggal_lahir"
                    value="{{ old('tanggal_lahir', $user->tanggal_lahir?->toDateString()) }}"
                    max="{{ now()->toDateString() }}">
                @error('tanggal_lahir') <span style="font-size:.8125rem;color:var(--danger);font-weight:600;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="no_ortu">Nomor Telp. Orang tua</label>
                <input class="form-input @error('no_ortu') form-input--error @enderror"
                    type="text" id="no_ortu" name="no_ortu"
                    value="{{ old('no_ortu', $user->parent_phone_number) }}"
                    placeholder="62816xxxxxxxx" inputmode="numeric" oninput="formatPhone(this)">
                @error('no_ortu') <span style="font-size:.8125rem;color:var(--danger);font-weight:600;">{{ $message }}</span> @enderror
            </div>

            @else {{-- ADMIN --}}

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input class="form-input @error('email') form-input--error @enderror"
                    type="email" id="email" name="email"
                    value="{{ old('email', $user->email) }}"
                    placeholder="admin@sekolah.id">
                @error('email') <span style="font-size:.8125rem;color:var(--danger);font-weight:600;">{{ $message }}</span> @enderror
            </div>

            @endif

            {{-- Password section --}}
            <div style="border-top: 1px solid var(--border); margin: 1.25rem 0; padding-top: 1.25rem;">
                <h3 style="color: var(--navy); font-size: .9375rem; margin-bottom: .25rem;">Ganti Password</h3>
                <p style="font-size: .8125rem; margin-bottom: 1rem;">Kosongkan jika tidak ingin mengganti password.</p>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" for="password">Password Baru</label>
                    <div style="position: relative;">
                        <input class="form-input @error('password') form-input--error @enderror"
                            style="padding-right: 2.75rem;"
                            type="password" id="password" name="password"
                            placeholder="Min. 8 karakter" minlength="8">
                        <button type="button" onclick="togglePw()" tabindex="-1"
                            style="position: absolute; right: .875rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--text-muted); padding: 0; cursor: pointer;">
                            <svg id="eye-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </button>
                    </div>
                    @error('password') <span style="font-size:.8125rem;color:var(--danger);font-weight:600;">{{ $message }}</span> @enderror
                </div>
            </div>

            @if($errors->any())
            <div class="alert alert-error" style="margin-bottom: 1rem;">
                @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
            </div>
            @endif

            <div style="display: flex; gap: .75rem; margin-top: 1.25rem;">
                <a href="/admin/siswa" class="btn btn-outline" style="flex: 1; height: 44px;">Batal</a>
                <button type="submit" class="btn btn-primary" style="flex: 2; height: 44px;">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function togglePw() {
        const input = document.getElementById('password');
        const icon = document.getElementById('eye-icon');
        const hidden = input.type === 'password';
        input.type = hidden ? 'text' : 'password';
        icon.innerHTML = hidden ?
            `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>` :
            `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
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