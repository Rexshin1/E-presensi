@extends('layouts.app')

@section('title', 'Master Data Lokasi Kantor')

@section('content')
<div class="row mb-6">
    <div class="col-12 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1">Master Data Lokasi Kantor</h3>
            <p class="text-muted mb-0 small">Atur titik GPS (Latitude & Longitude) dan radius jangkauan absensi kantor.</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahLokasiModal">
            <i class="ti ti-plus me-1"></i> Tambah Lokasi Kantor
        </button>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="ti ti-circle-check me-1"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <strong>Terjadi kesalahan.</strong>
        <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php
    $activeLokasi = $lokasiList->firstWhere('is_active', true) ?? $lokasiList->first();
@endphp

@if ($activeLokasi)
<div class="card card-lg mb-6 border-start border-primary border-4 shadow-sm">
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <span class="badge bg-success-subtle text-success mb-2 px-3 py-2 fw-bold">
                    <i class="ti ti-circle-check-filled me-1"></i> Lokasi Absensi Utama (Aktif)
                </span>
                <h4 class="fw-bold mb-1">{{ $activeLokasi->nama_lokasi }}</h4>
                <p class="text-muted small mb-0"><i class="ti ti-map-pin me-1"></i>{{ $activeLokasi->alamat ?: 'Alamat belum diisi' }}</p>
            </div>
            <div class="d-flex gap-4 align-items-center bg-light p-3 rounded-3 border">
                <div>
                    <span class="text-muted small d-block">Latitude</span>
                    <strong class="font-monospace text-dark fs-5">{{ number_format($activeLokasi->latitude, 6) }}</strong>
                </div>
                <div class="border-start ps-4">
                    <span class="text-muted small d-block">Longitude</span>
                    <strong class="font-monospace text-dark fs-5">{{ number_format($activeLokasi->longitude, 6) }}</strong>
                </div>
                <div class="border-start ps-4">
                    <span class="text-muted small d-block">Radius Max</span>
                    <span class="badge bg-primary fs-6">{{ $activeLokasi->radius_meters }} Meter</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="card card-lg">
    <div class="card-body p-0">
        <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
            <div>
                <h5 class="mb-1"><i class="ti ti-map-pin text-primary me-1"></i>Daftar Lokasi Kantor</h5>
                <span class="small text-muted">{{ $lokasiList->count() }} lokasi terdaftar</span>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0 data-table">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">Nama Lokasi</th>
                        <th>Koordinat GPS (Lat, Lng)</th>
                        <th>Radius Maksimal</th>
                        <th>Alamat / Catatan</th>
                        <th>Status</th>
                        <th class="text-end px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lokasiList as $item)
                        <tr>
                            <td class="px-4 fw-semibold">
                                {{ $item->nama_lokasi }}
                                @if($item->is_active)
                                    <span class="badge bg-success-subtle text-success ms-1">Utama</span>
                                @endif
                            </td>
                            <td class="font-monospace text-dark">
                                {{ number_format($item->latitude, 6) }}, {{ number_format($item->longitude, 6) }}
                            </td>
                            <td>
                                <span class="badge bg-info-subtle text-info fw-semibold">{{ $item->radius_meters }} meter</span>
                            </td>
                            <td class="text-muted">{{ $item->alamat ?: '-' }}</td>
                            <td>
                                @if($item->is_active)
                                    <span class="badge rounded-pill bg-success-subtle text-success"><i class="ti ti-check me-1"></i>Aktif</span>
                                @else
                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end px-4 text-nowrap">
                                @if(!$item->is_active)
                                    <form action="{{ route('admin.lokasi-kantor.set-active', $item) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-outline-success me-1" title="Jadikan Lokasi Utama">
                                            <i class="ti ti-check me-1"></i>Set Utama
                                        </button>
                                    </form>
                                @endif
                                <button class="btn btn-sm btn-light text-primary me-1" data-bs-toggle="modal" data-bs-target="#editLokasi{{ $item->id }}" title="Edit lokasi">
                                    <i class="ti ti-edit"></i>
                                </button>
                                <form action="{{ route('admin.lokasi-kantor.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus lokasi kantor ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger" title="Hapus lokasi" {{ $lokasiList->count() <= 1 ? 'disabled' : '' }}>
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Edit Lokasi -->
                        <div class="modal fade" id="editLokasi{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content border-0 shadow">
                                    <form action="{{ route('admin.lokasi-kantor.update', $item) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title"><i class="ti ti-edit me-1 text-primary"></i>Edit Lokasi Kantor</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="alert alert-info py-2 px-3 mb-3 d-flex align-items-center justify-content-between">
                                                <span class="small"><i class="ti ti-info-circle me-1"></i>Gunakan lokasi GPS perangkat saat ini secara otomatis:</span>
                                                <button type="button" class="btn btn-sm btn-primary" onclick="detectGPS('edit-lat-{{ $item->id }}', 'edit-lng-{{ $item->id }}')">
                                                    <i class="ti ti-current-location me-1"></i>Deteksi GPS Saya
                                                </button>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Nama Lokasi Kantor <span class="text-danger">*</span></label>
                                                <input type="text" name="nama_lokasi" class="form-control" value="{{ $item->nama_lokasi }}" required>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">Latitude <span class="text-danger">*</span></label>
                                                    <input type="number" step="any" name="latitude" id="edit-lat-{{ $item->id }}" class="form-control font-monospace" value="{{ $item->latitude }}" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">Longitude <span class="text-danger">*</span></label>
                                                    <input type="number" step="any" name="longitude" id="edit-lng-{{ $item->id }}" class="form-control font-monospace" value="{{ $item->longitude }}" required>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Radius Maksimal Absensi (Meter) <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <input type="number" name="radius_meters" class="form-control" value="{{ $item->radius_meters }}" min="5" max="10000" required>
                                                    <span class="input-group-text">Meter</span>
                                                </div>
                                                <span class="form-text">Jarak toleransi maksimal karyawan dari titik ini.</span>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Alamat Lengkap / Catatan</label>
                                                <textarea name="alamat" class="form-control" rows="2">{{ $item->alamat }}</textarea>
                                            </div>

                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeSwitch{{ $item->id }}" {{ $item->is_active ? 'checked' : '' }}>
                                                <label class="form-check-label fw-semibold" for="activeSwitch{{ $item->id }}">Set sebagai lokasi kantor utama (Aktif)</label>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i>Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada lokasi kantor terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Lokasi -->
<div class="modal fade" id="tambahLokasiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.lokasi-kantor.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="ti ti-map-pin me-1 text-primary"></i>Tambah Lokasi Kantor Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info py-2 px-3 mb-3 d-flex align-items-center justify-content-between">
                        <span class="small"><i class="ti ti-info-circle me-1"></i>Ambil posisi GPS perangkat saat ini secara otomatis:</span>
                        <button type="button" class="btn btn-sm btn-primary" onclick="detectGPS('tambah-lat', 'tambah-lng')">
                            <i class="ti ti-current-location me-1"></i>Deteksi GPS Saya
                        </button>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lokasi Kantor <span class="text-danger">*</span></label>
                        <input type="text" name="nama_lokasi" class="form-control" placeholder="Contoh: Kantor Utama / Cabang Surabaya" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Latitude <span class="text-danger">*</span></label>
                            <input type="number" step="any" name="latitude" id="tambah-lat" class="form-control font-monospace" placeholder="-7.084442" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Longitude <span class="text-danger">*</span></label>
                            <input type="number" step="any" name="longitude" id="tambah-lng" class="form-control font-monospace" placeholder="111.961702" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Radius Maksimal Absensi (Meter) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="radius_meters" class="form-control" value="50" min="5" max="10000" required>
                            <span class="input-group-text">Meter</span>
                        </div>
                        <span class="form-text">Batas toleransi jarak dari lokasi untuk karyawan saat melakukan absensi.</span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat Lengkap / Catatan</label>
                        <textarea name="alamat" class="form-control" rows="2" placeholder="Masukkan alamat lengkap kantor..."></textarea>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="tambahActiveSwitch" checked>
                        <label class="form-check-label fw-semibold" for="tambahActiveSwitch">Jadikan sebagai lokasi kantor utama (Aktif)</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i>Simpan Lokasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
    function detectGPS(latInputId, lngInputId) {
        if (!navigator.geolocation) {
            alert('Fitur Geolocation tidak didukung oleh browser Anda.');
            return;
        }

        const latInput = document.getElementById(latInputId);
        const lngInput = document.getElementById(lngInputId);

        if (!latInput || !lngInput) return;

        navigator.geolocation.getCurrentPosition(
            position => {
                latInput.value = position.coords.latitude;
                lngInput.value = position.coords.longitude;
                alert(`GPS Berhasil Ditemukan!\nLatitude: ${position.coords.latitude}\nLongitude: ${position.coords.longitude}`);
            },
            error => {
                console.error(error);
                alert('Gagal mengambil lokasi GPS. Pastikan izin lokasi/GPS pada browser diaktifkan.');
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    }
</script>
@endsection

@endsection
