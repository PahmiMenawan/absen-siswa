async function ensureCameraPermission() {
    const Camera = window.Capacitor.Plugins.Camera;
    const status = await Camera.checkPermissions();
    if (status.camera === "granted") return true;

    if (status.camera === "denied") {
        showCameraError(
            "Akses kamera diblokir. Buka Pengaturan > Aplikasi > Izinkan Kamera.",
        );
        return false;
    }

    const result = await Camera.requestPermissions({ permissions: ["camera"] });
    if (result.camera !== "granted") {
        showCameraError("Izin kamera diperlukan untuk absen.");
        return false;
    }
    return true;
}

function isNativeCapacitor() {
    return typeof window !== "undefined" && 
           window.Capacitor != null && 
           window.Capacitor.Plugins != null;
}

function showCameraError(message) {
    const errorBox = document.getElementById("camera-error");
    if (!errorBox) return;

    errorBox.style.display = "flex";
    const label = errorBox.querySelector("span:last-of-type");
    if (label) {
        label.textContent = message;
    }
}

function setBusyState(isBusy) {
    const btn = document.getElementById("btn-absen");
    if (!btn) return;

    btn.disabled = isBusy;
    if (isBusy) {
        btn.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="animation: spin .7s linear infinite"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-.18-4.5"/></svg> Memproses...`;
    } else {
        btn.innerHTML = `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" /><circle cx="12" cy="13" r="4" /></svg> Absen Masuk`;
    }
}

function initAttendanceCamera() {
    const video = document.getElementById("video");
    const form = document.getElementById("form-masuk");

    if (!video || !form) return;

    if (isNativeCapacitor()) {
        const container = document.getElementById("camera-container");
        if (container) container.style.display = "none";
        return;
    }

    if (!navigator.mediaDevices?.getUserMedia) {
        const errorBox = document.getElementById("camera-error");
        if (errorBox) {
            errorBox.style.display = "flex";
            errorBox.style.background = "#eff6ff";
            errorBox.querySelector("svg").outerHTML = `<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="1.5"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z" /><circle cx="12" cy="13" r="4" /></svg>`;
            const label = errorBox.querySelector("span:first-of-type");
            if (label) {
                label.textContent = "Kamera Siap";
                label.style.color = "#3b82f6";
            }
            const sub = errorBox.querySelector("span:last-of-type");
            if (sub) sub.textContent = "Silakan klik tombol Absen Masuk untuk mengambil foto.";
        }
        
        const container = document.getElementById("camera-container");
        if (container) container.style.display = "none";
        return;
    }

    navigator.mediaDevices
        .getUserMedia({
            video: { facingMode: "user" },
        })
        .then((stream) => {
            video.srcObject = stream;
        })
        .catch(() => {
            showCameraError("Izinkan akses kamera di browser");
        });
}

window.captureAndSubmit = async function captureAndSubmit() {
    const form = document.getElementById("form-masuk");
    if (!form) return;

    setBusyState(true);

    try {
        if (isNativeCapacitor()) {
            const hasPermission = await ensureCameraPermission();
            if (!hasPermission) {
                setBusyState(false);
                return;
            }

            const Camera = window.Capacitor.Plugins.Camera;
            const photo = await Camera.getPhoto({
                quality: 80,
                resultType: "dataUrl",
                source: "CAMERA",
                direction: "FRONT",
            });

            if (!photo?.dataUrl) {
                throw new Error("Foto tidak tersedia");
            }

            document.getElementById("image-masuk").value = photo.dataUrl;
            form.submit();
            return;
        }
        
        // WEB FALLBACK
        const video = document.getElementById("video");
        
        if (video && video.srcObject) {
            const canvas = document.createElement("canvas");
            canvas.width = video.videoWidth || 480;
            canvas.height = video.videoHeight || 640;
            const ctx = canvas.getContext("2d");
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            
            const dataUrl = canvas.toDataURL("image/jpeg", 0.8);
            document.getElementById("image-masuk").value = dataUrl;
            form.submit();
        } else {
            // HTML5 Native File Input Fallback for Mobile Webviews without getUserMedia
            const fileInput = document.createElement('input');
            fileInput.type = 'file';
            fileInput.accept = 'image/*';
            fileInput.capture = 'user';
            
            fileInput.onchange = (e) => {
                const file = e.target.files[0];
                if (!file) {
                    setBusyState(false);
                    return;
                }
                const reader = new FileReader();
                reader.onload = (event) => {
                    const img = new Image();
                    img.onload = () => {
                        const canvas = document.createElement("canvas");
                        const scale = Math.min(640 / img.width, 640 / img.height, 1);
                        canvas.width = img.width * scale;
                        canvas.height = img.height * scale;
                        const ctx = canvas.getContext("2d");
                        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                        
                        document.getElementById("image-masuk").value = canvas.toDataURL("image/jpeg", 0.8);
                        form.submit();
                    };
                    img.src = event.target.result;
                };
                reader.readAsDataURL(file);
            };
            
            // If they cancel the picker
            window.addEventListener('focus', () => {
                setTimeout(() => {
                    if (!fileInput.value) setBusyState(false);
                }, 1000);
            }, { once: true });
            
            fileInput.click();
        }
        
    } catch (error) {
        console.error(error);
        setBusyState(false);
        showCameraError(error.message || "Gagal mengambil foto");
    }
};

window.initAttendanceCamera = initAttendanceCamera;

document.addEventListener("DOMContentLoaded", () => {
    initAttendanceCamera();
    
    // Pull to refresh
    let touchstartY = 0;
    document.addEventListener('touchstart', e => {
        touchstartY = e.touches[0].clientY;
    }, {passive: true});
    
    document.addEventListener('touchend', e => {
        const touchEndY = e.changedTouches[0].clientY;
        if (window.scrollY === 0 && touchEndY > touchstartY + 150) {
            window.location.reload();
        }
    }, {passive: true});
});
