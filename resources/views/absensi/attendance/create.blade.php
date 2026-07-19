<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Clock In — Absensi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --slate: #2d3e50;
            --slate-dark: #1e2a36;
            --accent: #4f8bc9;
            --surface: #ffffff;
            --surface-alt: #f5f7fa;
            --border: #e2e6ec;
            --text: #1a1d22;
            --text-muted: #6b7a8a;
            --success: #2ecc71;
            --danger: #e74c3c;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--slate);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .card {
            background: var(--surface);
            border-radius: 16px;
            width: 100%;
            max-width: 420px;
            overflow: hidden;
            box-shadow: 0 25px 80px rgba(0,0,0,0.3);
        }

        .card-header {
            background: var(--slate);
            padding: 24px 24px 20px;
            color: #fff;
            text-align: center;
        }
        .card-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }
        .card-header p {
            font-size: 13px;
            color: rgba(255,255,255,0.55);
            margin-top: 4px;
        }
        .card-header .time {
            font-size: 32px;
            font-weight: 300;
            margin-top: 8px;
            letter-spacing: 1px;
            font-family: 'Inter', monospace;
        }
        .card-body { padding: 24px; }

        .camera-wrap {
            position: relative;
            background: #000;
            border-radius: 12px;
            overflow: hidden;
            aspect-ratio: 4/3;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .camera-wrap video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .camera-overlay {
            position: absolute;
            inset: 8px;
            border: 2px dashed rgba(255,255,255,0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }
        .camera-overlay span {
            color: rgba(255,255,255,0.35);
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        .loading-text {
            color: rgba(255,255,255,0.6);
            font-size: 14px;
            text-align: center;
        }
        .loading-text.hidden { display: none; }

        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            margin-bottom: 4px;
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.15s;
            background: var(--surface-alt);
        }
        .form-control:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(79,139,201,0.15);
            background: var(--surface);
        }

        .btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 14px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.15s;
        }
        .btn-primary { background: var(--slate); color: #fff; }
        .btn-primary:hover:not(:disabled) { background: var(--slate-dark); }
        .btn-primary:disabled { background: #c0c8d0; cursor: not-allowed; }

        .flash {
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .flash-success { background: #e8f8ef; color: #1a8a4a; border: 1px solid #b8ebcc; }
        .flash-error { background: #fde8e8; color: #c0392b; border: 1px solid #f5c6cb; }
        .flash-success.hidden, .flash-error.hidden { display: none; }

        .footer { text-align: center; margin-top: 16px; font-size: 11px; color: var(--text-muted); }
        .spinner { animation: spin 1s linear infinite; }
        @keyframes spin { 100% { transform: rotate(360deg); } }
        .hidden { display: none !important; }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <h1>Clock In</h1>
        <p>Employee Attendance</p>
        <div class="time" id="liveClock">--:--:--</div>
    </div>
    <div class="card-body">

        <div id="flashSuccess" class="flash flash-success hidden">{{ session('success') ?? '' }}</div>
        <div id="flashError" class="flash flash-error hidden">{{ session('error') ?? '' }}</div>

        {{-- Camera --}}
        <div class="camera-wrap">
            <div id="loadingText" class="loading-text">
                <i class="fas fa-spinner fa-spin"></i> Mengakses kamera...
            </div>
            <video id="video" autoplay playsinline class="hidden"></video>
            <div id="cameraOverlay" class="camera-overlay hidden">
                <span>Posisikan wajah di tengah</span>
            </div>
        </div>

        <canvas id="canvas" class="hidden"></canvas>

        <div style="height:16px"></div>

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" id="nameInput" class="form-control"
                   placeholder="Masukkan nama Anda" oninput="checkForm()">
        </div>

        <button id="submitBtn" onclick="submitAttendance()" disabled class="btn btn-primary">
            <i id="btnIcon" class="fas fa-camera"></i>
            <span id="btnText">Clock In Now</span>
        </button>

        <div class="footer">
            Pastikan wajah terlihat jelas & pencahayaan cukup
        </div>
    </div>
</div>

<script>
// ===== STATE =====
let stream = null;
let streamActive = false;
let submitting = false;

// ===== ELEMENTS =====
const video = document.getElementById('video');
const canvas = document.getElementById('canvas');
const loadingText = document.getElementById('loadingText');
const cameraOverlay = document.getElementById('cameraOverlay');
const nameInput = document.getElementById('nameInput');
const submitBtn = document.getElementById('submitBtn');
const btnIcon = document.getElementById('btnIcon');
const btnText = document.getElementById('btnText');

// ===== START CAMERA =====
async function startCamera() {
    try {
        stream = await navigator.mediaDevices.getUserMedia({
            video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
            audio: false
        });
        video.srcObject = stream;
        video.onloadedmetadata = () => {
            video.classList.remove('hidden');
            loadingText.classList.add('hidden');
            cameraOverlay.classList.remove('hidden');
            streamActive = true;
            checkForm();
        };
    } catch (err) {
        loadingText.innerHTML = '❌ Gagal akses kamera. Izinkan akses kamera.';
    }
}

// ===== CHECK FORM =====
function checkForm() {
    submitBtn.disabled = !streamActive || submitting || nameInput.value.trim().length === 0;
}

// ===== SUBMIT =====
async function submitAttendance() {
    if (!streamActive || submitting || nameInput.value.trim().length === 0) return;
    submitting = true;
    checkForm();

    btnIcon.className = 'fas fa-spinner fa-spin';
    btnText.textContent = 'Processing...';

    canvas.width = video.videoWidth || 640;
    canvas.height = video.videoHeight || 480;
    const ctx = canvas.getContext('2d');
    ctx.drawImage(video, 0, 0);
    const photoDataUrl = canvas.toDataURL('image/jpeg', 0.8);

    try {
        const response = await fetch('{{ route('absensi.store') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ name: nameInput.value.trim(), photo: photoDataUrl }),
        });
        const data = await response.json();
        if (data.success) {
            if (stream) stream.getTracks().forEach(t => t.stop());
            window.location.reload();
        } else {
            alert(data.message || 'Gagal absensi.');
            submitting = false;
            btnIcon.className = 'fas fa-camera';
            btnText.textContent = 'Clock In Now';
            checkForm();
        }
    } catch (err) {
        alert('Terjadi kesalahan. Coba lagi.');
        submitting = false;
        btnIcon.className = 'fas fa-camera';
        btnText.textContent = 'Clock In Now';
        checkForm();
    }
}

// ===== LIVE CLOCK =====
(function() {
    function updateClock() {
        const el = document.getElementById('liveClock');
        if (el) el.textContent = new Date().toLocaleTimeString('id-ID', { hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit' });
    }
    updateClock();
    setInterval(updateClock, 1000);
})();

// ===== INIT =====
startCamera();

// Cleanup on page leave
window.addEventListener('beforeunload', function() {
    if (stream) stream.getTracks().forEach(t => t.stop());
});
</script>
</body>
</html>
