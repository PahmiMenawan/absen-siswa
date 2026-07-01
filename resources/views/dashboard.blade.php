@extends('base.layout')
@section('layout', 'mobile')
@section('page-title', 'Dashboard')

@section('content')

@php
    $batasMasuk  = \Carbon\Carbon::today()->setTimeFromTimeString(config('presensi.batas_masuk', '07:30'));
    $jamBuka     = \Carbon\Carbon::today()->setTimeFromTimeString(config('presensi.jam_buka',    '06:00'));
    $jamTutup    = \Carbon\Carbon::today()->setTimeFromTimeString(config('presensi.jam_tutup',   '09:00'));
    $hariAktif   = config('presensi.hari_aktif', [1,2,3,4,5]);
    $now         = \Carbon\Carbon::now();
    $isHariAktif = in_array($now->dayOfWeekIso, $hariAktif);
    $isOpen      = $now->between($jamBuka, $jamTutup);
    $sudahAbsen  = $presensi && $presensi->jam_masuk;
@endphp

{{-- ── Greeting card ─────────────────────────────────── --}}
<div class="card" style="background: linear-gradient(135deg, var(--navy) 0%, #243659 100%); color: #fff; margin-bottom: 1rem; display: flex; align-items: center; gap: 1rem;">
    <div style="flex: 1;">
        <p style="color: rgba(255,255,255,.55); font-size: .8125rem; margin: 0 0 .2rem;">Selamat datang,</p>
        <h2 style="color: #fff; font-size: 1.1875rem;">{{ auth()->user()->name }}</h2>
        <p style="color: rgba(255,255,255,.55); font-size: .8125rem; margin: .25rem 0 0;">
            {{ $now->translatedFormat('l, d F Y') }}
        </p>
    </div>
    <div style="background: rgba(255,255,255,.1); border-radius: 50%; width: 52px; height: 52px; display: flex; align-items: center; justify-content: center; font-size: 1.375rem; font-weight: 800; color: var(--teal); flex-shrink: 0;">
        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
    </div>
</div>

{{-- ── Today's status strip ──────────────────────────── --}}
<div class="card" style="margin-bottom: 1rem; padding: .875rem 1.125rem;">
    <div style="display: flex; align-items: center; justify-content: space-between;">
        <span style="font-size: .875rem; font-weight: 700; color: var(--navy);">Status Hari Ini</span>
        @if($sudahAbsen)
            @php $terlambat = \Carbon\Carbon::parse($presensi->jam_masuk)->gt($batasMasuk); @endphp
            <span class="badge {{ $terlambat ? 'badge-warning' : 'badge-success' }}">
                {{ $terlambat ? '⚠ Terlambat' : '✓ Tepat Waktu' }}
            </span>
        @elseif(!$isHariAktif)
            <span class="badge badge-neutral">Hari Libur</span>
        @else
            <span class="badge badge-neutral">Belum Absen</span>
        @endif
    </div>
    @if($sudahAbsen)
    <div style="display: flex; gap: 1.5rem; margin-top: .75rem;">
        <div>
            <p style="font-size: .75rem; margin: 0;">Jam Masuk</p>
            <div style="font-size: 1.25rem; font-weight: 800; color: var(--navy); font-family: 'Inter', monospace;">
                {{ \Carbon\Carbon::parse($presensi->jam_masuk)->format('H:i') }}
            </div>
        </div>
        <div style="width: 1px; background: var(--border);"></div>
        <div>
            <p style="font-size: .75rem; margin: 0;">Batas Masuk</p>
            <div style="font-size: 1.25rem; font-weight: 800; color: var(--text-muted); font-family: 'Inter', monospace;">
                {{ config('presensi.batas_masuk', '07:30') }}
            </div>
        </div>
    </div>
    @endif
</div>

@if(auth()->user()->role === 'SISWA')

{{-- ── Camera card ────────────────────────────────────── --}}
@if(!$sudahAbsen && $isHariAktif)
<div class="card" style="padding: 0; overflow: hidden; margin-bottom: 1rem;">

    <div style="padding: .875rem 1.125rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: .625rem;">
        <div style="width: 8px; height: 8px; border-radius: 50%; background: var(--danger); animation: pulse 1.5s infinite;"></div>
        <span style="font-size: .875rem; font-weight: 700; color: var(--navy);">Kamera</span>
        <span style="font-size: .75rem; color: var(--text-muted); margin-left: auto;">Pastikan wajah terlihat jelas</span>
    </div>

    <div style="position: relative; background: #0a0a0a; aspect-ratio: 4/3; width: 100%;">
        <video id="video" autoplay playsinline style="width: 100%; height: 100%; object-fit: cover; display: block;"></video>
        <canvas id="canvas" style="display: none;"></canvas>

        {{-- Corner guides --}}
        <div style="position: absolute; inset: 16px; pointer-events: none;">
            <div style="position: absolute; top: 0; left: 0; width: 28px; height: 28px; border-top: 3px solid var(--teal); border-left: 3px solid var(--teal); border-radius: 3px 0 0 0;"></div>
            <div style="position: absolute; top: 0; right: 0; width: 28px; height: 28px; border-top: 3px solid var(--teal); border-right: 3px solid var(--teal); border-radius: 0 3px 0 0;"></div>
            <div style="position: absolute; bottom: 0; left: 0; width: 28px; height: 28px; border-bottom: 3px solid var(--teal); border-left: 3px solid var(--teal); border-radius: 0 0 0 3px;"></div>
            <div style="position: absolute; bottom: 0; right: 0; width: 28px; height: 28px; border-bottom: 3px solid var(--teal); border-right: 3px solid var(--teal); border-radius: 0 0 3px 0;"></div>
        </div>

        <div id="camera-error" style="display: none; position: absolute; inset: 0; background: #111; flex-direction: column; align-items: center; justify-content: center; gap: .5rem;">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="1.5"><path d="M23 7l-7 5 7 5V7z"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/><line x1="1" y1="1" x2="23" y2="23" stroke="#ef4444"/></svg>
            <span style="color: #ef4444; font-size: .875rem; font-weight: 700;">Kamera tidak dapat diakses</span>
            <span style="color: rgba(255,255,255,.4); font-size: .75rem;">Izinkan akses kamera di browser</span>
        </div>
    </div>

    <div style="padding: 1rem 1.125rem;">
        <button type="button" onclick="openVerifyModal()" id="btn-absen"
            class="btn btn-primary btn-full" style="height: 52px; font-size: 1rem; gap: .625rem;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/>
            </svg>
            Absen Masuk
        </button>
        @if(!$isOpen)
        <p style="text-align: center; font-size: .8125rem; margin: .625rem 0 0; color: var(--text-muted);">
            Absen dibuka pukul {{ config('presensi.jam_buka') }} – {{ config('presensi.jam_tutup') }}
        </p>
        @endif
    </div>
</div>

{{-- ── Birthdate verification modal ─────────────────── --}}
<div id="verify-modal" style="display: none; position: fixed; inset: 0; z-index: 300; align-items: flex-end; justify-content: center;">
    {{-- Backdrop --}}
    <div onclick="closeVerifyModal()" style="position: absolute; inset: 0; background: rgba(0,0,0,.5); backdrop-filter: blur(2px);"></div>

    {{-- Sheet --}}
    <div style="position: relative; width: 100%; max-width: 480px; background: var(--surface); border-radius: 20px 20px 0 0; padding: 1.5rem 1.25rem calc(1.5rem + env(safe-area-inset-bottom, 0px)); z-index: 1; transform: translateY(100%); transition: transform .3s cubic-bezier(.32,.72,0,1);" id="verify-sheet">

        {{-- Handle --}}
        <div style="width: 40px; height: 4px; border-radius: 2px; background: var(--border); margin: 0 auto 1.25rem;"></div>

        <h3 style="color: var(--navy); margin-bottom: .25rem;">Verifikasi Identitas</h3>
        <p style="font-size: .875rem; margin-bottom: 1.25rem;">Masukkan tanggal lahir kamu untuk mengkonfirmasi absen.</p>

        {{-- Preview snapshot --}}
        <div style="border-radius: var(--radius-sm); overflow: hidden; margin-bottom: 1.25rem; border: 2px solid var(--border); aspect-ratio: 4/3; background: #0a0a0a;">
            <img id="snapshot-preview" src="" alt="Foto absen" style="width: 100%; height: 100%; object-fit: cover; display: block;">
        </div>

        <form method="POST" action="/absen/masuk" id="form-masuk">
            @csrf
            <input type="hidden" name="image" id="image-masuk">

            <div class="form-group">
                <label class="form-label" for="tanggal_lahir">Tanggal Lahir</label>
                <input class="form-input" type="date" id="tanggal_lahir" name="tanggal_lahir" required
                    max="{{ now()->toDateString() }}">
            </div>

            <div style="display: flex; gap: .75rem; margin-top: .25rem;">
                <button type="button" onclick="closeVerifyModal()" class="btn btn-outline" style="flex: 1; height: 48px;">
                    Batal
                </button>
                <button type="submit" id="btn-submit" class="btn btn-primary" style="flex: 2; height: 48px; font-size: .9375rem;">
                    Konfirmasi Absen
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Hidden form for the actual submit (image captured before modal opens) --}}

@elseif($sudahAbsen)
<div class="card" style="text-align: center; padding: 2rem 1.25rem; margin-bottom: 1rem;">
    <div style="width: 64px; height: 64px; border-radius: 50%; background: #DCFCE7; display: flex; align-items: center; justify-content: center; margin: 0 auto .875rem;">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#166534" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
    </div>
    <h3 style="color: var(--navy); margin-bottom: .25rem;">Absen Berhasil!</h3>
    <p style="font-size: .875rem; margin: 0;">Kamu sudah absen masuk hari ini pukul <strong style="color: var(--navy);">{{ \Carbon\Carbon::parse($presensi->jam_masuk)->format('H:i') }}</strong></p>
</div>

@else
<div class="card" style="text-align: center; padding: 2rem 1.25rem; margin-bottom: 1rem;">
    <div style="font-size: 2.5rem; margin-bottom: .5rem;">🎉</div>
    <h3 style="color: var(--navy); margin-bottom: .25rem;">Hari Libur</h3>
    <p style="font-size: .875rem; margin: 0;">Tidak ada presensi hari ini. Selamat istirahat!</p>
</div>
@endif

@endif {{-- end SISWA --}}

@push('styles')
<style>
    @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .3; } }
    @keyframes spin  { to { transform: rotate(360deg); } }
</style>
@endpush

@push('scripts')
<script>
    navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } })
        .then(stream => { document.getElementById('video').srcObject = stream; })
        .catch(() => {
            const err = document.getElementById('camera-error');
            if (err) err.style.display = 'flex';
        });

    function openVerifyModal() {
        // Take snapshot first
        const canvas  = document.getElementById('canvas');
        const video   = document.getElementById('video');
        canvas.width  = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0);
        const imageData = canvas.toDataURL('image/jpeg', 0.85);

        document.getElementById('image-masuk').value  = imageData;
        document.getElementById('snapshot-preview').src = imageData;

        // Show modal
        const modal = document.getElementById('verify-modal');
        modal.style.display = 'flex';
        // Trigger slide-up after paint
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                document.getElementById('verify-sheet').style.transform = 'translateY(0)';
            });
        });
    }

    function closeVerifyModal() {
        document.getElementById('verify-sheet').style.transform = 'translateY(100%)';
        setTimeout(() => {
            document.getElementById('verify-modal').style.display = 'none';
            document.getElementById('tanggal_lahir').value = '';
        }, 300);
    }

    // Prevent double-submit
    document.getElementById('form-masuk')?.addEventListener('submit', function () {
        const btn = document.getElementById('btn-submit');
        btn.disabled = true;
        btn.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="animation: spin .7s linear infinite"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-.18-4.5"/></svg> Memproses...`;
    });
</script>
@endpush

@endsection