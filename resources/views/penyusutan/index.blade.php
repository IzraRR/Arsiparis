@extends('layouts.app-custom')

@section('title', 'Penyusutan Arsip & JRA')
@section('page-title', 'Penyusutan Arsip & Monitoring JRA')

@section('content')
<div class="container-fluid">
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-start border-4 border-primary shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Jatuh Tempo Pindah (Inaktif)</small>
                        <h3 class="text-primary fw-bold mb-0">{{ $jatuhTempo['pindah'] }}</h3>
                    </div>
                    @if(in_array(auth()->user()->role, ['admin', 'pimpinan']))
                        <a href="{{ route('penyusutan.create', ['jenis' => 'pemindahan']) }}" class="btn btn-sm btn-outline-primary">Usulkan</a>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-start border-4 border-danger shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Jatuh Tempo Musnah</small>
                        <h3 class="text-danger fw-bold mb-0">{{ $jatuhTempo['musnah'] }}</h3>
                    </div>
                    @if(in_array(auth()->user()->role, ['admin', 'pimpinan']))
                        <a href="{{ route('penyusutan.create', ['jenis' => 'pemusnahan']) }}" class="btn btn-sm btn-outline-danger">Usulkan</a>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-start border-4 border-success shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Jatuh Tempo Serah (Statis)</small>
                        <h3 class="text-success fw-bold mb-0">{{ $jatuhTempo['serah'] }}</h3>
                    </div>
                    @if(in_array(auth()->user()->role, ['admin', 'pimpinan']))
                        <a href="{{ route('penyusutan.create', ['jenis' => 'penyerahan']) }}" class="btn btn-sm btn-outline-success">Usulkan</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold"><i class="bi bi-hourglass-split"></i> Daftar Usulan Penyusutan</h6>
            @if(in_array(auth()->user()->role, ['admin', 'pimpinan']))
                <a href="{{ route('penyusutan.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-circle"></i> Buat Usulan</a>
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
                            <td><a href="{{ route('penyusutan.show', $p) }}" class="btn btn-sm btn-info"><i class="bi bi-eye"></i> Detail</a></td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada usulan penyusutan</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white"><h6 class="mb-0">Arsip Aktif Jatuh Tempo Inaktif</h6></div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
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
            <div class="card shadow-sm">
                <div class="card-header bg-danger text-white"><h6 class="mb-0">Arsip Inaktif Jatuh Tempo Nasib Akhir</h6></div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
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
