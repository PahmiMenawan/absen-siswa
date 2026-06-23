<h2>Dashboard Siswa</h2>

@if(session('success'))
<p>{{ session('success') }}</p>
@endif

@if(session('error'))
<p>{{ session('error') }}</p>
@endif
@if(auth()->user()->role === 'siswa')

<video id="video" width="300" autoplay></video>
<canvas id="canvas" style="display:none;"></canvas>
<form method="POST" action="/absen/masuk">
    @csrf
    <input type="hidden" name="image" id="image">
    <input type="hidden" name="lat" id="lat">
    <input type="hidden" name="lng" id="lng">

    <button type="submit">Absen Masuk</button>
</form>
<form method="POST" action="/absen/pulang">
    @csrf
    <input type="hidden" name="image" id="image">
    <input type="hidden" name="lat" id="lat">
    <input type="hidden" name="lng" id="lng">
    <button type="submit" {{ !$presensi || $presensi->jam_pulang ? 'disabled' : '' }}>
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

    function capture() {
        let canvas = document.getElementById('canvas');
        let video = document.getElementById('video');

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;

        let ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0);

        let image = canvas.toDataURL('image/png');
        document.getElementById('image').value = image;

        navigator.geolocation.getCurrentPosition(position => {
            document.getElementById('lat').value = position.coords.latitude;
            document.getElementById('lng').value = position.coords.longitude;

            alert("Foto & lokasi siap!");
        });
    }
</script>