@extends('layouts.app')

@section('title', 'Dashboard Rekap Absensi')

@section('content')
@php
    $totalHadir     = $absensi->where('status', 'hadir')->count();
    $totalTerlambat = $absensi->where('status', 'terlambat')->count();
    $totalSemua     = $absensi->count();
    $hariIni        = $absensi->where('tanggal', now()->toDateString())->count();
@endphp

<!-- Page Title -->
<div class="row mb-6">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h3 class="fw-bold mb-1">Dashboard Rekap Absensi</h3>
                <p class="text-muted mb-0 small">
                    <i class="ti ti-calendar me-1"></i>
                    Pembaruan terakhir: {{ now()->locale('id')->translatedFormat('l, d F Y - H:i') }} WIB
                </p>
            </div>
            <a href="{{ route('absen.create') }}" class="btn btn-primary" target="_blank">
                <i class="ti ti-external-link me-1"></i> Buka Form Absensi
            </a>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 mb-6 g-6">
    <div class="col-6 col-xl-3">
        <div class="card card-lg h-100">
            <div class="card-body d-flex flex-column gap-5">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-shape icon-lg rounded-circle bg-primary-subtle text-primary">
                        <i class="ti ti-users"></i>
                    </div>
                    <span>Total Absensi</span>
                </div>
                <div class="fs-3 fw-bold">{{ $totalSemua }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card card-lg h-100">
            <div class="card-body d-flex flex-column gap-5">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-shape icon-lg rounded-circle bg-success-subtle text-success">
                        <i class="ti ti-circle-check"></i>
                    </div>
                    <span>Tepat Waktu</span>
                </div>
                <div class="fs-3 fw-bold">{{ $totalHadir }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card card-lg h-100">
            <div class="card-body d-flex flex-column gap-5">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-shape icon-lg rounded-circle bg-warning-subtle text-warning">
                        <i class="ti ti-clock-exclamation"></i>
                    </div>
                    <span>Terlambat</span>
                </div>
                <div class="fs-3 fw-bold">{{ $totalTerlambat }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card card-lg h-100">
            <div class="card-body d-flex flex-column gap-5">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-shape icon-lg rounded-circle bg-info-subtle text-info">
                        <i class="ti ti-calendar-event"></i>
                    </div>
                    <span>Hari Ini</span>
                </div>
                <div class="fs-3 fw-bold">{{ $hariIni }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Absensi -->
<div class="row">
    <div class="col-12">
        <div class="card card-lg">
            <div class="card-body p-0">
                <!-- Table Header -->
                <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                    <div>
                        <h5 class="mb-0">
                            <i class="ti ti-table me-2 text-primary"></i>Data Kehadiran Karyawan
                        </h5>
                        <small class="text-muted">{{ $totalSemua }} total catatan presensi</small>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table mb-0 data-table">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Karyawan</th>
                                <th>Tanggal</th>
                                <th>Jam Masuk</th>
                                <th>Jam Keluar</th>
                                <th>Koordinat GPS</th>
                                <th>Foto Masuk</th>
                                <th>Foto Keluar</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($absensi as $index => $row)
                            <tr>
                                <td class="text-muted">{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar avatar-sm rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-semibold">
                                            {{ strtoupper(substr($row->user->name ?? 'KR', 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold">
                                                {{ $row->user->name ?? 'Karyawan' }}
                                            </div>
                                            <small class="text-muted">{{ $row->user->email ?? 'user@domain.com' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold">
                                        {{ \Carbon\Carbon::parse($row->tanggal)->format('d M Y') }}
                                    </div>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($row->tanggal)->translatedFormat('l') }}</small>
                                </td>
                                <td>
                                    <span class="fw-semibold text-success">
                                        {{ \Carbon\Carbon::parse($row->jam_masuk)->format('H:i') }}
                                    </span>
                                    <small class="text-muted d-block">WIB</small>
                                </td>
                                <td>
                                    @if($row->jam_keluar)
                                        <span class="fw-semibold text-warning">
                                            {{ \Carbon\Carbon::parse($row->jam_keluar)->format('H:i') }}
                                        </span>
                                        <small class="text-muted d-block">WIB</small>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Belum Pulang</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-secondary small d-block mb-1">
                                        <i class="ti ti-location me-1"></i>
                                        {{ number_format($row->latitude, 6) }}, {{ number_format($row->longitude, 6) }}
                                    </span>
                                </td>
                                <td>
                                    @if($row->foto_masuk)
                                        <a href="{{ asset('storage/' . $row->foto_masuk) }}" target="_blank" class="btn btn-light btn-sm text-primary">
                                            <i class="ti ti-photo"></i> Masuk
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($row->foto_keluar)
                                        <a href="{{ asset('storage/' . $row->foto_keluar) }}" target="_blank" class="btn btn-light btn-sm text-warning">
                                            <i class="ti ti-photo"></i> Pulang
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($row->status === 'hadir')
                                        <span class="badge bg-success-subtle text-success-emphasis">
                                            <i class="ti ti-check me-1"></i>Tepat Waktu
                                        </span>
                                    @elseif($row->status === 'terlambat')
                                        <span class="badge bg-warning-subtle text-warning-emphasis">
                                            <i class="ti ti-clock me-1"></i>Terlambat
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger-emphasis">
                                            {{ ucfirst($row->status) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
