<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::with('parent')
            ->withCount('arsip')
            ->orderBy('kode')
            ->paginate(15);

        $parentList = Kategori::orderBy('kode')->get();

        return view('kategori.index', compact('kategori', 'parentList'));
    }

    public function create()
    {
        $parentList = Kategori::orderBy('kode')->get();

        return view('kategori.create', compact('parentList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'parent_id' => 'nullable|exists:kategori,id',
            'tingkat' => 'nullable|integer|min:1|max:5',
            'kode' => 'required|unique:kategori,kode|max:30',
            'nama_kategori' => 'required|max:100',
            'deskripsi' => 'nullable|string',
            'retensi_aktif' => 'nullable|integer|min:0|max:100',
            'retensi_inaktif' => 'nullable|integer|min:0|max:100',
            'nasib_akhir' => 'nullable|in:musnah,permanen,dinilai_kembali',
            'keterangan_jra' => 'nullable|string',
        ]);

        if (!isset($validated['tingkat'])) {
            $parent = !empty($validated['parent_id']) ? Kategori::find($validated['parent_id']) : null;
            $validated['tingkat'] = $parent ? min(5, $parent->tingkat + 1) : 1;
        }

        $kategori = Kategori::create($validated);

        DB::table('log_aktivitas')->insert([
            'user_id' => Auth::id(),
            'aktivitas' => 'Tambah Kategori / Klasifikasi',
            'modul' => 'Kategori',
            'keterangan' => 'Menambah klasifikasi: ' . $kategori->kode . ' - ' . $kategori->nama_kategori,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Klasifikasi & JRA berhasil ditambahkan!');
    }

    public function edit(Kategori $kategori)
    {
        $parentList = Kategori::where('id', '!=', $kategori->id)->orderBy('kode')->get();

        return view('kategori.edit', compact('kategori', 'parentList'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $validated = $request->validate([
            'parent_id' => 'nullable|exists:kategori,id|not_in:' . $kategori->id,
            'tingkat' => 'nullable|integer|min:1|max:5',
            'kode' => 'required|unique:kategori,kode,' . $kategori->id . '|max:30',
            'nama_kategori' => 'required|max:100',
            'deskripsi' => 'nullable|string',
            'retensi_aktif' => 'nullable|integer|min:0|max:100',
            'retensi_inaktif' => 'nullable|integer|min:0|max:100',
            'nasib_akhir' => 'nullable|in:musnah,permanen,dinilai_kembali',
            'keterangan_jra' => 'nullable|string',
        ]);

        if (!isset($validated['tingkat'])) {
            $parent = !empty($validated['parent_id']) ? Kategori::find($validated['parent_id']) : null;
            $validated['tingkat'] = $parent ? min(5, $parent->tingkat + 1) : 1;
        }

        $jraChanged = $kategori->retensi_aktif !== ($validated['retensi_aktif'] ?? null)
            || $kategori->retensi_inaktif !== ($validated['retensi_inaktif'] ?? null);

        $kategori->update($validated);

        if ($jraChanged) {
            Arsip::where('kategori_id', $kategori->id)->get()->each(function (Arsip $arsip) {
                $arsip->hitungJadwalRetensi();
                $arsip->saveQuietly();
            });
        }

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Klasifikasi & JRA berhasil diupdate!');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->arsip()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Kategori tidak bisa dihapus karena masih ada arsip yang menggunakan kategori ini!');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
