@extends('base.layout')
@section('page-title', 'Dashboard')

@section('content')

{{-- ── Greeting ──────────────────────────────────────── --}}
<div style="margin-bottom: 1.5rem;">
    <h2 style="color: var(--navy); font-size: 1.125rem; margin-bottom: .125rem;">
        Halo, {{ auth()->user()->name }} 👋
    </h2>
    <p style="font-size: .875rem; margin: 0;">{{ now()->translatedFormat('l, d F Y') }}</p>
</div>

{{-- ── Stat cards ────────────────────────────────────── --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">

    {{-- Total Siswa --}}
    <div class="card" style="display: flex; align-items: center; gap: .875rem;">
        <div style="width: 42px; height: 42px; border-radius: 10px; background: #EEF2FF; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4338CA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" /><circle cx="9" cy="7" r="4" />
                <path d="M23 21v-2a4 4 0 0 0-3-3.87" /><path d="M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>
        </div>
        <div>
            <div style="font-size: 1.5rem; font-weight: 800; color: var(--navy); line-height: 1;">{{ $totalSiswa }}</div>
            <div style="font-size: .8125rem; color: var(--text-muted); font-weight: 600;">Total Siswa</div>
        </div>
    </div>

    {{-- Hadir hari ini --}}
    <div class="card" style="display: flex; align-items: center; gap: .875rem;">
        <div style="width: 42px; height: 42px; border-radius: 10px; background: #DCFCE7; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#166534" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 6L9 17l-5-5"/>
            </svg>
        </div>
        <div>
            <div style="font-size: 1.5rem; font-weight: 800; color: var(--navy); line-height: 1;">{{ $hadirHariIni }}</div>
            <div style="font-size: .8125rem; color: var(--text-muted); font-weight: 600;">Hadir Hari Ini</div>
        </div>
    </div>

    {{-- Terlambat hari ini --}}
    <div class="card" style="display: flex; align-items: center; gap: .875rem;">
        <div style="width: 42px; height: 42px; border-radius: 10px; background: #FEF3C7; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#92400E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
            </svg>
        </div>
        <div>
            <div style="font-size: 1.5rem; font-weight: 800; color: var(--navy); line-height: 1;">{{ $terlambatHariIni }}</div>
            <div style="font-size: .8125rem; color: var(--text-muted); font-weight: 600;">Terlambat</div>
        </div>
    </div>

    {{-- Belum absen hari ini --}}
    <div class="card" style="display: flex; align-items: center; gap: .875rem;">
        <div style="width: 42px; height: 42px; border-radius: 10px; background: #FEE2E2; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="8" y1="12" x2="16" y2="12"/>
            </svg>
        </div>
        <div>
            <div style="font-size: 1.5rem; font-weight: 800; color: var(--navy); line-height: 1;">{{ $belumAbsenHariIni }}</div>
            <div style="font-size: .8125rem; color: var(--text-muted); font-weight: 600;">Belum Absen</div>
        </div>
    </div>

</div>

{{-- ── Tingkat kehadiran hari ini (progress bar) ────────── --}}
<div class="card" style="margin-bottom: 1.5rem;">
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: .625rem;">
        <h3 style="color: var(--navy);">Tingkat Kehadiran Hari Ini</h3>
        <span style="font-weight: 800; font-size: 1.0625rem; color: var(--teal-dark);">{{ $persentaseKehadiran }}%</span>
    </div>
    <div style="width: 100%; height: 10px; background: var(--bg); border-radius: 99px; overflow: hidden;">
        <div style="width: {{ $persentaseKehadiran }}%; height: 100%; background: linear-gradient(90deg, var(--teal), var(--teal-dark)); border-radius: 99px;"></div>
    </div>
    <p style="margin-top: .5rem; font-size: .8125rem;">
        {{ $hadirHariIni + $terlambatHariIni }} dari {{ $totalSiswa }} siswa sudah absen hari ini.
    </p>
</div>

{{-- ── Presensi terbaru ──────────────────────────────── --}}
<div class="card" style="padding: 0; overflow: hidden;">
    <div style="padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
        <div>
            <h2 style="color: var(--navy); font-size: 1rem; margin-bottom: .125rem;">Presensi Terbaru</h2>
            <p style="font-size: .8125rem; margin: 0;">Aktivitas absen masuk terakhir</p>
        </div>
        <a href="/admin/presensi" class="btn btn-outline" style="padding: .5rem 1rem; font-size: .8125rem; height: auto;">Lihat Semua</a>
    </div>

    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Siswa</th>
                    <th>Tanggal</th>
                    <th>Jam Masuk</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($presensiTerbaru as $d)
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: .625rem;">
                            <div style="width: 30px; height: 30px; border-radius: 50%; background: #EEF2FF; color: #4338CA; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: .6875rem; flex-shrink: 0;">
                                {{ strtoupper(substr($d->user->name, 0, 2)) }}
                            </div>
                            <span style="font-weight: 700; color: var(--navy); font-size: .875rem;">{{ $d->user->name }}</span>
                        </div>
                    </td>
                    <td style="white-space: nowrap; font-size: .8125rem; color: var(--text-muted);">
                        {{ \Carbon\Carbon::parse($d->tanggal)->translatedFormat('d M Y') }}
                    </td>
                    <td style="white-space: nowrap;">
                        @if($d->jam_masuk)
                            <span style="font-weight: 700; font-family: 'Inter', monospace; color: var(--navy);">
                                {{ \Carbon\Carbon::parse($d->jam_masuk)->format('H:i') }}
                            </span>
                        @else
                            <span style="color: var(--text-muted);">—</span>
                        @endif
                    </td>
                    <td>
                        @if($d->jam_masuk)
                            @php
                                $batas = \Carbon\Carbon::parse($d->tanggal)->setTimeFromTimeString(config('presensi.batas_masuk', '07:30'));
                                $terlambat = \Carbon\Carbon::parse($d->jam_masuk)->gt($batas);
                            @endphp
                            @if($terlambat)
                                <span class="badge badge-warning">Terlambat</span>
                            @else
                                <span class="badge badge-success">Tepat Waktu</span>
                            @endif
                        @else
                            <span class="badge badge-neutral">Tidak Hadir</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 2.5rem 1rem; color: var(--text-muted);">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto .625rem; display: block; opacity: .35;"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        <div style="font-weight: 700; color: var(--text);">Belum ada aktivitas presensi</div>
                        <div style="font-size: .875rem;">Data akan muncul setelah siswa melakukan absen.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection