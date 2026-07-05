import { Camera, CameraResultType, CameraSource } from '@capacitor/camera';

function isNativeCapacitor() {
    return typeof window !== 'undefined' && window.Capacitor?.isNativePlatform?.();
}

function showCameraError(message) {
    const errorBox = document.getElementById('camera-error');
    if (!errorBox) return;

    errorBox.style.display = 'flex';
    const label = errorBox.querySelector('span:last-of-type');
    if (label) {
        label.textContent = message;
    }
}

function setBusyState(isBusy) {
    const btn = document.getElementById('btn-absen');
    if (!btn) return;

    btn.disabled = isBusy;
    if (isBusy) {
        btn.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="animation: spin .7s linear infinite"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-.18-4.5"/></svg> Memproses...`;
    } else {
        btn.innerHTML = `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" /><circle cx="12" cy="13" r="4" /></svg> Absen Masuk`;
    }
}

function initAttendanceCamera() {
    const video = document.getElementById('video');
    const form = document.getElementById('form-masuk');

    if (!video || !form) return;

    if (isNativeCapacitor()) {
        return;
    }

    if (!navigator.mediaDevices?.getUserMedia) {
        showCameraError('Kamera tidak didukung di browser ini');
        return;
    }

    navigator.mediaDevices.getUserMedia({
        video: { facingMode: 'user' }
    })
        .then((stream) => {
            video.srcObject = stream;
        })
        .catch(() => {
            showCameraError('Izinkan akses kamera di browser');
        });
}

window.captureAndSubmit = async function captureAndSubmit() {
    const form = document.getElementById('form-masuk');
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');

    if (!form) return;

    setBusyState(true);

    try {
        if (isNativeCapacitor()) {
            const photo = await Camera.getPhoto({
                quality: 80,
                resultType: CameraResultType.DataUrl,
                source: CameraSource.Camera,
                direction: 'FRONT'
            });

            if (!photo?.dataUrl) {
                throw new Error('Foto tidak tersedia');
            }

            document.getElementById('image-masuk').value = photo.dataUrl;
            form.submit();
            return;
        }

        if (!video || !canvas) {
            throw new Error('Elemen kamera tidak tersedia');
        }

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        const context = canvas.getContext('2d');
        if (!context) {
            throw new Error('Konteks canvas tidak tersedia');
        }

        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        document.getElementById('image-masuk').value = canvas.toDataURL('image/png');
        form.submit();
    } catch (error) {
        console.error(error);
        setBusyState(false);
        showCameraError('Gagal mengambil foto');
    }
};

window.initAttendanceCamera = initAttendanceCamera;

document.addEventListener('DOMContentLoaded', initAttendanceCamera);
