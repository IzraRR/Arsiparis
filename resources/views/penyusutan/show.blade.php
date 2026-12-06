@extends('layouts.app-custom')

@section('title', 'Detail Penyusutan')
@section('page-title', 'Detail ' . $penyusutan->jenis_label)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
        <a href="{{ route('penyusutan.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        <div class="d-flex gap-2">
            @if($penyusutan->status === 'diajukan' && in_array(auth()->user()->role, ['pimpinan', 'admin']))
                <form action="{{ route('penyusutan.approve', $penyusutan) }}" method="POST">
                    @csrf
                    <button class="btn btn-success"><i class="bi bi-check-circle"></i> Setujui</button>
                </form>
                <form action="{{ route('penyusutan.reject', $penyusutan) }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-danger"><i class="bi bi-x-circle"></i> Tolak</button>
                </form>
            @endif
            @if($penyusutan->status === 'disetujui' && in_array(auth()->user()->role, ['admin', 'pimpinan']))
                <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#eksekusiModal">
                    <i class="bi bi-file-earmark-check"></i> Laksanakan & Terbitkan Berita Acara
                </button>
            @endif
            @if($penyusutan->status === 'selesai')
                <a href="{{ route('penyusutan.berita-acara-pdf', $penyusutan) }}" class="btn btn-danger">
                    <i class="bi bi-file-earmark-pdf"></i> Cetak Berita Acara (PDF)
                </a>
            @endif
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between">
            <h5 class="mb-0">{{ $penyusutan->nomor }} — {{ $penyusutan->jenis_label }}</h5>
            <span class="badge bg-light text-dark">{{ $penyusutan->status_label }}</span>
        </div>
        <div class="card-body row g-3">
            <div class="col-md-3"><small class="text-muted d-block">Tanggal Usul</small><strong>{{ $penyusutan->tanggal_usul?->format('d/m/Y') }}</strong></div>
            <div class="col-md-3"><small class="text-muted d-block">Pengusul</small><strong>{{ $penyusutan->pengusul?->name }}</strong></div>
            <div class="col-md-3"><small class="text-muted d-block">Disetujui Oleh</small><strong>{{ $penyusutan->penyetuju?->name ?? '-' }}</strong></div>
            <div class="col-md-3"><small class="text-muted d-block">Berita Acara</small><strong>{{ $penyusutan->nomor_berita_acara ?? '-' }}</strong></div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-light"><h6 class="mb-0 fw-bold">Daftar Arsip ({{ $penyusutan->arsip->count() }} item)</h6></div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light"><tr><th>No</th><th>Klasifikasi</th><th>No. Dokumen</th><th>Judul</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach($penyusutan->arsip as $i => $a)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><span class="badge bg-primary">{{ $a->kategori?->kode }}</span></td>
                        <td>{{ $a->nomor_dokumen }}</td>
                        <td>{{ $a->judul }}</td>
                        <td><span class="badge bg-{{ $a->status_arsip_color }}">{{ $a->status_arsip_label }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="eksekusiModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <form action="{{ route('penyusutan.eksekusi', $penyusutan) }}" method="POST">
            @csrf
            <div class="modal-header bg-dark text-white"><h5 class="modal-title">Terbitkan Berita Acara</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nomor Berita Acara <span class="text-danger">*</span></label>
                    <input type="text" name="nomor_berita_acara" class="form-control" required placeholder="000.5/BA-{{ $penyusutan->id }}/{{ date('Y') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Tanggal Pelaksanaan <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_pelaksanaan" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-dark">Laksanakan</button></div>
        </form>
    </div></div>
</div>
@endsection
