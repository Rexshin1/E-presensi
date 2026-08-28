@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-6">
    <div class="col-12 d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h1 class="h2 mb-2 fw-bold">Dashboard</h1>
            <p class="text-secondary mb-0">Ringkasan kehadiran karyawan dalam satu tampilan.</p>
        </div>
        <a href="{{ route('admin.absensi.index') }}" class="btn btn-primary shadow-sm">
            <i class="ti ti-list me-1"></i> Lihat Rekap Absensi
        </a>
    </div>
</div>

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 mb-6 g-6">
    <div class="col">
        <div class="card card-lg h-100 border-0 shadow-sm">
            <div class="card-body d-flex flex-column justify-content-between p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="text-secondary fw-semibold">Total Absensi</span>
                    <div class="icon-shape icon-lg rounded-circle bg-primary-subtle text-primary">
                        <i class="ti ti-clipboard-data fs-4"></i>
                    </div>
                </div>
                <div class="fs-2 fw-bold text-dark mt-3">{{ $totalSemua }}</div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card card-lg h-100 border-0 shadow-sm">
            <div class="card-body d-flex flex-column justify-content-between p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="text-secondary fw-semibold">Hadir Tepat Waktu</span>
                    <div class="icon-shape icon-lg rounded-circle bg-success-subtle text-success">
                        <i class="ti ti-circle-check fs-4"></i>
                    </div>
                </div>
                <div class="fs-2 fw-bold text-success mt-3">{{ $totalHadir }}</div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card card-lg h-100 border-0 shadow-sm">
            <div class="card-body d-flex flex-column justify-content-between p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="text-secondary fw-semibold">Terlambat</span>
                    <div class="icon-shape icon-lg rounded-circle bg-warning-subtle text-warning">
                        <i class="ti ti-clock-exclamation fs-4"></i>
                    </div>
                </div>
                <div class="fs-2 fw-bold text-warning mt-3">{{ $totalTerlambat }}</div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card card-lg h-100 border-0 shadow-sm">
            <div class="card-body d-flex flex-column justify-content-between p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="text-secondary fw-semibold">Absensi Hari Ini</span>
                    <div class="icon-shape icon-lg rounded-circle bg-info-subtle text-info">
                        <i class="ti ti-calendar-event fs-4"></i>
                    </div>
                </div>
                <div class="fs-2 fw-bold text-info mt-3">{{ $hariIni }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-6">
    <div class="col-xl-8">
        <div class="card card-lg h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h5 class="fw-bold mb-1">Tren Kehadiran</h5>
                        <p class="text-secondary small mb-0">Perbandingan hadir dan terlambat selama 7 hari terakhir.</p>
                    </div>
                    <div class="icon-shape icon-md rounded-circle bg-primary-subtle text-primary">
                        <i class="ti ti-chart-line fs-5"></i>
                    </div>
                </div>
                <div style="position: relative; height: 320px; width: 100%;">
                    <canvas id="attendanceTrend"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card card-lg h-100 border-0 shadow-sm">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div>
                            <h5 class="fw-bold mb-1">Komposisi Status</h5>
                            <p class="text-secondary small mb-0">Ringkasan seluruh catatan kehadiran.</p>
                        </div>
                        <div class="icon-shape icon-md rounded-circle bg-info-subtle text-info">
                            <i class="ti ti-chart-donut fs-5"></i>
                        </div>
                    </div>
                </div>
                <div style="position: relative; height: 260px; width: 100%;" class="d-flex align-items-center justify-content-center">
                    <canvas id="attendanceStatus"></canvas>
                </div>
                <div class="d-flex justify-content-around text-center pt-3 border-top mt-3">
                    <div>
                        <span class="small text-secondary d-block"><i class="ti ti-circle-filled text-success me-1"></i>Hadir</span>
                        <strong class="fs-5 text-success">{{ $totalHadir }}</strong>
                    </div>
                    <div class="border-start ps-4">
                        <span class="small text-secondary d-block"><i class="ti ti-circle-filled text-warning me-1"></i>Terlambat</span>
                        <strong class="fs-5 text-warning">{{ $totalTerlambat }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        const textColor = isDark ? '#cbd5e1' : '#64748b';
        const gridColor = isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.06)';
        const fontFamily = "'Public Sans', -apple-system, BlinkMacSystemFont, sans-serif";

        const chartLabels = @json($dailyLabels);
        const chartHadir = @json($dailyHadir);
        const chartTerlambat = @json($dailyTerlambat);

        // 1. Line Chart: Tren Kehadiran
        const ctxTrend = document.getElementById('attendanceTrend').getContext('2d');

        // Gradient Fills
        const gradientHadir = ctxTrend.createLinearGradient(0, 0, 0, 300);
        gradientHadir.addColorStop(0, 'rgba(16, 185, 129, 0.3)');
        gradientHadir.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

        const gradientTerlambat = ctxTrend.createLinearGradient(0, 0, 0, 300);
        gradientTerlambat.addColorStop(0, 'rgba(245, 158, 11, 0.3)');
        gradientTerlambat.addColorStop(1, 'rgba(245, 158, 11, 0.0)');

        new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [
                    {
                        label: 'Hadir Tepat Waktu',
                        data: chartHadir,
                        borderColor: '#10b981',
                        backgroundColor: gradientHadir,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#10b981',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 7
                    },
                    {
                        label: 'Terlambat',
                        data: chartTerlambat,
                        borderColor: '#f59e0b',
                        backgroundColor: gradientTerlambat,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#f59e0b',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 7
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end',
                        labels: {
                            color: textColor,
                            usePointStyle: true,
                            boxWidth: 8,
                            boxHeight: 8,
                            padding: 15,
                            font: { family: fontFamily, size: 12, weight: '600' }
                        }
                    },
                    tooltip: {
                        backgroundColor: isDark ? '#1e293b' : '#0f172a',
                        titleColor: '#f8fafc',
                        bodyColor: '#f8fafc',
                        borderColor: isDark ? '#334155' : '#1e293b',
                        borderWidth: 1,
                        padding: 12,
                        cornerRadius: 10,
                        usePointStyle: true
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: gridColor,
                            drawBorder: false
                        },
                        ticks: {
                            color: textColor,
                            font: { family: fontFamily, size: 11 }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: gridColor,
                            drawBorder: false
                        },
                        ticks: {
                            color: textColor,
                            precision: 0,
                            stepSize: 1,
                            font: { family: fontFamily, size: 11 }
                        }
                    }
                }
            }
        });

        // 2. Doughnut Chart: Komposisi Status
        const ctxStatus = document.getElementById('attendanceStatus').getContext('2d');
        const totalHadir = {{ $totalHadir }};
        const totalTerlambat = {{ $totalTerlambat }};
        const hasData = (totalHadir + totalTerlambat) > 0;

        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: hasData ? ['Hadir Tepat Waktu', 'Terlambat'] : ['Belum Ada Data'],
                datasets: [{
                    data: hasData ? [totalHadir, totalTerlambat] : [1],
                    backgroundColor: hasData ? ['#10b981', '#f59e0b'] : [isDark ? '#334155' : '#e2e8f0'],
                    borderWidth: 0,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: hasData,
                        backgroundColor: isDark ? '#1e293b' : '#0f172a',
                        titleColor: '#f8fafc',
                        bodyColor: '#f8fafc',
                        padding: 10,
                        cornerRadius: 8
                    }
                }
            }
        });
    });
</script>
@endsection
