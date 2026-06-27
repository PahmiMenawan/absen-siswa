@extends('base.layout')
@section('page-title', 'Data Presensi')

@section('content')

<div class="card" style="padding: 0; overflow: hidden;">

    {{-- Card Header --}}
    <div style="padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
        <div>
            <h2 style="color: var(--navy); margin-bottom: .125rem;">Data Presensi</h2>
            <p style="font-size: .8125rem; margin: 0;">{{ $data->count() }} catatan ditemukan</p>
        </div>
        <div style="display: flex; align-items: center; gap: .5rem;">
            <span style="font-size: .8125rem; color: var(--text-muted); font-weight: 600;">
                {{ now()->translatedFormat('l, d F Y') }}
            </span>
        </div>
    </div>

    {{-- Table wrapper (horizontal scroll on small screens) --}}
    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 3rem; text-align: center;">#</th>
                    <th>Nama Siswa</th>
                    <th>Tanggal</th>
                    <th>Jam Masuk</th>
                    <th>Status</th>
                    <th style="text-align: center;">Foto</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $i => $d)
                <tr>
                    {{-- Row number --}}
                    <td style="text-align: center; color: var(--text-muted); font-size: .8125rem; font-weight: 600;">
                        {{ $i + 1 }}
                    </td>

                    {{-- Name with avatar initial --}}
                    <td>
                        <div style="display: flex; align-items: center; gap: .625rem;">
                            <div style="
                                width: 34px; height: 34px; border-radius: 50%;
                                background: #EEF2FF; color: #4338CA;
                                display: flex; align-items: center; justify-content: center;
                                font-weight: 800; font-size: .75rem; flex-shrink: 0;
                            ">
                                {{ strtoupper(substr($d->user->name, 0, 2)) }}
                            </div>
                            <span style="font-weight: 700; color: var(--navy);">{{ $d->user->name }}</span>
                        </div>
                    </td>

                    {{-- Date: Senin, 23 Juni 2025 --}}
                    <td style="white-space: nowrap;">
                        <div style="font-weight: 600; color: var(--text);">
                            {{ \Carbon\Carbon::parse($d->tanggal)->translatedFormat('l') }}
                        </div>
                        <div style="font-size: .8125rem; color: var(--text-muted);">
                            {{ \Carbon\Carbon::parse($d->tanggal)->translatedFormat('d F Y') }}
                        </div>
                    </td>

                    {{-- Time: 07:30 with "pagi/siang" label --}}
                    <td style="white-space: nowrap;">
                        @if($d->jam_masuk)
                            @php
                                $jam = \Carbon\Carbon::parse($d->jam_masuk);
                                $h = $jam->hour;
                                $label = $h < 11 ? 'Pagi' : ($h < 15 ? 'Siang' : 'Sore');
                                $labelColor = $h < 11 ? '#166534' : ($h < 15 ? '#92400E' : '#7C3AED');
                                $labelBg = $h < 11 ? '#DCFCE7' : ($h < 15 ? '#FEF3C7' : '#EDE9FE');
                            @endphp
                            <div style="font-weight: 700; font-size: 1rem; color: var(--navy); font-family: 'Inter', monospace; letter-spacing: .02em;">
                                {{ $jam->format('H:i') }}
                            </div>
                            <div style="margin-top: 2px;">
                                <span style="font-size: .7rem; font-weight: 700; padding: .15rem .5rem; border-radius: 99px; background: {{ $labelBg }}; color: {{ $labelColor }};">
                                    {{ $label }}
                                </span>
                            </div>
                        @else
                            <span style="color: var(--text-muted); font-size: .875rem;">—</span>
                        @endif
                    </td>

                    {{-- Status badge --}}
                    <td>
                        @if($d->jam_masuk)
                            @php
                                $batas = \Carbon\Carbon::parse($d->tanggal)->setTimeFromTimeString(config('presensi.batas_masuk', '07:30'));
                                $masuk = \Carbon\Carbon::parse($d->jam_masuk);
                                $terlambat = $masuk->gt($batas);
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

                    {{-- Photo thumbnail with lightbox --}}
                    <td style="text-align: center;">
                        @if($d->foto_masuk)
                            <a href="{{ asset('storage/' . $d->foto_masuk) }}" target="_blank"
                               style="display: inline-block; border-radius: 8px; overflow: hidden; border: 2px solid var(--border); transition: border-color .15s;"
                               onmouseover="this.style.borderColor='var(--teal)'"
                               onmouseout="this.style.borderColor='var(--border)'">
                                <img src="{{ asset('storage/' . $d->foto_masuk) }}"
                                     width="64" height="64"
                                     style="object-fit: cover; display: block;"
                                     alt="Foto {{ $d->user->name }}">
                            </a>
                        @else
                            <div style="
                                width: 64px; height: 64px; border-radius: 8px;
                                background: var(--bg); border: 2px dashed var(--border);
                                display: inline-flex; align-items: center; justify-content: center;
                                color: var(--text-muted);
                            ">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 3rem 1rem; color: var(--text-muted);">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto .75rem; display: block; opacity: .4;"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        <div style="font-weight: 700; font-size: .9375rem; color: var(--text);">Belum ada data presensi</div>
                        <div style="font-size: .875rem; margin-top: .25rem;">Data akan muncul setelah siswa melakukan absen.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection