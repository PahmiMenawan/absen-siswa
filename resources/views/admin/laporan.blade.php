@extends('base.layout')
@section('page-title', 'Laporan Absensi')

@section('content')
<div class="container">

    <!-- Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Laporan Absensi</h1>
            <p class="page-subtitle">Statistik dan rekapitulasi data kehadiran siswa</p>
        </div>
        <div class="page-header-actions">
            {{-- Kedua tombol export ini submit form#filter-form ke route berbeda,
                 jadi filter yang sedang aktif ikut terbawa ke hasil export. --}}
            <button type="submit" form="filter-form" formaction="{{ route('admin.laporan.pdf') }}" formmethod="GET" class="btn btn-danger">
                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                Export PDF
            </button>
            <button type="submit" form="filter-form" formaction="{{ route('admin.laporan.excel') }}" formmethod="GET" class="btn btn-success">
                <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export Excel
            </button>
        </div>
    </div>

    <!-- Card Filter -->
    <div class="card">
        <h2 class="card-title">Filter Laporan</h2>

        <form id="filter-form" action="{{ route('admin.laporan') }}" method="GET">
            <div class="filter-grid">

                <!-- Periode Waktu -->
                <div class="filter-group filter-group-full">
                    <div class="filter-group-heading">
                        <svg class="icon icon-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <h3>Periode Waktu</h3>
                    </div>
                    <div class="filter-subgrid">
                        <div class="form-field">
                            <label>Tanggal Mulai</label>
                            <input type="date" name="start_date" value="{{ $filters['start_date'] ?? now()->startOfMonth()->toDateString() }}">
                        </div>
                        <div class="form-field">
                            <label>Tanggal Akhir</label>
                            <input type="date" name="end_date" value="{{ $filters['end_date'] ?? now()->endOfMonth()->toDateString() }}">
                        </div>
                    </div>
                </div>

                <!-- Status Kehadiran -->
                <div class="filter-group">
                    <div class="filter-group-heading">
                        <svg class="icon icon-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        <h3>Status Kehadiran</h3>
                    </div>
                    {{-- Hanya Hadir/Terlambat/Alpa yang bisa dideteksi otomatis dari jam_masuk.
                         Izin & Sakit butuh kolom status manual di tabel presensi — belum ada. --}}
                    <div class="form-field">
                        <label>Status</label>
                        <select name="status">
                            <option value="" {{ empty($filters['status']) ? 'selected' : '' }}>Semua Status</option>
                            <option value="Hadir" {{ ($filters['status'] ?? '') === 'Hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="Terlambat" {{ ($filters['status'] ?? '') === 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                            <option value="Alpa" {{ ($filters['status'] ?? '') === 'Alpa' ? 'selected' : '' }}>Alpa</option>
                        </select>
                    </div>
                </div>

                <!-- Siswa -->
                <div class="filter-group">
                    <div class="filter-group-heading">
                        <svg class="icon icon-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                        <h3>Siswa</h3>
                    </div>
                    <div class="form-field">
                        <label>Pilih Siswa</label>
                        <select name="siswa_id">
                            <option value="">Semua Siswa</option>
                            @foreach($siswaList as $s)
                                <option value="{{ $s->id }}" {{ (string)($filters['siswa_id'] ?? '') === (string)$s->id ? 'selected' : '' }}>
                                    {{ $s->name }} @if($s->nis)({{ $s->nis }})@endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

            </div>

            <hr class="divider">

            <div class="filter-submit-row">
                <button type="submit" class="btn btn-primary">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Hasil -->
    <div class="card table-card">
        <div class="table-card-header">
            <h2 class="card-title">Hasil ({{ $data->count() }} data)</h2>
        </div>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Siswa</th>
                        <th>NIS</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $d)
                    <tr>
                        <td class="cell-strong">{{ $d->user->name }}</td>
                        <td class="cell-muted">{{ $d->user->nis ?? '-' }}</td>
                        <td class="cell-muted">{{ \Carbon\Carbon::parse($d->tanggal)->translatedFormat('d M Y') }}</td>
                        <td class="cell-muted">{{ $d->jam_masuk ? \Carbon\Carbon::parse($d->jam_masuk)->format('H:i') : '-' }}</td>
                        <td>
                            @php
                                $badgeClass = match($d->status_label) {
                                    'Hadir' => 'badge badge-success',
                                    'Terlambat' => 'badge badge-warning',
                                    default => 'badge badge-neutral',
                                };
                            @endphp
                            <span class="{{ $badgeClass }}">{{ $d->status_label }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="empty-row">Tidak ada data untuk filter ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@push('styles')
<style>
    /* Layout tambahan khusus halaman ini.
       Sesuaikan nama variabel CSS di bawah (--bg-card, --border-color, dst.)
       dengan variabel yang sudah ada di design system kamu jika namanya beda. */
    .page-header {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: flex-start;
        gap: .75rem;
        margin-bottom: 1.25rem;
    }
    .page-title { font-size: 1.375rem; font-weight: 700; margin-bottom: .15rem; }
    .page-subtitle { font-size: .85rem; color: var(--text-muted, #9ca3af); }
    .page-header-actions { display: flex; gap: .6rem; flex-wrap: wrap; }

    .card-title { font-size: 1.05rem; font-weight: 600; margin-bottom: 1.25rem; }

    .filter-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.5rem;
        margin-bottom: 1.25rem;
    }
    .filter-group-full { grid-column: 1 / -1; }
    .filter-subgrid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    .filter-group-heading {
        display: flex;
        align-items: center;
        gap: .5rem;
        margin-bottom: .85rem;
    }
    .filter-group-heading h3 {
        font-size: .8rem;
        font-weight: 600;
        color: var(--accent, #a855f7);
        text-transform: uppercase;
        letter-spacing: .02em;
    }
    .icon { width: 1.1rem; height: 1.1rem; }
    .icon-accent { color: var(--accent, #a855f7); }

    .form-field label {
        display: block;
        font-size: .75rem;
        color: var(--text-muted, #9ca3af);
        margin-bottom: .35rem;
    }
    .form-field input,
    .form-field select {
        width: 100%;
        padding: .5rem .75rem;
        font-size: .875rem;
        border-radius: .375rem;
        color: var(--text-primary, #fff);
        background-color: var(--bg-input, #1a1c23);
        border: 1px solid var(--border-color, #373a4a);
    }
    .form-field select:focus,
    .form-field input:focus {
        outline: none;
        box-shadow: 0 0 0 1px var(--accent, #a855f7);
    }

    .divider { border-color: var(--border-color, #373a4a); margin: 1.25rem 0; }
    .filter-submit-row { display: flex; justify-content: flex-end; }

    .table-card { margin-top: 1.5rem; padding: 0; overflow: hidden; }
    .table-card-header { padding: 1.5rem 1.5rem 1rem; }
    .table-card-header .card-title { margin-bottom: 0; }
    .table-scroll { overflow-x: auto; }

    .cell-strong { font-weight: 500; }
    .cell-muted { color: var(--text-muted, #9ca3af); }
    .empty-row { text-align: center; padding: 2.5rem 1rem; color: var(--text-muted, #6b7280); }

    .badge-success { background-color: rgba(34,197,94,.15); color: #4ade80; }
    .badge-warning { background-color: rgba(234,179,8,.15); color: #facc15; }
    .badge-neutral { background-color: rgba(107,114,128,.15); color: #9ca3af; }

    @media (min-width: 768px) {
        .page-header { flex-direction: row; align-items: center; }
        .filter-grid { grid-template-columns: 1fr 1fr; }
        .filter-subgrid { grid-template-columns: 1fr 1fr; }
    }
    @media (min-width: 1024px) {
        .filter-grid { grid-template-columns: 2fr 1fr 1fr; }
    }
</style>
@endpush
@endsection