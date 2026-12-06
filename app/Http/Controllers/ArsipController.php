<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\Kategori;
use App\Services\PrivateFileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ArsipController extends Controller
{
    public function index(Request $request)
    {
        $query = Arsip::with(['kategori', 'user'])->visibleTo(Auth::user());

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('status_arsip')) {
            $query->where('status_arsip', $request->status_arsip);
        }

        if ($request->filled('klasifikasi_keamanan')) {
            $query->where('klasifikasi_keamanan', $request->klasifikasi_keamanan);
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_dokumen', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_dokumen', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_dokumen', 'like', "%{$search}%")
                  ->orWhere('judul', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhere('tags', 'like', "%{$search}%");
            });
        }

        $arsip = $query->latest()->paginate(12)->withQueryString();
        $kategoriList = Kategori::orderBy('kode')->get();

        return view('arsip.index', compact('arsip', 'kategoriList'));
    }

    public function create()
    {
        $kategoriList = Kategori::orderBy('kode')->get();
        $nomorDokumen = $this->generateNomorDokumen();

        return view('arsip.create', compact('kategoriList', 'nomorDokumen'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_dokumen' => 'nullable|max:100',
            'judul' => 'required|max:200',
            'kategori_id' => 'required|exists:kategori,id',
            'tanggal_dokumen' => 'required|date',
            'klasifikasi_keamanan' => 'nullable|in:biasa,terbatas,rahasia,sangat_rahasia',
            'file_dokumen' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240',
            'tags' => 'nullable|max:255',
            'keterangan' => 'nullable|string',
        ], [
            'judul.required' => 'Judul dokumen harus diisi',
            'kategori_id.required' => 'Klasifikasi arsip harus dipilih',
            'tanggal_dokumen.required' => 'Tanggal dokumen harus diisi',
            'file_dokumen.required' => 'File dokumen harus diupload',
            'file_dokumen.mimes' => 'File harus berformat: pdf, doc, docx, xls, xlsx, jpg, jpeg, png',
            'file_dokumen.max' => 'Ukuran file maksimal 10MB',
        ]);

        $kategori = Kategori::find($validated['kategori_id']);

        $data = [
            'nomor_dokumen' => !empty($validated['nomor_dokumen'])
                ? $validated['nomor_dokumen']
                : $this->generateNomorDokumen($kategori),
            'judul' => $validated['judul'],
            'kategori_id' => $validated['kategori_id'],
            'tanggal_dokumen' => $validated['tanggal_dokumen'],
            'klasifikasi_keamanan' => $validated['klasifikasi_keamanan'] ?? 'biasa',
            'status_arsip' => 'aktif',
            'tags' => $validated['tags'] ?? null,
            'keterangan' => $validated['keterangan'] ?? null,
            'user_id' => Auth::id(),
        ];

        try {
            $data['file_dokumen'] = PrivateFileService::store($request->file('file_dokumen'), 'arsip');
        } catch (\Exception $e) {
            Log::error('File upload error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Gagal upload file. Silakan coba lagi.')
                ->withInput();
        }

        $arsip = Arsip::create($data);

        DB::table('log_aktivitas')->insert([
            'user_id' => Auth::id(),
            'aktivitas' => 'Tambah Arsip',
            'modul' => 'Arsip',
            'keterangan' => 'Menambah arsip: ' . $arsip->nomor_dokumen . ' - ' . $arsip->judul . ' [' . $arsip->klasifikasi_keamanan . ']',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->route('arsip.index')
            ->with('success', 'Arsip berhasil ditambahkan dan disimpan secara privat!');
    }

    public function show(Arsip $arsip)
    {
        if (!$arsip->canBeAccessedBy(Auth::user())) {
            abort(403, 'Anda tidak memiliki hak akses terhadap arsip berklasifikasi ' . $arsip->klasifikasi_keamanan_label . '.');
        }

        $arsip->load(['kategori', 'user']);

        return view('arsip.show', compact('arsip'));
    }

    public function edit(Arsip $arsip)
    {
        if (!$arsip->canBeAccessedBy(Auth::user())) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah arsip ini.');
        }

        if (Auth::user()->role !== 'admin' && (int) $arsip->user_id !== (int) Auth::id()) {
            abort(403, 'Hanya Admin atau pembuat arsip yang dapat mengubah data arsip.');
        }

        $kategoriList = Kategori::orderBy('kode')->get();

        return view('arsip.edit', compact('arsip', 'kategoriList'));
    }

    public function update(Request $request, Arsip $arsip)
    {
        if (Auth::user()->role !== 'admin' && (int) $arsip->user_id !== (int) Auth::id()) {
            abort(403, 'Hanya Admin atau pembuat arsip yang dapat mengubah data arsip.');
        }

        $validated = $request->validate([
            'nomor_dokumen' => 'required|max:100',
            'judul' => 'required|max:200',
            'kategori_id' => 'required|exists:kategori,id',
            'tanggal_dokumen' => 'required|date',
            'klasifikasi_keamanan' => 'nullable|in:biasa,terbatas,rahasia,sangat_rahasia',
            'file_dokumen' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240',
            'tags' => 'nullable|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $data = [
            'nomor_dokumen' => $validated['nomor_dokumen'],
            'judul' => $validated['judul'],
            'kategori_id' => $validated['kategori_id'],
            'tanggal_dokumen' => $validated['tanggal_dokumen'],
            'klasifikasi_keamanan' => $validated['klasifikasi_keamanan'] ?? $arsip->klasifikasi_keamanan,
            'tags' => $validated['tags'] ?? null,
            'keterangan' => $validated['keterangan'] ?? null,
        ];

        if ($request->hasFile('file_dokumen')) {
            try {
                $data['file_dokumen'] = PrivateFileService::store($request->file('file_dokumen'), 'arsip');
            } catch (\Exception $e) {
                Log::error('File upload error: ' . $e->getMessage());
                return redirect()->back()
                    ->with('error', 'Gagal upload file. Silakan coba lagi.')
                    ->withInput();
            }
        }

        $arsip->update($data);

        DB::table('log_aktivitas')->insert([
            'user_id' => Auth::id(),
            'aktivitas' => 'Update Arsip',
            'modul' => 'Arsip',
            'keterangan' => 'Mengupdate arsip: ' . $arsip->judul,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->route('arsip.index')
            ->with('success', 'Arsip berhasil diupdate!');
    }

    /**
     * Soft delete arsip (sesuai standar kearsipan: record dan berkas tidak dihapus permanen).
     */
    public function destroy(Request $request, Arsip $arsip)
    {
        if (Auth::user()->role !== 'admin' && (int) $arsip->user_id !== (int) Auth::id()) {
            abort(403, 'Hanya Admin atau pembuat arsip yang dapat menghapus arsip ini.');
        }

        $judul = $arsip->judul;
        $arsip->delete(); // SoftDelete — file & riwayat tetap aman

        DB::table('log_aktivitas')->insert([
            'user_id' => Auth::id(),
            'aktivitas' => 'Soft Delete Arsip',
            'modul' => 'Arsip',
            'keterangan' => 'Menghapus sementara (soft delete) arsip: ' . $judul,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->route('arsip.index')
            ->with('success', 'Arsip dipindahkan ke tempat sampah (soft delete).');
    }

    public function download(Arsip $arsip)
    {
        if (!$arsip->canBeAccessedBy(Auth::user())) {
            abort(403, 'Akses ditolak: arsip berklasifikasi ' . $arsip->klasifikasi_keamanan_label . '.');
        }

        $filepath = PrivateFileService::resolvePath('arsip', $arsip->file_dokumen);

        if (!$filepath) {
            return redirect()->back()->with('error', 'File tidak ditemukan!');
        }

        return response()->download($filepath);
    }

    private function generateNomorDokumen(?Kategori $kategori = null): string
    {
        $tahun = date('Y');
        $romawi = PrivateFileService::romanMonth((int) date('n'));
        $kodeKlas = $kategori?->kode ?? 'ARS';
        $kodeUnit = Auth::user()?->kode_unit_resolved ?? 'TU';

        $count = Arsip::withTrashed()->whereYear('created_at', $tahun)->count() + 1;

        return str_pad($count, 4, '0', STR_PAD_LEFT) . '/' . $kodeKlas . '/' . $kodeUnit . '/' . $romawi . '/' . $tahun;
    }
}
