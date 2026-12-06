@extends('layouts.app-custom')

@section('title', 'Penyusutan Arsip & JRA')
@section('page-title', 'Penyusutan Arsip & Monitoring JRA')

@section('content')
<div class="container-fluid">
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card jra-card jra-card-primary text-white h-100" style="--delay: 0ms;">
                <div class="card-body position-relative d-flex justify-content-between align-items-center p-4">
                    <div class="z-1">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="jra-icon-badge"><i class="bi bi-box-arrow-right"></i></span>
                            <small class="jra-label">Jatuh Tempo Pindah (Inaktif)</small>
                        </div>
                        <h2 class="jra-count fw-bold mb-0">{{ $jatuhTempo['pindah'] }}</h2>
                        <small class="opacity-75">Arsip siap pindah ke inaktif</small>
                    </div>
                    @if(in_array(auth()->user()->role, ['admin', 'pimpinan']))
                        <a href="{{ route('penyusutan.create', ['jenis' => 'pemindahan']) }}"
                           class="btn btn-usulkan btn-usulkan-primary z-1 {{ $jatuhTempo['pindah'] > 0 ? 'has-pending' : '' }}">
                            <span>Usulkan</span>
                            <i class="bi bi-arrow-right-short btn-arrow"></i>
                        </a>
                    @endif
                    <i class="bi bi-box-arrow-right jra-bg-icon" aria-hidden="true"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card jra-card jra-card-danger text-white h-100" style="--delay: 90ms;">
                <div class="card-body position-relative d-flex justify-content-between align-items-center p-4">
                    <div class="z-1">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="jra-icon-badge"><i class="bi bi-trash3"></i></span>
                            <small class="jra-label">Jatuh Tempo Musnah</small>
                        </div>
                        <h2 class="jra-count fw-bold mb-0">{{ $jatuhTempo['musnah'] }}</h2>
                        <small class="opacity-75">Arsip melewati masa retensi</small>
                    </div>
                    @if(in_array(auth()->user()->role, ['admin', 'pimpinan']))
                        <a href="{{ route('penyusutan.create', ['jenis' => 'pemusnahan']) }}"
                           class="btn btn-usulkan btn-usulkan-danger z-1 {{ $jatuhTempo['musnah'] > 0 ? 'has-pending' : '' }}">
                            <span>Usulkan</span>
                            <i class="bi bi-arrow-right-short btn-arrow"></i>
                        </a>
                    @endif
                    <i class="bi bi-trash3 jra-bg-icon" aria-hidden="true"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card jra-card jra-card-success text-white h-100" style="--delay: 180ms;">
                <div class="card-body position-relative d-flex justify-content-between align-items-center p-4">
                    <div class="z-1">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="jra-icon-badge"><i class="bi bi-archive"></i></span>
                            <small class="jra-label">Jatuh Tempo Serah (Statis)</small>
                        </div>
                        <h2 class="jra-count fw-bold mb-0">{{ $jatuhTempo['serah'] }}</h2>
                        <small class="opacity-75">Arsip permanen siap serah</small>
                    </div>
                    @if(in_array(auth()->user()->role, ['admin', 'pimpinan']))
                        <a href="{{ route('penyusutan.create', ['jenis' => 'penyerahan']) }}"
                           class="btn btn-usulkan btn-usulkan-success z-1 {{ $jatuhTempo['serah'] > 0 ? 'has-pending' : '' }}">
                            <span>Usulkan</span>
                            <i class="bi bi-arrow-right-short btn-arrow"></i>
                        </a>
                    @endif
                    <i class="bi bi-archive jra-bg-icon" aria-hidden="true"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card jra-panel shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h6 class="mb-0 fw-bold"><i class="bi bi-hourglass-split me-1 text-primary"></i> Daftar Usulan Penyusutan</h6>
            @if(in_array(auth()->user()->role, ['admin', 'pimpinan']))
                <a href="{{ route('penyusutan.create') }}" class="btn btn-sm btn-primary btn-buat-usulan">
                    <i class="bi bi-plus-circle me-1"></i> Buat Usulan
                </a>
            @endif
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Nomor</th><th>Jenis</th><th>Tanggal Usul</th><th>Jumlah Arsip</th><th>Berita Acara</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse($penyusutan as $p)
                        <tr>
                            <td class="fw-semibold">{{ $p->nomor }}</td>
                            <td>{{ $p->jenis_label }}</td>
                            <td>{{ $p->tanggal_usul?->format('d/m/Y') }}</td>
                            <td>{{ $p->arsip_count }} arsip</td>
                            <td>{{ $p->nomor_berita_acara ?? '-' }}</td>
                            <td><span class="badge bg-{{ $p->status_color }}">{{ $p->status_label }}</span></td>
                            <td><a href="{{ route('penyusutan.show', $p) }}" class="btn btn-sm btn-info text-white"><i class="bi bi-eye"></i> Detail</a></td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada usulan penyusutan</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($penyusutan->hasPages())
                <div class="p-3 border-top">
                    {{ $penyusutan->links() }}
                </div>
            @endif
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card jra-panel jra-panel-primary shadow-sm h-100">
                <div class="card-header jra-header-primary text-white py-3">
                    <h6 class="mb-0 fw-semibold"><i class="bi bi-box-arrow-right me-1"></i> Arsip Aktif Jatuh Tempo Inaktif</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>Klasifikasi</th><th>Judul</th><th>Tgl Inaktif</th></tr></thead>
                        <tbody>
                            @forelse($arsipJatuhTempoInaktif as $a)
                                <tr><td><span class="badge bg-primary">{{ $a->kategori?->kode }}</span></td><td>{{ $a->judul }}</td><td>{{ $a->tanggal_inaktif?->format('d/m/Y') }}</td></tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">Tidak ada</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card jra-panel jra-panel-danger shadow-sm h-100">
                <div class="card-header jra-header-danger text-white py-3">
                    <h6 class="mb-0 fw-semibold"><i class="bi bi-exclamation-octagon me-1"></i> Arsip Inaktif Jatuh Tempo Nasib Akhir</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>Klasifikasi</th><th>Judul</th><th>Nasib Akhir</th><th>Tgl Akhir</th></tr></thead>
                        <tbody>
                            @forelse($arsipJatuhTempoAkhir as $a)
                                <tr><td><span class="badge bg-primary">{{ $a->kategori?->kode }}</span></td><td>{{ $a->judul }}</td><td>{{ $a->kategori?->nasib_akhir_label }}</td><td>{{ $a->tanggal_nasib_akhir?->format('d/m/Y') }}</td></tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Animasi masuk kotak JRA */
    @keyframes jraFadeUp {
        from {
            opacity: 0;
            transform: translateY(16px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes usulkanPulse {
        0% {
            box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.55);
        }
        70% {
            box-shadow: 0 0 0 10px rgba(255, 255, 255, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(255, 255, 255, 0);
        }
    }

    /* Kotak statistik berwarna */
    .jra-card {
        border: none;
        border-radius: 14px;
        overflow: hidden;
        position: relative;
        opacity: 0;
        animation: jraFadeUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        animation-delay: var(--delay, 0ms);
        transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 0.32s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .jra-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -120%;
        width: 70%;
        height: 100%;
        background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.22), transparent);
        transform: skewX(-20deg);
        transition: left 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        pointer-events: none;
    }

    .jra-card:hover::before {
        left: 140%;
    }

    .jra-card:hover {
        transform: translateY(-6px) scale(1.01);
    }

    .jra-card-primary {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.24);
    }
    .jra-card-primary:hover {
        box-shadow: 0 14px 28px rgba(37, 99, 235, 0.38);
    }

    .jra-card-danger {
        background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
        box-shadow: 0 8px 20px rgba(220, 38, 38, 0.24);
    }
    .jra-card-danger:hover {
        box-shadow: 0 14px 28px rgba(220, 38, 38, 0.38);
    }

    .jra-card-success {
        background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
        box-shadow: 0 8px 20px rgba(22, 163, 74, 0.24);
    }
    .jra-card-success:hover {
        box-shadow: 0 14px 28px rgba(22, 163, 74, 0.38);
    }

    .jra-icon-badge {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.2);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), background-color 0.3s ease;
    }

    .jra-card:hover .jra-icon-badge {
        transform: scale(1.12) rotate(-6deg);
        background: rgba(255, 255, 255, 0.3);
    }

    .jra-label {
        font-weight: 600;
        letter-spacing: 0.2px;
        opacity: 0.92;
    }

    .jra-count {
        font-size: 2.1rem;
        line-height: 1.15;
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .jra-card:hover .jra-count {
        transform: translateX(3px);
    }

    .jra-bg-icon {
        position: absolute;
        right: -10px;
        bottom: -18px;
        font-size: 5.5rem;
        opacity: 0.12;
        pointer-events: none;
        transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.4s ease;
    }

    .jra-card:hover .jra-bg-icon {
        transform: scale(1.12) rotate(-8deg);
        opacity: 0.2;
    }

    /* Tombol Usulkan */
    .btn-usulkan {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid rgba(255, 255, 255, 0.8);
        border-radius: 999px;
        padding: 0.45rem 0.95rem;
        font-size: 0.85rem;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1),
                    background-color 0.25s ease,
                    color 0.25s ease,
                    box-shadow 0.25s ease;
    }

    .btn-usulkan.has-pending {
        animation: usulkanPulse 2.4s infinite;
    }

    .btn-usulkan-primary { color: #1d4ed8; }
    .btn-usulkan-danger  { color: #b91c1c; }
    .btn-usulkan-success { color: #15803d; }

    .btn-usulkan:hover {
        background: #ffffff;
        transform: translateY(-2px) scale(1.04);
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.2);
        animation: none;
    }

    .btn-usulkan-primary:hover { color: #1e40af; }
    .btn-usulkan-danger:hover  { color: #991b1b; }
    .btn-usulkan-success:hover { color: #166534; }

    .btn-usulkan:active {
        transform: scale(0.96);
    }

    .btn-usulkan .btn-arrow {
        font-size: 1.15rem;
        line-height: 1;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .btn-usulkan:hover .btn-arrow,
    .jra-card:hover .btn-usulkan .btn-arrow {
        transform: translateX(4px);
    }

    /* Tombol Buat Usulan & Panel Bawah */
    .btn-buat-usulan {
        border-radius: 999px;
        padding: 0.35rem 0.9rem;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease;
    }

    .btn-buat-usulan:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(13, 110, 253, 0.28);
    }

    .jra-panel {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 0.28s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .jra-panel:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.1) !important;
    }

    .jra-header-primary {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    }

    .jra-header-danger {
        background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
    }

    @media (prefers-reduced-motion: reduce) {
        .jra-card,
        .btn-usulkan.has-pending {
            animation: none;
            opacity: 1;
        }
        .jra-card,
        .jra-card::before,
        .jra-icon-badge,
        .jra-count,
        .jra-bg-icon,
        .btn-usulkan,
        .btn-usulkan .btn-arrow,
        .btn-buat-usulan,
        .jra-panel {
            transition: none;
        }
    }
</style>
@endpush
