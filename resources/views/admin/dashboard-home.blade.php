@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Row 1: Welcome Banner & Quick Today Stats -->
<div class="row mb-6 g-6">
    <div class="col-xl-8 col-lg-6">
        <div class="bg-gradient-mixed p-8 py-10 rounded-3 p-lg-7">
            <h1 class="fs-3 fw-bold">👋 Hello {{ auth()->user()?->name ?? 'Admin' }},</h1>
            <p class="mb-0">Selamat datang di Sistem E-Presensi Karyawan.</p>
            <p class="text-secondary small mb-4">Pantau kehadiran harian, rekapitulasi jam kerja, dan kelola lokasi kantor dalam satu dashboard terpadu.</p>
            <a href="{{ route('admin.absensi.index') }}" class="btn btn-dark">
                <i class="ti ti-list me-1"></i> Lihat Rekap Presensi
            </a>
        </div>
    </div>
    <div class="col-xl-4 col-lg-6">
        <div class="card card-lg h-100">
            <div class="card-body d-flex flex-column justify-content-between p-6">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="mb-0 fw-bold">Aktivitas Presensi Hari Ini</h5>
                    <span class="badge bg-info-subtle text-info-emphasis">
                        <i class="ti ti-calendar me-1"></i>{{ now()->locale('id')->isoFormat('D MMM Y') }}
                    </span>
                </div>
                <div class="d-flex align-items-center justify-content-between my-3">
                    <div>
                        <span class="text-secondary small d-block">Presensi Masuk Terkini</span>
                        <strong class="fs-2 text-success">{{ $hariIni }}</strong>
                    </div>
                    <div class="icon-shape icon-lg rounded-circle bg-success-darker text-success-lighter">
                        <i class="ti ti-user-check fs-3"></i>
                    </div>
                </div>
                <small class="text-muted">Total karyawan yang telah melakukan presensi hari ini.</small>
            </div>
        </div>
    </div>
</div>

<!-- Row 2: Stat Cards (Original Dasher UI Component) -->
<div class="row row-cols-1 row-cols-xl-3 row-cols-md-3 mb-6 g-6">
    <div class="col">
        <div class="card card-lg h-100">
            <div class="card-body d-flex flex-column gap-8">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-shape icon-lg rounded-circle bg-primary-darker text-primary-lighter">
                        <i class="ti ti-clipboard-list fs-4"></i>
                    </div>
                    <div class="fw-semibold">Total Absensi</div>
                </div>
                <div class="d-flex justify-content-between align-items-center lh-1">
                    <div class="fs-3 fw-bold">{{ $totalSemua }}</div>
                    <div class="text-secondary small">Semua Catatan</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card card-lg h-100">
            <div class="card-body d-flex flex-column gap-8">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-shape icon-lg rounded-circle bg-success-darker text-success-lighter">
                        <i class="ti ti-circle-check fs-4"></i>
                    </div>
                    <div class="fw-semibold">Hadir Tepat Waktu</div>
                </div>
                <div class="d-flex justify-content-between align-items-center lh-1">
                    <div class="fs-3 fw-bold">{{ $totalHadir }}</div>
                    <div class="text-success small"><i class="ti ti-trending-up me-1"></i>Tepat Waktu</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card card-lg h-100">
            <div class="card-body d-flex flex-column gap-8">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-shape icon-lg rounded-circle bg-warning-darker text-warning-lighter">
                        <i class="ti ti-clock-exclamation fs-4"></i>
                    </div>
                    <div class="fw-semibold">Terlambat</div>
                </div>
                <div class="d-flex justify-content-between align-items-center lh-1">
                    <div class="fs-3 fw-bold">{{ $totalTerlambat }}</div>
                    <div class="text-warning small"><i class="ti ti-alert-circle me-1"></i>Terlambat</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: ApexCharts (Original Dasher UI ApexCharts Component) -->
<div class="row g-6 mb-6">
    <div class="col-xl-8 col-12">
        <div class="card card-lg">
            <div class="card-body d-flex flex-column gap-5">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <h5 class="mb-0 fw-bold">Tren Kehadiran</h5>
                        <small class="text-muted">Perbandingan hadir dan terlambat selama 7 hari terakhir.</small>
                    </div>
                    <span class="badge bg-primary-subtle text-primary">ApexCharts</span>
                </div>
                <div id="attendanceTrendChart"></div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-12">
        <div class="card card-lg">
            <div class="card-body">
                <div class="mb-4">
                    <h5 class="mb-0 fw-bold">Komposisi Status</h5>
                    <small class="text-muted">Ringkasan seluruh data kehadiran.</small>
                </div>
                <div id="attendanceStatusDonut" class="d-flex justify-content-center"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        const labelColor = isDark ? '#94a3b8' : '#64748b';
        const gridColor = isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.06)';

        const chartLabels = @json($dailyLabels);
        const chartHadir = @json($dailyHadir);
        const chartTerlambat = @json($dailyTerlambat);

        // 1. Line / Area Chart Tren Kehadiran
        var trendOptions = {
            series: [
                { name: 'Hadir Tepat Waktu', data: chartHadir },
                { name: 'Terlambat', data: chartTerlambat }
            ],
            chart: {
                height: 330,
                type: 'area',
                toolbar: { show: false },
                fontFamily: 'Public Sans, sans-serif'
            },
            colors: ['#00a76f', '#ffab00'],
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 2 },
            grid: { borderColor: gridColor, strokeDashArray: 3 },
            xaxis: {
                categories: chartLabels,
                labels: { style: { colors: labelColor, fontFamily: 'Public Sans, sans-serif' } },
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                min: 0,
                forceNiceScale: true,
                labels: { style: { colors: labelColor, fontFamily: 'Public Sans, sans-serif' } }
            },
            legend: {
                position: 'top',
                horizontalAlign: 'right',
                labels: { colors: labelColor }
            },
            tooltip: { theme: isDark ? 'dark' : 'light' }
        };
        var trendChart = new ApexCharts(document.querySelector("#attendanceTrendChart"), trendOptions);
        trendChart.render();

        // 2. Donut Chart Komposisi Status
        const totalHadir = {{ $totalHadir }};
        const totalTerlambat = {{ $totalTerlambat }};
        const hasData = (totalHadir + totalTerlambat) > 0;

        var donutOptions = {
            series: hasData ? [totalHadir, totalTerlambat] : [1],
            labels: hasData ? ['Tepat Waktu', 'Terlambat'] : ['Belum Ada Data'],
            colors: hasData ? ['#00a76f', '#ffab00'] : [isDark ? '#334155' : '#e2e8f0'],
            chart: {
                type: 'donut',
                height: 310,
                fontFamily: 'Public Sans, sans-serif'
            },
            legend: {
                position: 'bottom',
                labels: { colors: labelColor }
            },
            plotOptions: {
                pie: {
                    donut: { size: '70%' }
                }
            },
            stroke: { width: 0 },
            tooltip: { enabled: hasData, theme: isDark ? 'dark' : 'light' }
        };
        var donutChart = new ApexCharts(document.querySelector("#attendanceStatusDonut"), donutOptions);
        donutChart.render();
    });
</script>
@endsection
