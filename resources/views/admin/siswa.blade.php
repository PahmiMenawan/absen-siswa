@extends('base.layout')
@section('page-title', 'Manajemen Pengguna')

@section('topbar-actions')
<button onclick="openAddModal()" class="btn btn-primary" style="gap: .4rem;">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <line x1="12" y1="5" x2="12" y2="19" />
        <line x1="5" y1="12" x2="19" y2="12" />
    </svg>
    Tambah Pengguna
</button>
@endsection

@section('content')

{{-- ── Stats row ─────────────────────────────────────── --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
    <div class="card" style="display: flex; align-items: center; gap: .875rem;">
        <div style="width: 42px; height: 42px; border-radius: 10px; background: #EEF2FF; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4338CA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>
        </div>
        <div>
            <div style="font-size: 1.5rem; font-weight: 800; color: var(--navy); line-height: 1;">{{ $siswa->count() }}</div>
            <div style="font-size: .8125rem; color: var(--text-muted); font-weight: 600;">Siswa</div>
        </div>
    </div>
    <div class="card" style="display: flex; align-items: center; gap: .875rem;">
        <div style="width: 42px; height: 42px; border-radius: 10px; background: #DCFCE7; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#166534" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                <circle cx="12" cy="7" r="4" />
            </svg>
        </div>
        <div>
            <div style="font-size: 1.5rem; font-weight: 800; color: var(--navy); line-height: 1;">{{ $admin->count() }}</div>
            <div style="font-size: .8125rem; color: var(--text-muted); font-weight: 600;">Admin</div>
        </div>
    </div>
    <div class="card" style="display: flex; align-items: center; gap: .875rem;">
        <div style="width: 42px; height: 42px; border-radius: 10px; background: #FEF3C7; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#92400E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" />
                <line x1="16" y1="2" x2="16" y2="6" />
                <line x1="8" y1="2" x2="8" y2="6" />
                <line x1="3" y1="10" x2="21" y2="10" />
            </svg>
        </div>
        <div>
            <div style="font-size: 1.5rem; font-weight: 800; color: var(--navy); line-height: 1;">{{ $siswa->count() + $admin->count() }}</div>
            <div style="font-size: .8125rem; color: var(--text-muted); font-weight: 600;">Total</div>
        </div>
    </div>
</div>

{{-- ── Siswa table ───────────────────────────────────── --}}
<div class="card" style="padding: 0; overflow: hidden; margin-bottom: 1.5rem;">
    <div style="padding: 1rem 1.5rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
        <div>
            <h2 style="color: var(--navy); font-size: 1rem; margin-bottom: .1rem;">Data Siswa</h2>
            <p style="font-size: .8125rem; margin: 0;">{{ $siswa->count() }} siswa terdaftar</p>
        </div>
        <span class="badge" style="background: #EEF2FF; color: #4338CA;">SISWA</span>
    </div>
    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 3rem; text-align: center;">#</th>
                    <th>Nama</th>
                    <th>NIS</th>
                    <th>Tanggal Lahir</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($siswa as $i => $s)
                <tr>
                    <td style="text-align: center; color: var(--text-muted); font-size: .8125rem; font-weight: 600;">{{ $i + 1 }}</td>
                    <td>
                        <div style="display: flex; align-items: center; gap: .625rem;">
                            <div style="width: 34px; height: 34px; border-radius: 50%; background: #EEF2FF; color: #4338CA; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: .75rem; flex-shrink: 0;">
                                {{ strtoupper(substr($s->name, 0, 2)) }}
                            </div>
                            <span style="font-weight: 700; color: var(--navy);">{{ $s->name }}</span>
                        </div>
                    </td>
                    <td style="font-family: 'Inter', monospace; font-weight: 600; letter-spacing: .03em;">{{ $s->nis }}</td>
                    <td style="color: var(--text-muted);">
                        {{ $s->tanggal_lahir ? \Carbon\Carbon::parse($s->tanggal_lahir)->translatedFormat('d F Y') : '—' }}
                    </td>
                    <td style="text-align: center;">
                        <div style="display: inline-flex; gap: .375rem;">
                            <a href="/admin/siswa/{{ $s->id }}/edit" class="btn btn-outline" style="padding: .375rem .75rem; font-size: .8125rem; height: auto;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                </svg>
                                Edit
                            </a>
                            <form method="POST" action="/admin/siswa/{{ $s->id }}" onsubmit="return confirmDelete('{{ $s->name }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: .375rem .75rem; font-size: .8125rem; height: auto;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6" />
                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                        <path d="M10 11v6" />
                                        <path d="M14 11v6" />
                                        <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2" />
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 2.5rem 1rem; color: var(--text-muted);">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto .625rem; display: block; opacity: .35;">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                        </svg>
                        <div style="font-weight: 700; color: var(--text);">Belum ada siswa</div>
                        <div style="font-size: .875rem;">Tambah siswa dengan tombol di atas.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ── Admin table ───────────────────────────────────── --}}
<div class="card" style="padding: 0; overflow: hidden;">
    <div style="padding: 1rem 1.5rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
        <div>
            <h2 style="color: var(--navy); font-size: 1rem; margin-bottom: .1rem;">Data Admin</h2>
            <p style="font-size: .8125rem; margin: 0;">{{ $admin->count() }} admin terdaftar</p>
        </div>
        <span class="badge badge-success">ADMIN</span>
    </div>
    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 3rem; text-align: center;">#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($admin as $i => $a)
                <tr>
                    <td style="text-align: center; color: var(--text-muted); font-size: .8125rem; font-weight: 600;">{{ $i + 1 }}</td>
                    <td>
                        <div style="display: flex; align-items: center; gap: .625rem;">
                            <div style="width: 34px; height: 34px; border-radius: 50%; background: #DCFCE7; color: #166534; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: .75rem; flex-shrink: 0;">
                                {{ strtoupper(substr($a->name, 0, 2)) }}
                            </div>
                            <div>
                                <div style="font-weight: 700; color: var(--navy);">{{ $a->name }}</div>
                                @if($a->id === auth()->id())
                                <div style="font-size: .7rem; color: var(--teal); font-weight: 700;">Anda</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td style="color: var(--text-muted);">{{ $a->email ?? '—' }}</td>
                    <td style="text-align: center;">
                        <div style="display: inline-flex; gap: .375rem;">
                            <a href="/admin/siswa/{{ $a->id }}/edit" class="btn btn-outline" style="padding: .375rem .75rem; font-size: .8125rem; height: auto;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                </svg>
                                Edit
                            </a>
                            @if($a->id !== auth()->id())
                            <form method="POST" action="/admin/siswa/{{ $a->id }}" onsubmit="return confirmDelete('{{ $a->name }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: .375rem .75rem; font-size: .8125rem; height: auto;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="3 6 5 6 21 6" />
                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                        <path d="M10 11v6" />
                                        <path d="M14 11v6" />
                                        <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2" />
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                            @else
                            <button class="btn btn-outline" style="padding: .375rem .75rem; font-size: .8125rem; height: auto; opacity: .4;" disabled title="Tidak bisa hapus diri sendiri">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="3 6 5 6 21 6" />
                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                </svg>
                                Hapus
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 2.5rem 1rem; color: var(--text-muted);">
                        <div style="font-weight: 700; color: var(--text);">Belum ada admin lain</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════
     ADD MODAL
══════════════════════════════════════════════════════ --}}
<div id="add-modal" style="display: none; position: fixed; inset: 0; z-index: 300; align-items: center; justify-content: center; padding: 1rem;">
    <div onclick="closeAddModal()" style="position: absolute; inset: 0; background: rgba(0,0,0,.5); backdrop-filter: blur(2px);"></div>
    <div style="position: relative; width: 100%; max-width: 480px; background: var(--surface); border-radius: 16px; overflow: hidden; box-shadow: var(--shadow-md); max-height: 90vh; display: flex; flex-direction: column;">

        {{-- Modal header --}}
        <div style="padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; flex-shrink: 0;">
            <h3 style="color: var(--navy);">Tambah Pengguna</h3>
            <button onclick="closeAddModal()" style="background: none; border: none; cursor: pointer; color: var(--text-muted); padding: .25rem;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>

        {{-- Modal body --}}
        <div style="padding: 1.25rem 1.5rem; overflow-y: auto;">
            <form method="POST" action="/admin/siswa" id="add-form">
                @csrf

                {{-- Role toggle --}}
                <div class="form-group">
                    <label class="form-label">Role</label>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: .5rem;">
                        <label style="display: flex; align-items: center; gap: .5rem; padding: .75rem 1rem; border: 2px solid var(--border); border-radius: var(--radius-sm); cursor: pointer; transition: border-color .15s;" id="label-siswa">
                            <input type="radio" name="role" value="SISWA" checked onchange="switchRole('SISWA')" style="accent-color: var(--teal);">
                            <span style="font-weight: 700; font-size: .9rem;">Siswa</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: .5rem; padding: .75rem 1rem; border: 2px solid var(--border); border-radius: var(--radius-sm); cursor: pointer; transition: border-color .15s;" id="label-admin">
                            <input type="radio" name="role" value="ADMIN" onchange="switchRole('ADMIN')" style="accent-color: var(--teal);">
                            <span style="font-weight: 700; font-size: .9rem;">Admin</span>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="add-name">Nama Lengkap</label>
                    <input class="form-input" type="text" id="add-name" name="name" placeholder="Nama lengkap" required>
                </div>
                {{-- SISWA-only fields --}}
                <div id="siswa-fields">
                    <div class="form-group">
                        <label class="form-label" for="add-nis">NIS</label>
                        <input class="form-input" type="text" id="add-nis" name="nis" placeholder="Nomor Induk Siswa" inputmode="numeric">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="add-tgl">Tanggal Lahir</label>
                        <input class="form-input" type="date" id="add-tgl" name="tanggal_lahir" max="{{ now()->toDateString() }}">
                    </div>

                    {{-- TAMBAHAN: Field Nomor Orang Tua --}}
                    <div class="form-group">
                        <label class="form-label" for="add-no_ortu">Nomor Orang Tua</label>
                        <input class="form-input" type="tel" id="add-no_ortu" name="no_ortu" placeholder="62816xxxxxxxx" oninput="formatPhone(this)">
                        <span style="font-size: .75rem; color: var(--text-muted); margin-top: .25rem; display: block;">Format 08xx akan otomatis diubah ke 628xx.</span>
                    </div>
                </div>

                {{-- ADMIN-only fields --}}
                <div id="admin-fields" style="display: none;">
                    <div class="form-group">
                        <label class="form-label" for="add-email">Email</label>
                        <input class="form-input" type="email" id="add-email" name="email" placeholder="admin@sekolah.id">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="add-password">Password</label>
                    <input class="form-input" type="password" id="add-password" name="password" placeholder="Min. 8 karakter" minlength="8" required>
                </div>

                {{-- Validation errors --}}
                @if($errors->any())
                <div class="alert alert-error" style="margin-bottom: 1rem;">
                    <div>
                        @foreach($errors->all() as $e)
                        <div>{{ $e }}</div>
                        @endforeach
                    </div>
                </div>
                @endif

                <div style="display: flex; gap: .75rem; margin-top: .5rem;">
                    <button type="button" onclick="closeAddModal()" class="btn btn-outline" style="flex: 1; height: 44px;">Batal</button>
                    <button type="submit" class="btn btn-primary" style="flex: 2; height: 44px;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    @if($errors->any())
    document.addEventListener('DOMContentLoaded', () => openAddModal());
    @if(old('role') === 'ADMIN')
    document.addEventListener('DOMContentLoaded', () => switchRole('ADMIN'));
    @endif
    @endif

    function openAddModal() {
        const modal = document.getElementById('add-modal');
        modal.style.display = 'flex';
    }

    function closeAddModal() {
        document.getElementById('add-modal').style.display = 'none';
    }

    function switchRole(role) {
        const siswaFields = document.getElementById('siswa-fields');
        const adminFields = document.getElementById('admin-fields');
        const labelSiswa = document.getElementById('label-siswa');
        const labelAdmin = document.getElementById('label-admin');
        const nisInput = document.getElementById('add-nis');
        const tglInput = document.getElementById('add-tgl');
        const emailInput = document.getElementById('add-email');

        if (role === 'SISWA') {
            siswaFields.style.display = 'block';
            adminFields.style.display = 'none';
            nisInput.required = true;
            tglInput.required = true;
            emailInput.required = false;
            labelSiswa.style.borderColor = 'var(--teal)';
            labelAdmin.style.borderColor = 'var(--border)';
        } else {
            siswaFields.style.display = 'none';
            adminFields.style.display = 'block';
            nisInput.required = false;
            tglInput.required = false;
            emailInput.required = true;
            labelSiswa.style.borderColor = 'var(--border)';
            labelAdmin.style.borderColor = 'var(--teal)';
        }
    }

    // Init on load
    switchRole('SISWA');

    function formatPhone(input) {
        let val = input.value.replace(/\D/g, '');

        if (val.startsWith('0')) {
            val = '62' + val.substring(1);
        }

        input.value = val;
    }

    function confirmDelete(name) {
        return confirm(`Hapus "${name}"? Tindakan ini tidak bisa dibatalkan.`);
    }
</script>
@endpush

@endsection