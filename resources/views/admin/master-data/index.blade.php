@extends('layouts.app')

@section('title', 'Master Data')

@section('content')
<div class="row mb-6">
    <div class="col-12">
        <h3 class="fw-bold mb-1">Master Data</h3>
        <p class="text-muted mb-0 small">Kelola data dasar yang digunakan dalam sistem absensi.</p>
    </div>
</div>

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 mb-6 g-6">
    <div class="col-sm-6 col-xl-3">
        <div class="card card-lg h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><span class="small text-muted d-block">Total Karyawan</span><strong class="fs-3">{{ $totalKaryawan }}</strong></div>
                <div class="icon-shape icon-lg rounded-circle bg-primary-subtle text-primary"><i class="ti ti-users"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card card-lg h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><span class="small text-muted d-block">Total Departemen</span><strong class="fs-3">{{ $totalDepartemen }}</strong></div>
                <div class="icon-shape icon-lg rounded-circle bg-warning-subtle text-warning"><i class="ti ti-building"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card card-lg h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><span class="small text-muted d-block">Total Lokasi</span><strong class="fs-3">{{ $totalLokasi ?? 1 }}</strong></div>
                <div class="icon-shape icon-lg rounded-circle bg-info-subtle text-info"><i class="ti ti-map-pin"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-6">
    <div class="col-md-6 col-xl-4">
        <a href="{{ route('admin.karyawan.index') }}" class="card card-lg h-100 text-decoration-none text-reset">
            <div class="card-body d-flex flex-column gap-5">
                <div class="d-flex align-items-center gap-3"><div class="icon-shape icon-lg rounded-circle bg-primary-subtle text-primary"><i class="ti ti-users"></i></div><h5 class="mb-0">Karyawan</h5></div>
                <p class="text-muted small mb-3">Kelola identitas, jabatan, departemen, dan status karyawan.</p>
                <span class="text-primary small fw-semibold">Buka data karyawan <i class="ti ti-arrow-right ms-1"></i></span>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-xl-4">
        <a href="{{ route('admin.departemen.index') }}" class="card card-lg h-100 text-decoration-none text-reset">
            <div class="card-body d-flex flex-column gap-5">
                <div class="d-flex align-items-center gap-3"><div class="icon-shape icon-lg rounded-circle bg-warning-subtle text-warning"><i class="ti ti-building"></i></div><h5 class="mb-0">Departemen</h5></div>
                <p class="text-muted small mb-3">Kelola daftar departemen untuk pengelompokan karyawan.</p>
                <span class="text-primary small fw-semibold">Buka data departemen <i class="ti ti-arrow-right ms-1"></i></span>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-xl-4">
        <a href="{{ route('admin.lokasi-kantor.index') }}" class="card card-lg h-100 text-decoration-none text-reset">
            <div class="card-body d-flex flex-column gap-5">
                <div class="d-flex align-items-center gap-3"><div class="icon-shape icon-lg rounded-circle bg-info-subtle text-info"><i class="ti ti-map-pin"></i></div><h5 class="mb-0">Lokasi Kantor</h5></div>
                <p class="text-muted small mb-3">Atur titik GPS (Latitude & Longitude) dan radius jangkauan absensi.</p>
                <span class="text-info small fw-semibold">Kelola lokasi kantor <i class="ti ti-arrow-right ms-1"></i></span>
            </div>
        </a>
    </div>
</div>
@endsection
