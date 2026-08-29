<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Absensi Karyawan | Presensi Online</title>
    <meta name="description" content="Sistem presensi kehadiran berbasis lokasi GPS dan kamera wajah.">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --secondary: #3b82f6;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #e0e7ff 0%, #dbeafe 50%, #ede9fe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .absen-wrapper {
            width: 100%;
            max-width: 480px;
        }

        .card-absensi {
            border: none;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(79, 70, 229, 0.15);
            overflow: hidden;
            background: #ffffff;
        }

        .card-header-gradient {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 24px 20px 20px;
            text-align: center;
            position: relative;
        }

        .card-header-gradient .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(4px);
            border-radius: 20px;
            padding: 4px 14px;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .card-header-gradient h5 {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .card-header-gradient p {
            font-size: 0.85rem;
            opacity: 0.8;
            margin: 0;
        }

        /* Webcam */
        .webcam-container {
            position: relative;
            background: #0f0f0f;
            border-radius: 16px;
            overflow: hidden;
            aspect-ratio: 4/3;
            border: 2px solid #e5e7eb;
        }

        #webcam {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scaleX(-1);
            display: block;
        }

        #photo-preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0; left: 0;
            display: none;
            transform: scaleX(-1);
        }

        .webcam-overlay {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 68%; height: 68%;
            border: 2px dashed rgba(255,255,255,0.45);
            border-radius: 50%;
            pointer-events: none;
        }

        .camera-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .camera-label .cam-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
        }

        /* GPS Card */
        .gps-card {
            background: #f8fafc;
            border: 1px solid #e9ecef;
            border-radius: 14px;
            padding: 14px 16px;
        }

        .gps-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .gps-header .label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 20px;
        }

        .pill-loading { background: #fef3c7; color: #d97706; }
        .pill-success { background: #d1fae5; color: #065f46; }
        .pill-danger  { background: #fee2e2; color: #991b1b; }

        .gps-coords {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            text-align: center;
        }

        .coord-box {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 8px;
        }

        .coord-box .coord-label {
            font-size: 0.7rem;
            color: #9ca3af;
            margin-bottom: 2px;
        }

        .coord-box .coord-value {
            font-size: 0.85rem;
            font-weight: 700;
            color: #111827;
        }

        /* Button */
        .btn-absen {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 700;
            font-size: 0.95rem;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-absen:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.35);
            filter: brightness(1.05);
        }

        .btn-absen:disabled {
            background: #d1d5db;
            color: #9ca3af;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .btn-retake {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffc107;
            border-radius: 12px;
            padding: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            width: 100%;
            transition: all 0.2s ease;
        }

        .btn-retake:hover {
            background: #ffc107;
            color: #333;
        }

        .alert {
            border-radius: 12px;
            font-size: 0.875rem;
        }

        .accuracy-note {
            font-size: 0.72rem;
            text-align: center;
            color: #9ca3af;
            margin-top: 6px;
        }

        @media (max-width: 360px) {
            .card-header-gradient h5 { font-size: 1.1rem; }
            .coord-value { font-size: 0.78rem !important; }
        }
    </style>
</head>
<body>

<div class="absen-wrapper">
    <div class="card-absensi">

        <!-- Header -->
        <div class="card-header-gradient">
            <div class="brand-badge">
                <i class="bi bi-shield-check"></i>
                Sistem Presensi
            </div>
            <h5><i class="bi bi-fingerprint me-2"></i>Absensi Online</h5>
            <p>Konfirmasi kehadiran via kamera & lokasi GPS</p>
        </div>

        <div class="p-4">

            <!-- Alerts -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @php
                $hasMasuk = isset($todayAbsensi) && $todayAbsensi && $todayAbsensi->jam_masuk;
                $hasPulang = isset($todayAbsensi) && $todayAbsensi && $todayAbsensi->jam_keluar;
            @endphp

            <!-- Status Presensi Hari Ini -->
            <div class="p-3 mb-3 border rounded-3 bg-light">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="small text-muted d-block fw-semibold">Status Presensi Hari Ini</span>
                        @if(!$hasMasuk)
                            <span class="badge bg-warning text-dark mt-1"><i class="bi bi-clock me-1"></i>Belum Absen Masuk</span>
                        @elseif($hasMasuk && !$hasPulang)
                            <span class="badge bg-success mt-1"><i class="bi bi-check-circle me-1"></i>Sudah Absen Masuk ({{ \Carbon\Carbon::parse($todayAbsensi->jam_masuk)->format('H:i') }})</span>
                        @else
                            <span class="badge bg-primary mt-1"><i class="bi bi-check-all me-1"></i>Selesai (Masuk: {{ \Carbon\Carbon::parse($todayAbsensi->jam_masuk)->format('H:i') }} | Pulang: {{ \Carbon\Carbon::parse($todayAbsensi->jam_keluar)->format('H:i') }})</span>
                        @endif
                    </div>
                    <div class="text-end">
                        <span class="small text-muted d-block fw-bold">{{ now()->locale('id')->isoFormat('D MMM Y') }}</span>
                    </div>
                </div>
            </div>

            @if($hasPulang)
                <!-- Kartu Ringkasan Jika Sudah Selesai Presensi -->
                <div class="card p-3 border-0 bg-success-subtle mb-3 text-success-emphasis rounded-3">
                    <h6 class="fw-bold mb-3"><i class="bi bi-patch-check-fill me-1"></i> Ringkasan Presensi Hari Ini</h6>
                    <div class="row g-2 text-center">
                        <div class="col-6">
                            <div class="p-2 bg-white rounded border">
                                <span class="small text-muted d-block mb-1">Jam Masuk</span>
                                <strong class="fs-6 text-dark d-block mb-2">{{ \Carbon\Carbon::parse($todayAbsensi->jam_masuk)->format('H:i:s') }} WIB</strong>
                                @if($todayAbsensi->foto_masuk)
                                    <img src="{{ asset('storage/' . $todayAbsensi->foto_masuk) }}" class="img-fluid rounded border" style="max-height: 100px; object-fit: cover;" alt="Foto Masuk">
                                @endif
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 bg-white rounded border">
                                <span class="small text-muted d-block mb-1">Jam Pulang</span>
                                <strong class="fs-6 text-dark d-block mb-2">{{ \Carbon\Carbon::parse($todayAbsensi->jam_keluar)->format('H:i:s') }} WIB</strong>
                                @if($todayAbsensi->foto_keluar)
                                    <img src="{{ asset('storage/' . $todayAbsensi->foto_keluar) }}" class="img-fluid rounded border" style="max-height: 100px; object-fit: cover;" alt="Foto Keluar">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Kamera -->
                <div class="mb-3">
                    <div class="camera-label">
                        <span class="cam-title"><i class="bi bi-camera me-1"></i>Kamera Depan</span>
                        <span id="camera-status" class="status-pill pill-danger">
                            <i class="bi bi-camera-video-off-fill"></i> Nonaktif
                        </span>
                    </div>
                    <div class="webcam-container">
                        <video id="webcam" autoplay playsinline muted></video>
                        <img id="photo-preview" alt="Preview Foto Absen">
                        <div class="webcam-overlay" id="camera-overlay"></div>
                    </div>
                </div>

                <!-- GPS -->
                <div class="gps-card mb-3">
                    <div class="gps-header">
                        <span class="label"><i class="bi bi-geo me-1"></i>Lokasi GPS</span>
                        <span id="gps-badge" class="status-pill pill-loading">
                            <span class="spinner-grow spinner-grow-sm" role="status"></span>
                            Mencari...
                        </span>
                    </div>
                    <div class="gps-coords">
                        <div class="coord-box">
                            <div class="coord-label">Latitude</div>
                            <div class="coord-value" id="display-lat">—</div>
                        </div>
                        <div class="coord-box">
                            <div class="coord-label">Longitude</div>
                            <div class="coord-value" id="display-lng">—</div>
                        </div>
                    </div>
                    <p class="accuracy-note" id="gps-accuracy-info"></p>
                </div>

                <!-- Form -->
                <form action="{{ route('absen.store') }}" method="POST" id="form-absensi">
                    @csrf
                    <input type="hidden" name="image"     id="input-image">
                    <input type="hidden" name="latitude"  id="input-latitude">
                    <input type="hidden" name="longitude" id="input-longitude">

                    <div class="d-grid gap-2">
                        <button type="button" class="btn-retake d-none" id="btn-retake">
                            <i class="bi bi-camera-rotate-fill me-1"></i> Ulangi Foto
                        </button>
                        <button type="submit" class="btn-absen {{ $hasMasuk ? 'bg-warning text-dark' : '' }}" id="btn-submit" disabled>
                            @if($hasMasuk)
                                <i class="bi bi-box-arrow-right"></i> Ambil Foto &amp; Absen Pulang
                            @else
                                <i class="bi bi-camera-fill"></i> Ambil Foto &amp; Absen Masuk
                            @endif
                        </button>
                    </div>
                </form>
            @endif

        </div>
    </div>
</div>

<!-- Hidden canvas for snapshot -->
<canvas id="photo-canvas" width="640" height="480" style="display:none;"></canvas>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const video        = document.getElementById('webcam');
    const canvas       = document.getElementById('photo-canvas');
    const photoPreview = document.getElementById('photo-preview');
    const cameraOverlay= document.getElementById('camera-overlay');
    const inputImage   = document.getElementById('input-image');
    const inputLat     = document.getElementById('input-latitude');
    const inputLng     = document.getElementById('input-longitude');
    const displayLat   = document.getElementById('display-lat');
    const displayLng   = document.getElementById('display-lng');
    const cameraStatus = document.getElementById('camera-status');
    const gpsBadge     = document.getElementById('gps-badge');
    const gpsAccuracy  = document.getElementById('gps-accuracy-info');
    const btnSubmit    = document.getElementById('btn-submit');
    const btnRetake    = document.getElementById('btn-retake');
    const formAbsensi  = document.getElementById('form-absensi');

    let cameraActive     = false;
    let locationAcquired = false;
    let isCaptured       = false;

    const isPulangMode   = @json($hasMasuk && !$hasPulang);
    const isCompleted    = @json($hasPulang);

    /* ─── KAMERA ─── */
    async function startCamera() {
        if (!video) return;
        try {
            const stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
                audio: false
            });
            video.srcObject = stream;
            cameraActive = true;
            cameraStatus.className = 'status-pill pill-success';
            cameraStatus.innerHTML = '<i class="bi bi-camera-video-fill"></i> Aktif';
            checkReady();
        } catch (err) {
            console.error(err);
            cameraStatus.className = 'status-pill pill-danger';
            cameraStatus.innerHTML = '<i class="bi bi-exclamation-octagon-fill"></i> Gagal';
            alert('Izinkan akses kamera untuk melakukan absensi.');
        }
    }

    /* ─── GPS ─── */
    function startGPS() {
        if (!gpsBadge) return;
        if (!navigator.geolocation) {
            gpsBadge.className = 'status-pill pill-danger';
            gpsBadge.innerHTML = '<i class="bi bi-x-circle-fill"></i> Tidak Didukung';
            return;
        }
        navigator.geolocation.watchPosition(
            pos => {
                const { latitude: lat, longitude: lng, accuracy: acc } = pos.coords;
                if (inputLat) inputLat.value = lat;
                if (inputLng) inputLng.value = lng;
                if (displayLat) displayLat.textContent = lat.toFixed(6);
                if (displayLng) displayLng.textContent = lng.toFixed(6);
                if (gpsAccuracy) gpsAccuracy.textContent = `Akurasi: ±${acc.toFixed(1)} meter`;
                gpsBadge.className = 'status-pill pill-success';
                gpsBadge.innerHTML = '<i class="bi bi-geo-alt-fill"></i> Terkunci';
                locationAcquired = true;
                checkReady();
            },
            err => {
                console.error(err);
                gpsBadge.className = 'status-pill pill-danger';
                gpsBadge.innerHTML = '<i class="bi bi-exclamation-circle-fill"></i> Gagal';
                locationAcquired = false;
                checkReady();
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    }

    /* ─── TOMBOL STATE ─── */
    function checkReady() {
        if (!btnSubmit) return;
        if (isCompleted) {
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<i class="bi bi-check-all"></i> Presensi Hari Ini Selesai';
            return;
        }

        if (isCaptured) {
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = isPulangMode
                ? '<i class="bi bi-send-check-fill"></i> Kirim Absen Pulang Sekarang'
                : '<i class="bi bi-send-check-fill"></i> Kirim Absen Masuk Sekarang';
        } else if (cameraActive && locationAcquired) {
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = isPulangMode
                ? '<i class="bi bi-box-arrow-right"></i> Ambil Foto &amp; Absen Pulang'
                : '<i class="bi bi-camera-fill"></i> Ambil Foto &amp; Absen Masuk';
        } else {
            btnSubmit.disabled = true;
        }
    }

    /* ─── CAPTURE ─── */
    function captureSnapshot() {
        const ctx = canvas.getContext('2d');
        ctx.translate(canvas.width, 0);
        ctx.scale(-1, 1);
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        const dataUrl = canvas.toDataURL('image/jpeg', 0.85);

        inputImage.value       = dataUrl;
        photoPreview.src       = dataUrl;
        photoPreview.style.display = 'block';
        video.style.display    = 'none';
        cameraOverlay.style.display = 'none';

        isCaptured = true;
        btnRetake.classList.remove('d-none');
        checkReady();
    }

    function retakePhoto() {
        photoPreview.style.display  = 'none';
        video.style.display         = 'block';
        cameraOverlay.style.display = 'block';
        inputImage.value = '';
        isCaptured = false;
        btnRetake.classList.add('d-none');
        checkReady();
    }

    /* ─── EVENTS ─── */
    btnSubmit.addEventListener('click', e => {
        if (!isCaptured) {
            e.preventDefault();
            captureSnapshot();
        } else {
            btnSubmit.disabled = true;
            btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Memproses...';
            formAbsensi.submit();
        }
    });

    btnRetake.addEventListener('click', retakePhoto);

    window.addEventListener('DOMContentLoaded', () => {
        startCamera();
        startGPS();
    });
</script>
</body>
</html>
