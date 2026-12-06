<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\SuratKeluar;
use App\Models\User;
use App\Services\PrivateFileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SuratKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = SuratKeluar::with(['user', 'kategori', 'verifikator'])->visibleTo(Auth::user());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('status_verifikasi')) {
            $query->where('status_verifikasi', $request->status_verifikasi);
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_surat', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_surat', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('tujuan', 'like', "%{$search}%")
                  ->orWhere('perihal', 'like', "%{$search}%")
                  ->orWhere('penandatangan', 'like', "%{$search}%");
            });
        }

        $suratKeluar = $query->latest()->paginate(10)->withQueryString();

        return view('surat-keluar.index', compact('suratKeluar'));
    }

    public function create()
    {
        $kategoriList = Kategori::orderBy('kode')->get();
        $nomorSurat = $this->generateNomorSurat(null, Auth::user());

        return view('surat-keluar.create', compact('nomorSurat', 'kategoriList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_surat' => 'nullable|unique:surat_keluar,nomor_surat|max:100',
            'tanggal_surat' => 'required|date',
            'tujuan' => 'required|max:200',
            'perihal' => 'required|string',
            'kategori_id' => 'required|exists:kategori,id',
            'lampiran' => 'nullable|string|max:255',
            'penandatangan' => 'required|max:100',
            'prioritas' => 'required|in:biasa,penting,segera',
            'sifat' => 'required|in:biasa,rahasia,sangat_rahasia',
            'keterangan' => 'nullable|string',
            'file_surat' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        $kategori = Kategori::findOrFail($validated['kategori_id']);

        $surat = DB::transaction(function () use ($request, $validated, $kategori) {
            $nomor = !empty($validated['nomor_surat'])
                ? $validated['nomor_surat']
                : $this->generateNomorSurat($kategori, Auth::user());

            $data = [
                'nomor_surat' => $nomor,
                'tanggal_surat' => $validated['tanggal_surat'],
                'tujuan' => $validated['tujuan'],
                'perihal' => $validated['perihal'],
                'kategori_id' => $validated['kategori_id'],
                'lampiran' => $validated['lampiran'] ?? null,
                'penandatangan' => $validated['penandatangan'],
                'prioritas' => $validated['prioritas'],
                'sifat' => $validated['sifat'],
                'keterangan' => $validated['keterangan'] ?? null,
                'user_id' => Auth::id(),
                'status' => 'draft',
                'status_verifikasi' => 'draft',
            ];

            if ($request->hasFile('file_surat')) {
                $data['file_surat'] = PrivateFileService::store($request->file('file_surat'), 'surat_keluar');
            }

            return SuratKeluar::create($data);
        });

        DB::table('log_aktivitas')->insert([
            'user_id' => Auth::id(),
            'aktivitas' => 'Tambah Surat Keluar',
            'modul' => 'Surat Keluar',
            'keterangan' => 'Menambah surat keluar nomor: ' . $surat->nomor_surat,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->route('surat-keluar.show', $surat)
            ->with('success', 'Surat keluar berhasil dibuat dengan nomor berbasis klasifikasi & unit kerja!');
    }

    public function show(SuratKeluar $suratKeluar)
    {
        if (!$suratKeluar->canBeAccessedBy(Auth::user())) {
            abort(403, 'Akses ditolak: surat keluar ini bersifat ' . strtoupper($suratKeluar->sifat) . '.');
        }

        $suratKeluar->load(['user', 'kategori', 'verifikator', 'approver']);

        return view('surat-keluar.show', compact('suratKeluar'));
    }

    public function edit(SuratKeluar $suratKeluar)
    {
        if (Auth::user()->role !== 'admin' && (int) $suratKeluar->user_id !== (int) Auth::id()) {
            abort(403, 'Hanya Admin atau pembuat surat yang dapat mengubah draft surat ini.');
        }

        $kategoriList = Kategori::orderBy('kode')->get();

        return view('surat-keluar.edit', compact('suratKeluar', 'kategoriList'));
    }

    public function update(Request $request, SuratKeluar $suratKeluar)
    {
        if (Auth::user()->role !== 'admin' && (int) $suratKeluar->user_id !== (int) Auth::id()) {
            abort(403, 'Hanya Admin atau pembuat surat yang dapat mengubah surat ini.');
        }

        $validated = $request->validate([
            'nomor_surat' => 'required|unique:surat_keluar,nomor_surat,' . $suratKeluar->id . '|max:100',
            'tanggal_surat' => 'required|date',
            'tujuan' => 'required|max:200',
            'perihal' => 'required|string',
            'kategori_id' => 'nullable|exists:kategori,id',
            'lampiran' => 'nullable|string|max:255',
            'penandatangan' => 'required|max:100',
            'prioritas' => 'required|in:biasa,penting,segera',
            'sifat' => 'required|in:biasa,rahasia,sangat_rahasia',
            'keterangan' => 'nullable|string',
            'file_surat' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        $data = collect($validated)->except(['file_surat'])->toArray();

        if ($request->hasFile('file_surat')) {
            try {
                $data['file_surat'] = PrivateFileService::store($request->file('file_surat'), 'surat_keluar');
            } catch (\Exception $e) {
                Log::error('File upload error: ' . $e->getMessage());
                return redirect()->back()->with('error', 'Gagal upload file.')->withInput();
            }
        }

        $suratKeluar->update($data);

        DB::table('log_aktivitas')->insert([
            'user_id' => Auth::id(),
            'aktivitas' => 'Update Surat Keluar',
            'modul' => 'Surat Keluar',
            'keterangan' => 'Mengupdate surat keluar nomor: ' . $suratKeluar->nomor_surat,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->route('surat-keluar.index')
            ->with('success', 'Surat keluar berhasil diupdate!');
    }

    public function destroy(Request $request, SuratKeluar $suratKeluar)
    {
        if (Auth::user()->role !== 'admin' && (int) $suratKeluar->user_id !== (int) Auth::id()) {
            abort(403, 'Hanya Admin atau pembuat surat yang dapat menghapus surat ini.');
        }

        $nomorSurat = $suratKeluar->nomor_surat;
        $suratKeluar->delete(); // Soft delete

        DB::table('log_aktivitas')->insert([
            'user_id' => Auth::id(),
            'aktivitas' => 'Soft Delete Surat Keluar',
            'modul' => 'Surat Keluar',
            'keterangan' => 'Menghapus sementara surat keluar nomor: ' . $nomorSurat,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->route('surat-keluar.index')
            ->with('success', 'Surat keluar dipindahkan ke tempat sampah (soft delete).');
    }

    public function download(SuratKeluar $suratKeluar)
    {
        if (!$suratKeluar->canBeAccessedBy(Auth::user())) {
            abort(403, 'Akses ditolak: surat keluar ini bersifat ' . strtoupper($suratKeluar->sifat) . '.');
        }

        $filepath = PrivateFileService::resolvePath('surat_keluar', $suratKeluar->file_surat);
        if (!$filepath) {
            return redirect()->back()->with('error', 'File tidak ditemukan!');
        }

        return response()->download($filepath);
    }

    /**
     * Tahap 1 Verifikasi Berjenjang: Pengajuan draft untuk diperiksa verifikator.
     */
    public function ajukanVerifikasi(Request $request, SuratKeluar $suratKeluar)
    {
        if (Auth::user()->role !== 'admin' && (int) $suratKeluar->user_id !== (int) Auth::id()) {
            abort(403, 'Hanya pembuat surat atau Admin yang dapat mengajukan verifikasi.');
        }

        if (!in_array($suratKeluar->status_verifikasi, ['draft', 'ditolak'], true)) {
            return redirect()->back()->with('error', 'Surat tidak dalam status draft/revisi.');
        }

        $suratKeluar->update([
            'status_verifikasi' => 'menunggu_verifikasi',
            'catatan_verifikasi' => null,
        ]);

        DB::table('log_aktivitas')->insert([
            'user_id' => Auth::id(),
            'aktivitas' => 'Ajukan Verifikasi Surat Keluar',
            'modul' => 'Surat Keluar',
            'keterangan' => 'Mengajukan verifikasi surat keluar nomor: ' . $suratKeluar->nomor_surat,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Surat diajukan ke tahap verifikasi (pemeriksa).');
    }

    /**
     * Tahap 2 Verifikasi Berjenjang: Pemeriksa (Admin/Verifikator) memverifikasi/paraf sebelum Pimpinan.
     */
    public function verifikasi(Request $request, SuratKeluar $suratKeluar)
    {
        if (!in_array(Auth::user()->role, ['admin', 'pimpinan'], true)) {
            abort(403, 'Hanya Pemeriksa (Admin/Pimpinan) yang berwenang memverifikasi surat keluar.');
        }

        if ($suratKeluar->status_verifikasi !== 'menunggu_verifikasi') {
            return redirect()->back()->with('error', 'Surat belum diajukan untuk verifikasi.');
        }

        $suratKeluar->update([
            'status_verifikasi' => 'diverifikasi',
            'verifikator_id' => Auth::id(),
            'verified_at' => now(),
            'catatan_verifikasi' => $request->input('catatan_verifikasi'),
        ]);

        DB::table('log_aktivitas')->insert([
            'user_id' => Auth::id(),
            'aktivitas' => 'Verifikasi Surat Keluar',
            'modul' => 'Surat Keluar',
            'keterangan' => 'Memverifikasi (paraf) surat keluar nomor: ' . $suratKeluar->nomor_surat,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Surat telah diverifikasi (diparaf) dan siap disetujui Pimpinan.');
    }

    /**
     * Penolakan pada tahap verifikasi atau persetujuan (dikembalikan untuk revisi).
     */
    public function tolak(Request $request, SuratKeluar $suratKeluar)
    {
        if (!in_array(Auth::user()->role, ['admin', 'pimpinan'], true)) {
            abort(403, 'Anda tidak berwenang menolak surat keluar.');
        }

        $suratKeluar->update([
            'status_verifikasi' => 'ditolak',
            'verifikator_id' => Auth::id(),
            'catatan_verifikasi' => $request->input('catatan_verifikasi', 'Perlu revisi'),
        ]);

        DB::table('log_aktivitas')->insert([
            'user_id' => Auth::id(),
            'aktivitas' => 'Tolak Surat Keluar',
            'modul' => 'Surat Keluar',
            'keterangan' => 'Menolak/mengembalikan surat keluar nomor: ' . $suratKeluar->nomor_surat,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Surat dikembalikan kepada pembuat untuk revisi.');
    }

    /**
     * Tahap 3 Verifikasi Berjenjang: Persetujuan akhir khusus Pimpinan (harus sudah diverifikasi).
     */
    public function approve(Request $request, SuratKeluar $suratKeluar)
    {
        if (Auth::user()->role !== 'pimpinan') {
            abort(403, 'Hanya Pimpinan yang berwenang memberikan persetujuan akhir (approve) surat keluar.');
        }

        if ($suratKeluar->status !== 'draft') {
            return redirect()->back()->with('error', 'Surat sudah disetujui sebelumnya!');
        }

        if ($suratKeluar->status_verifikasi !== 'diverifikasi') {
            return redirect()->back()->with('error', 'Surat harus melewati tahap verifikasi terlebih dahulu sebelum disetujui Pimpinan.');
        }

        $suratKeluar->update([
            'status' => 'approved',
            'status_verifikasi' => 'disetujui',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        DB::table('log_aktivitas')->insert([
            'user_id' => Auth::id(),
            'aktivitas' => 'Approve Surat Keluar',
            'modul' => 'Surat Keluar',
            'keterangan' => 'Pimpinan menyetujui surat keluar nomor: ' . $suratKeluar->nomor_surat,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Surat berhasil disetujui Pimpinan!');
    }

    public function sent(Request $request, SuratKeluar $suratKeluar)
    {
        if (!in_array(Auth::user()->role, ['admin', 'pimpinan'], true) && (int) $suratKeluar->user_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak berwenang menandai surat ini sebagai terkirim.');
        }

        if ($suratKeluar->status !== 'approved') {
            return redirect()->back()->with('error', 'Surat harus disetujui Pimpinan terlebih dahulu!');
        }

        $suratKeluar->update(['status' => 'sent']);

        DB::table('log_aktivitas')->insert([
            'user_id' => Auth::id(),
            'aktivitas' => 'Kirim Surat Keluar',
            'modul' => 'Surat Keluar',
            'keterangan' => 'Menandai surat keluar nomor: ' . $suratKeluar->nomor_surat . ' sebagai terkirim',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Surat ditandai sebagai terkirim!');
    }

    /**
     * Penomoran naskah dinas berbasis Kode Klasifikasi & Kode Unit Kerja:
     * {urut}/{kode_klasifikasi}/{kode_unit}/{bulan_romawi}/{tahun}
     */
    public function generateNomorSurat(?Kategori $kategori = null, ?User $user = null): string
    {
        $tahun = date('Y');
        $romawi = PrivateFileService::romanMonth((int) date('n'));
        $kodeKlas = $kategori?->kode ?? '000';
        $kodeUnit = ($user ?? Auth::user())?->kode_unit_resolved ?? 'TU';

        $seq = SuratKeluar::withTrashed()
            ->whereYear('tanggal_surat', $tahun)
            ->count() + 1;

        do {
            $nomor = str_pad($seq, 3, '0', STR_PAD_LEFT) . '/' . $kodeKlas . '/' . $kodeUnit . '/' . $romawi . '/' . $tahun;
            $seq++;
        } while (SuratKeluar::withTrashed()->where('nomor_surat', $nomor)->exists());

        return $nomor;
    }
}
