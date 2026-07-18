<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        * { box-sizing: border-box; font-family: 'Helvetica', Arial, sans-serif; }
        body { padding: 20px; color: #1E293B; }

        .header { margin-bottom: 20px; border-bottom: 2px solid #1B2A4A; padding-bottom: 12px; }
        .header h1 { font-size: 18px; color: #1B2A4A; margin: 0 0 4px; }
        .header p { font-size: 11px; color: #64748B; margin: 0; }

        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        th {
            background: #1B2A4A; color: #fff; text-align: left;
            padding: 6px 8px; font-size: 9px; text-transform: uppercase;
        }
        td { padding: 6px 8px; border-bottom: 1px solid #E2E8F0; }
        tr:nth-child(even) td { background: #F7F9FC; }

        .badge { padding: 2px 8px; border-radius: 10px; font-size: 9px; font-weight: bold; }
        .badge-hadir { background: #DCFCE7; color: #166534; }
        .badge-terlambat { background: #FEF3C7; color: #92400E; }
        .badge-alpa { background: #E2E8F0; color: #64748B; }

        .footer { margin-top: 24px; font-size: 9px; color: #94A3B8; text-align: right; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Laporan Absensi Siswa</h1>
        <p>Periode: {{ $periode }} &nbsp;•&nbsp; Dicetak: {{ now()->translatedFormat('d F Y H:i') }} &nbsp;•&nbsp; Total: {{ $data->count() }} data</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>Nama Siswa</th>
                <th>NIS</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $i => $d)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $d->user->name }}</td>
                <td>{{ $d->user->nis ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($d->tanggal)->translatedFormat('d F Y') }}</td>
                <td>{{ $d->jam_masuk ? \Carbon\Carbon::parse($d->jam_masuk)->format('H:i') : '-' }}</td>
                <td>
                    @php
                        $cls = match($d->status_label) {
                            'Hadir' => 'badge-hadir',
                            'Terlambat' => 'badge-terlambat',
                            default => 'badge-alpa',
                        };
                    @endphp
                    <span class="badge {{ $cls }}">{{ $d->status_label }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; padding: 20px; color: #94A3B8;">Tidak ada data untuk filter ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Presensi Sekolah — Laporan digenerate otomatis</div>

</body>
</html>