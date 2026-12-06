<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\SuratMasuk;
use App\Services\PrivateFileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SuratMasukController extends Controller
{
    public function index(Request $request)
    {
        $query = SuratMasuk::with(['user', 'kategori'])->visibleTo(Auth::user());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_terima', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_terima', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_agenda', 'like', "%{$search}%")
                  ->orWhere('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('pengirim', 'like', "%{$search}%")
                  ->orWhere('perihal', 'like', "%{$search}%");
            });
        }

        $suratMasuk = $query->latest()->paginate(10)->withQueryString();

        return view('surat-masuk.index', compact('suratMasuk'));
    }

    public function create()
    {
        $nomorAgenda = $this->generateNomorAgenda();
        $kategoriList = Kategori::orderBy('kode')->get();

        return view('surat-masuk.create', compact('nomorAgenda', 'kategoriList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_agenda' => 'required|unique:surat_masuk,nomor_agenda|max:50',
            'nomor_surat' => 'required|max:100',
            'tanggal_surat' => 'required|date',
            'tanggal_terima' => 'required|date',
            'pengirim' => 'required|max:200',
            'perihal' => 'required|string',
            'kategori_id' => 'nullable|exists:kategori,id',
            'prioritas' => 'required|in:biasa,penting,segera',
            'sifat' => 'required|in:biasa,rahasia,sangat_rahasia',
            'keterangan' => 'nullable|string',
            'file_surat' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        $data = [
            'nomor_agenda' => $validated['nomor_agenda'],
            'nomor_surat' => $validated['nomor_surat'],
            'tanggal_surat' => $validated['tanggal_surat'],
            'tanggal_terima' => $validated['tanggal_terima'],
            'pengirim' => $validated['pengirim'],
            'perihal' => $validated['perihal'],
            'kategori_id' => $validated['kategori_id'] ?? null,
            'prioritas' => $validated['prioritas'],
            'sifat' => $validated['sifat'],
            'keterangan' => $validated['keterangan'] ?? null,
            'user_id' => Auth::id(),
            'status' => 'pending',
        ];

        if ($request->hasFile('file_surat')) {
            try {
                $data['file_surat'] = PrivateFileService::store($request->file('file_surat'), 'surat_masuk');
            } catch (\Exception $e) {
                Log::error('File upload error: ' . $e->getMessage());
                return redirect()->back()->with('error', 'Gagal upload file.')->withInput();
            }
        }

        $surat = SuratMasuk::create($data);

        DB::table('log_aktivitas')->insert([
            'user_id' => Auth::id(),
            'aktivitas' => 'Tambah Surat Masuk',
            'modul' => 'Surat Masuk',
            'keterangan' => 'Menambah surat masuk nomor: ' . $surat->nomor_agenda,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->route('surat-masuk.index')
            ->with('success', 'Surat masuk berhasil ditambahkan!');
    }

    public function show(SuratMasuk $suratMasuk)
    {
        if (!$suratMasuk->canBeAccessedBy(Auth::user())) {
            abort(403, 'Akses ditolak: surat masuk ini bersifat ' . strtoupper($suratMasuk->sifat) . '.');
        }

        $suratMasuk->load(['user', 'kategori', 'disposisi.kepadaUser', 'disposisi.dariUser']);

        return view('surat-masuk.show', compact('suratMasuk'));
    }

    public function edit(SuratMasuk $suratMasuk)
    {
        if (Auth::user()->role !== 'admin' && (int) $suratMasuk->user_id !== (int) Auth::id()) {
            abort(403, 'Hanya Admin atau pembuat data yang dapat mengubah surat masuk ini.');
        }

        $kategoriList = Kategori::orderBy('kode')->get();

        return view('surat-masuk.edit', compact('suratMasuk', 'kategoriList'));
    }

    public function update(Request $request, SuratMasuk $suratMasuk)
    {
        if (Auth::user()->role !== 'admin' && (int) $suratMasuk->user_id !== (int) Auth::id()) {
            abort(403, 'Hanya Admin atau pembuat data yang dapat mengubah surat masuk ini.');
        }

        $validated = $request->validate([
            'nomor_agenda' => 'required|unique:surat_masuk,nomor_agenda,' . $suratMasuk->id . '|max:50',
            'nomor_surat' => 'required|max:100',
            'tanggal_surat' => 'required|date',
            'tanggal_terima' => 'required|date',
            'pengirim' => 'required|max:200',
            'perihal' => 'required|string',
            'kategori_id' => 'nullable|exists:kategori,id',
            'prioritas' => 'required|in:biasa,penting,segera',
            'sifat' => 'required|in:biasa,rahasia,sangat_rahasia',
            'keterangan' => 'nullable|string',
            'file_surat' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        $data = collect($validated)->except(['file_surat'])->toArray();

        if ($request->hasFile('file_surat')) {
            try {
                $data['file_surat'] = PrivateFileService::store($request->file('file_surat'), 'surat_masuk');
            } catch (\Exception $e) {
                Log::error('File upload error: ' . $e->getMessage());
                return redirect()->back()->with('error', 'Gagal upload file.')->withInput();
            }
        }

        $suratMasuk->update($data);

        DB::table('log_aktivitas')->insert([
            'user_id' => Auth::id(),
            'aktivitas' => 'Update Surat Masuk',
            'modul' => 'Surat Masuk',
            'keterangan' => 'Mengupdate surat masuk nomor: ' . $suratMasuk->nomor_agenda,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->route('surat-masuk.index')
            ->with('success', 'Surat masuk berhasil diupdate!');
    }

    public function destroy(Request $request, SuratMasuk $suratMasuk)
    {
        if (Auth::user()->role !== 'admin' && (int) $suratMasuk->user_id !== (int) Auth::id()) {
            abort(403, 'Hanya Admin atau pembuat data yang dapat menghapus surat masuk ini.');
        }

        $nomorAgenda = $suratMasuk->nomor_agenda;
        $suratMasuk->delete(); // Soft delete

        DB::table('log_aktivitas')->insert([
            'user_id' => Auth::id(),
            'aktivitas' => 'Soft Delete Surat Masuk',
            'modul' => 'Surat Masuk',
            'keterangan' => 'Menghapus sementara surat masuk nomor: ' . $nomorAgenda,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->route('surat-masuk.index')
            ->with('success', 'Surat masuk dipindahkan ke tempat sampah (soft delete).');
    }

    public function download(SuratMasuk $suratMasuk)
    {
        if (!$suratMasuk->canBeAccessedBy(Auth::user())) {
            abort(403, 'Akses ditolak: surat masuk ini bersifat ' . strtoupper($suratMasuk->sifat) . '.');
        }

        $filepath = PrivateFileService::resolvePath('surat_masuk', $suratMasuk->file_surat);
        if (!$filepath) {
            return redirect()->back()->with('error', 'File tidak ditemukan!');
        }

        return response()->download($filepath);
    }

    private function generateNomorAgenda(): string
    {
        $tahun = date('Y');
        $bulan = date('m');
        $count = SuratMasuk::withTrashed()
            ->whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->count() + 1;

        return 'AG-' . $tahun . $bulan . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
