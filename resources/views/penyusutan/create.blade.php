@extends('layouts.app-custom')

@section('title', 'Buat Usulan Penyusutan')
@section('page-title', 'Buat Usulan ' . \App\Models\Penyusutan::JENIS[$jenis])

@section('content')
<div class="container-fluid">
    <ul class="nav nav-pills mb-3">
        @foreach(\App\Models\Penyusutan::JENIS as $k => $v)
            <li class="nav-item">
                <a class="nav-link {{ $jenis === $k ? 'active' : '' }}" href="{{ route('penyusutan.create', ['jenis' => $k]) }}">{{ $v }}</a>
            </li>
        @endforeach
    </ul>

    <form action="{{ route('penyusutan.store') }}" method="POST">
        @csrf
        <input type="hidden" name="jenis" value="{{ $jenis }}">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white"><h6 class="mb-0">Informasi Usulan</h6></div>
            <div class="card-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">Nomor Usulan <span class="text-danger">*</span></label>
                    <input type="text" name="nomor" class="form-control" value="{{ old('nomor', $nomor) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Usul <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_usul" class="form-control" value="{{ old('tanggal_usul', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Lokasi / Lembaga Tujuan</label>
                    <input type="text" name="lokasi_tujuan" class="form-control" value="{{ old('lokasi_tujuan') }}" placeholder="Record Center / Lembaga Kearsipan">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Keterangan / Pertimbangan</label>
                    <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan') }}</textarea>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light"><h6 class="mb-0 fw-bold">Pilih Arsip Kandidat ({{ $kandidatArsip->count() }})</h6></div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th width="5%">Pilih</th><th>Klasifikasi</th><th>No. Dokumen</th><th>Judul</th><th>Status</th><th>Jatuh Tempo</th></tr>
                    </thead>
                    <tbody>
                        @forelse($kandidatArsip as $a)
                        <tr>
                            <td><input type="checkbox" name="arsip_ids[]" value="{{ $a->id }}" class="form-check-input"></td>
                            <td><span class="badge bg-primary">{{ $a->kategori?->kode }}</span></td>
                            <td>{{ $a->nomor_dokumen }}</td>
                            <td>{{ $a->judul }}</td>
                            <td>{{ $a->status_arsip_label }}</td>
                            <td>{{ ($jenis === 'pemindahan' ? $a->tanggal_inaktif : $a->tanggal_nasib_akhir)?->format('d/m/Y') ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada kandidat arsip.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('penyusutan.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" name="langsung_ajukan" value="1" class="btn btn-primary">Simpan & Ajukan</button>
        </div>
    </form>
</div>
@endsection
