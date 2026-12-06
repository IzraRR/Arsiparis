@extends('layouts.app-custom')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">
    <!-- Statistik Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card jra-card jra-card-primary text-white h-100" style="--delay: 0ms;">
                <div class="card-body position-relative p-4">
                    <div class="z-1 position-relative">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="jra-icon-badge"><i class="bi bi-envelope"></i></span>
                            <small class="jra-label">Total Surat Masuk</small>
                        </div>
                        <h2 class="jra-count fw-bold mb-1">{{ $total_surat_masuk }}</h2>
                        <small class="opacity-75 d-block">
                            <i class="bi bi-clock me-1"></i>Pending: {{ $surat_masuk_pending }}
                        </small>
                    </div>
                    <i class="bi bi-envelope jra-bg-icon" aria-hidden="true"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card jra-card jra-card-success text-white h-100" style="--delay: 80ms;">
                <div class="card-body position-relative p-4">
                    <div class="z-1 position-relative">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="jra-icon-badge"><i class="bi bi-send"></i></span>
                            <small class="jra-label">Total Surat Keluar</small>
                        </div>
                        <h2 class="jra-count fw-bold mb-1">{{ $total_surat_keluar }}</h2>
                        <small class="opacity-75 d-block">
                            <i class="bi bi-file-text me-1"></i>Draft: {{ $surat_keluar_draft }}
                        </small>
                    </div>
                    <i class="bi bi-send jra-bg-icon" aria-hidden="true"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card jra-card jra-card-warning text-white h-100" style="--delay: 160ms;">
                <div class="card-body position-relative p-4">
                    <div class="z-1 position-relative">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="jra-icon-badge"><i class="bi bi-folder"></i></span>
                            <small class="jra-label">Total Arsip</small>
                        </div>
                        <h2 class="jra-count fw-bold mb-1">{{ $total_arsip }}</h2>
                        <small class="opacity-75 d-block">
                            <i class="bi bi-files me-1"></i>Dokumen tersimpan
                        </small>
                    </div>
                    <i class="bi bi-folder jra-bg-icon" aria-hidden="true"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card jra-card jra-card-info text-white h-100" style="--delay: 240ms;">
                <div class="card-body position-relative p-4">
                    <div class="z-1 position-relative">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="jra-icon-badge"><i class="bi bi-people"></i></span>
                            <small class="jra-label">Total User Aktif</small>
                        </div>
                        <h2 class="jra-count fw-bold mb-1">{{ $total_users }}</h2>
                        <small class="opacity-75 d-block">
                            <i class="bi bi-person-check me-1"></i>User terdaftar
                        </small>
                    </div>
                    <i class="bi bi-people jra-bg-icon" aria-hidden="true"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card jra-panel shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">Status Surat Masuk</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartSuratMasuk" height="200"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card jra-panel shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">Status Surat Keluar</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartSuratKeluar" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Data Tables -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card jra-panel shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Surat Masuk Terbaru</h5>
                    <a href="{{ route('surat-masuk.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No. Agenda</th>
                                    <th>Pengirim</th>
                                    <th>Perihal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_surat_masuk as $surat)
                                <tr>
                                    <td>{{ $surat->nomor_agenda }}</td>
                                    <td>{{ $surat->pengirim }}</td>
                                    <td>{{ Str::limit($surat->perihal, 40) }}</td>
                                    <td>
                                        @if($surat->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($surat->status == 'disposisi')
                                            <span class="badge bg-info">Disposisi</span>
                                        @else
                                            <span class="badge bg-success">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                        <p class="text-muted mb-0">Belum ada surat masuk</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card stat-card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Surat Keluar Terbaru</h5>
                    <a href="{{ route('surat-keluar.index') }}" class="btn btn-sm btn-success">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No. Surat</th>
                                    <th>Tujuan</th>
                                    <th>Perihal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_surat_keluar as $surat)
                                <tr>
                                    <td>{{ $surat->nomor_surat }}</td>
                                    <td>{{ $surat->tujuan }}</td>
                                    <td>{{ Str::limit($surat->perihal, 40) }}</td>
                                    <td>
                                        @if($surat->status == 'draft')
                                            <span class="badge bg-secondary">Draft</span>
                                        @elseif($surat->status == 'approved')
                                            <span class="badge bg-primary">Approved</span>
                                        @else
                                            <span class="badge bg-success">Terkirim</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                        <p class="text-muted mb-0">Belum ada surat keluar</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function getChartPalette(theme) {
        const isDark = theme === 'dark';
        return {
            legendColor: isDark ? '#e2e8f0' : '#334155',
            borderColor: isDark ? '#0a183b' : '#ffffff'
        };
    }

    const initialPalette = getChartPalette(document.documentElement.getAttribute('data-theme') || 'dark');

    // Chart Surat Masuk
    const ctxMasuk = document.getElementById('chartSuratMasuk');
    const chartMasuk = new Chart(ctxMasuk, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Disposisi', 'Selesai'],
            datasets: [{
                data: [{{ $surat_masuk_pending }}, {{ $surat_masuk_disposisi }}, {{ $surat_masuk_selesai }}],
                backgroundColor: ['#f59e0b', '#0ea5e9', '#16a34a'],
                borderColor: initialPalette.borderColor,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: initialPalette.legendColor }
                }
            }
        }
    });

    // Chart Surat Keluar
    const ctxKeluar = document.getElementById('chartSuratKeluar');
    const chartKeluar = new Chart(ctxKeluar, {
        type: 'doughnut',
        data: {
            labels: ['Draft', 'Approved', 'Terkirim'],
            datasets: [{
                data: [{{ $surat_keluar_draft }}, {{ $surat_keluar_approved }}, {{ $surat_keluar_sent }}],
                backgroundColor: ['#64748b', '#2563eb', '#16a34a'],
                borderColor: initialPalette.borderColor,
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: initialPalette.legendColor }
                }
            }
        }
    });

    // Sinkronkan warna Chart otomatis saat Dark / Light mode diganti
    window.addEventListener('arsiparis-theme-change', function(e) {
        const p = getChartPalette(e.detail.theme);
        [chartMasuk, chartKeluar].forEach(chart => {
            chart.options.plugins.legend.labels.color = p.legendColor;
            chart.data.datasets[0].borderColor = p.borderColor;
            chart.update();
        });
    });
</script>
@endpush