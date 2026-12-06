@extends('layouts.app-custom')

@section('title', 'Klasifikasi Arsip & JRA')
@section('page-title', 'Klasifikasi Arsip Berjenjang & Jadwal Retensi Arsip (JRA)')

@section('content')
<div class="container-fluid">
    <div class="card mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="mb-0"><i class="bi bi-diagram-2"></i> Skema Klasifikasi Arsip & JRA</h5>
                <small class="text-muted">Kode klasifikasi berjenjang (Primer → Sekunder → Tersier), masa retensi aktif/inaktif, dan nasib akhir.</small>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="bi bi-plus-circle"></i> Tambah Klasifikasi & JRA
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Tingkat / Induk</th>
                            <th>Nama Klasifikasi</th>
                            <th class="text-center">Retensi Aktif</th>
                            <th class="text-center">Retensi Inaktif</th>
                            <th class="text-center">Nasib Akhir</th>
                            <th class="text-center">Arsip</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kategori as $item)
                        <tr>
                            <td><span class="badge bg-primary fs-6">{{ $item->kode }}</span></td>
                            <td>
                                <span class="badge bg-light text-dark border">Tk. {{ $item->tingkat ?? 1 }}</span>
                                @if($item->parent)
                                    <small class="d-block text-muted">Induk: {{ $item->parent->kode }} - {{ $item->parent->nama_kategori }}</small>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $item->nama_kategori }}</strong>
                                @if($item->keterangan_jra)
                                    <small class="d-block text-info">{{ $item->keterangan_jra }}</small>
                                @elseif($item->deskripsi)
                                    <small class="d-block text-muted">{{ $item->deskripsi }}</small>
                                @endif
                            </td>
                            <td class="text-center">{{ $item->retensi_aktif !== null ? $item->retensi_aktif . ' Th' : '-' }}</td>
                            <td class="text-center">{{ $item->retensi_inaktif !== null ? $item->retensi_inaktif . ' Th' : '-' }}</td>
                            <td class="text-center">
                                @if($item->nasib_akhir)
                                    <span class="badge bg-{{ $item->nasib_akhir === 'permanen' ? 'success' : ($item->nasib_akhir === 'dinilai_kembali' ? 'warning text-dark' : 'danger') }}">
                                        {{ $item->nasib_akhir_label }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center"><span class="badge bg-secondary">{{ $item->arsip_count }}</span></td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-warning" onclick='editKategori(@json($item))'><i class="bi bi-pencil"></i></button>
                                    @if($item->arsip_count == 0)
                                        <form action="{{ route('admin.kategori.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus klasifikasi ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada data klasifikasi</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $kategori->links() }}
        </div>
    </div>
</div>

<!-- Modal Create -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-lg"><div class="modal-content">
        <div class="modal-header bg-primary text-white">
            <h5 class="modal-title">Tambah Klasifikasi Arsip & JRA</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf
            <div class="modal-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Klasifikasi <span class="text-danger">*</span></label>
                    <input type="text" name="kode" class="form-control" maxlength="30" placeholder="800 / 800.1" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Induk Klasifikasi (Opsional)</label>
                    <select name="parent_id" class="form-select">
                        <option value="">-- Pokok Masalah Utama (Tingkat 1) --</option>
                        @foreach($parentList as $p)
                            <option value="{{ $p->id }}">{{ $p->kode }} - {{ $p->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Nama Klasifikasi <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kategori" class="form-control" maxlength="100" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Retensi Aktif (Tahun)</label>
                    <input type="number" name="retensi_aktif" class="form-control" min="0" max="100" value="2">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Retensi Inaktif (Tahun)</label>
                    <input type="number" name="retensi_inaktif" class="form-control" min="0" max="100" value="3">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nasib Akhir (JRA)</label>
                    <select name="nasib_akhir" class="form-select">
                        <option value="">-- Pilih --</option>
                        @foreach(\App\Models\Kategori::NASIB_AKHIR as $k => $v)
                            <option value="{{ $k }}">{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Keterangan JRA</label>
                    <input type="text" name="keterangan_jra" class="form-control">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div></div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg"><div class="modal-content">
        <div class="modal-header bg-warning text-dark">
            <h5 class="modal-title">Edit Klasifikasi Arsip & JRA</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form id="editForm" method="POST">
            @csrf @method('PUT')
            <div class="modal-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Klasifikasi <span class="text-danger">*</span></label>
                    <input type="text" name="kode" id="edit_kode" class="form-control" maxlength="30" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Induk Klasifikasi</label>
                    <select name="parent_id" id="edit_parent_id" class="form-select">
                        <option value="">-- Pokok Masalah Utama (Tingkat 1) --</option>
                        @foreach($parentList as $p)
                            <option value="{{ $p->id }}">{{ $p->kode }} - {{ $p->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Nama Klasifikasi <span class="text-danger">*</span></label>
                    <input type="text" name="nama_kategori" id="edit_nama_kategori" class="form-control" maxlength="100" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Retensi Aktif (Tahun)</label>
                    <input type="number" name="retensi_aktif" id="edit_retensi_aktif" class="form-control" min="0" max="100">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Retensi Inaktif (Tahun)</label>
                    <input type="number" name="retensi_inaktif" id="edit_retensi_inaktif" class="form-control" min="0" max="100">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nasib Akhir (JRA)</label>
                    <select name="nasib_akhir" id="edit_nasib_akhir" class="form-select">
                        <option value="">-- Pilih --</option>
                        @foreach(\App\Models\Kategori::NASIB_AKHIR as $k => $v)
                            <option value="{{ $k }}">{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Keterangan JRA</label>
                    <input type="text" name="keterangan_jra" id="edit_keterangan_jra" class="form-control">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning">Update</button>
            </div>
        </form>
    </div></div>
</div>
@endsection

@push('scripts')
<script>
function editKategori(item) {
    document.getElementById('editForm').action = '/admin/kategori/' + item.id;
    document.getElementById('edit_kode').value = item.kode || '';
    document.getElementById('edit_parent_id').value = item.parent_id || '';
    document.getElementById('edit_nama_kategori').value = item.nama_kategori || '';
    document.getElementById('edit_retensi_aktif').value = item.retensi_aktif ?? '';
    document.getElementById('edit_retensi_inaktif').value = item.retensi_inaktif ?? '';
    document.getElementById('edit_nasib_akhir').value = item.nasib_akhir || '';
    document.getElementById('edit_keterangan_jra').value = item.keterangan_jra || '';
    document.getElementById('edit_deskripsi').value = item.deskripsi || '';
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
@endpush
