@extends('base.layout')
@section('layout', 'mobile')
@section('page-title', 'Dashboard Siswa')

@section('content')
<h2>Dashboard Siswa</h2>

@if(session('success'))
<p>{{ session('success') }}</p>
@endif

@if(session('error'))
<p>{{ session('error') }}</p>
@endif

@if(auth()->user()->role === 'SISWA')
<video id="video" width="300" autoplay></video>
<canvas id="canvas" style="display:none;"></canvas>

<form method="POST" action="/absen/masuk" id="form-masuk">
    @csrf
    <input type="hidden" name="image" id="image-masuk">
    <input type="hidden" name="lat" id="lat-masuk">
    <input type="hidden" name="lng" id="lng-masuk">
    <button type="button" onclick="captureAndSubmit('masuk')">Absen Masuk</button>
</form>

<form method="POST" action="/absen/pulang" id="form-pulang">
    @csrf
    <input type="hidden" name="image" id="image-pulang"> {{-- add this --}}
    <button type="button"
        {{ !$presensi || !$presensi->jam_masuk || $presensi->jam_pulang ? 'disabled' : '' }}
        onclick="captureAndSubmit('pulang')">
        Absen Pulang
    </button>
</form>

@endif

<script>
    navigator.mediaDevices.getUserMedia({
            video: true
        })
        .then(stream => {
            document.getElementById('video').srcObject = stream;
        });

    function captureAndSubmit(type) {
        let canvas = document.getElementById('canvas');
        let video = document.getElementById('video');

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;

        let ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0);

        let image = canvas.toDataURL('image/png');


        if (type === 'masuk') {
            document.getElementById('image-masuk').value = image;
        } else if (type === 'pulang') {
            document.getElementById('image-pulang').value = image; 
        }

        navigator.geolocation.getCurrentPosition(position => {
            if (type === 'masuk') {
                document.getElementById('lat-masuk').value = position.coords.latitude;
                document.getElementById('lng-masuk').value = position.coords.longitude;
            }

            document.getElementById('form-' + type).submit();

        }, error => {
            // Submit without location if user denies geolocation
            document.getElementById('form-' + type).submit();
        });
    }
</script>
@endsection