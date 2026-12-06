<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\Penyusutan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenyusutanController extends Controller
{
    public function index(Request $request)
    {
        $query = Penyusutan::with(['pengusul', 'penyetuju'])->withCount('arsip');

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $penyusutan = $query->latest()->paginate(12)->withQueryString();

        $jatuhTempo = [
            'pindah' => Arsip::jatuhTempoInaktif()->bebasPenyusutan()->count(),
            'musnah' => Arsip::jatuhTempoNasibAkhir('musnah')->bebasPenyusutan()->count(),
            'serah' => Arsip::jatuhTempoNasibAkhir('permanen')->bebasPenyusutan()->count(),
        ];

        $arsipJatuhTempoInaktif = Arsip::with('kategori')
            ->jatuhTempoInaktif()->bebasPenyusutan()->orderBy('tanggal_inaktif')->take(20)->get();

        $arsipJatuhTempoAkhir = Arsip::with('kategori')
            ->jatuhTempoNasibAkhir()->bebasPenyusutan()->orderBy('tanggal_nasib_akhir')->take(20)->get();

        return view('penyusutan.index', compact(
            'penyusutan',
            'jatuhTempo',
            'arsipJatuhTempoInaktif',
            'arsipJatuhTempoAkhir'
        ));
    }

    public function create(Request $request)
    {
        if (!in_array(Auth::user()->role, ['admin', 'pimpinan'], true)) {
            abort(403, 'Hanya Admin atau Pimpinan yang dapat membuat usulan penyusutan arsip.');
        }

        $jenis = in_array($request->jenis, ['pemindahan', 'pemusnahan', 'penyerahan'], true)
            ? $request->jenis
            : 'pemindahan';

        $nomor = Penyusutan::generateNomor($jenis);

        $kandidatQuery = Arsip::with('kategori')->bebasPenyusutan();
        if ($jenis === 'pemindahan') {
            $kandidatQuery->where('status_arsip', 'aktif')->orderBy('tanggal_inaktif');
        } elseif ($jenis === 'pemusnahan') {
            $kandidatQuery->where('status_arsip', 'inaktif')
                ->whereHas('kategori', fn ($q) => $q->whereIn('nasib_akhir', ['musnah', 'dinilai_kembali']))
                ->orderBy('tanggal_nasib_akhir');
        } else {
            $kandidatQuery->where('status_arsip', 'inaktif')
                ->whereHas('kategori', fn ($q) => $q->whereIn('nasib_akhir', ['permanen', 'dinilai_kembali']))
                ->orderBy('tanggal_nasib_akhir');
        }

        $kandidatArsip = $kandidatQuery->get();

        return view('penyusutan.create', compact('jenis', 'nomor', 'kandidatArsip'));
    }

    public function store(Request $request)
    {
        if (!in_array(Auth::user()->role, ['admin', 'pimpinan'], true)) {
            abort(403);
        }

        $validated = $request->validate([
            'nomor' => 'required|max:60|unique:penyusutan,nomor',
            'jenis' => 'required|in:pemindahan,pemusnahan,penyerahan',
            'tanggal_usul' => 'required|date',
            'lokasi_tujuan' => 'nullable|string|max:200',
            'keterangan' => 'nullable|string',
            'arsip_ids' => 'required|array|min:1',
            'arsip_ids.*' => 'exists:arsip,id',
            'langsung_ajukan' => 'nullable|boolean',
        ]);

        $status = $request->boolean('langsung_ajukan', true) ? 'diajukan' : 'draft';

        $penyusutan = DB::transaction(function () use ($validated, $status) {
            $p = Penyusutan::create([
                'nomor' => $validated['nomor'],
                'jenis' => $validated['jenis'],
                'tanggal_usul' => $validated['tanggal_usul'],
                'lokasi_tujuan' => $validated['lokasi_tujuan'] ?? null,
                'keterangan' => $validated['keterangan'] ?? null,
                'status' => $status,
                'diusulkan_oleh' => Auth::id(),
            ]);

            $p->arsip()->sync($validated['arsip_ids']);

            return $p;
        });

        DB::table('log_aktivitas')->insert([
            'user_id' => Auth::id(),
            'aktivitas' => 'Usulan ' . $penyusutan->jenis_label,
            'modul' => 'Penyusutan',
            'keterangan' => 'Usulan ' . $penyusutan->nomor . ' (' . count($validated['arsip_ids']) . ' arsip)',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->route('penyusutan.show', $penyusutan)
            ->with('success', 'Usulan penyusutan arsip berhasil disimpan!');
    }

    public function show(Penyusutan $penyusutan)
    {
        $penyusutan->load(['arsip.kategori', 'pengusul', 'penyetuju']);

        return view('penyusutan.show', compact('penyusutan'));
    }

    public function approve(Request $request, Penyusutan $penyusutan)
    {
        if (!in_array(Auth::user()->role, ['pimpinan', 'admin'], true)) {
            abort(403, 'Hanya Pimpinan atau Admin yang berwenang menyetujui usulan penyusutan.');
        }

        $penyusutan->update([
            'status' => 'disetujui',
            'disetujui_oleh' => Auth::id(),
            'tanggal_persetujuan' => now(),
            'catatan_persetujuan' => $request->input('catatan_persetujuan'),
        ]);

        DB::table('log_aktivitas')->insert([
            'user_id' => Auth::id(),
            'aktivitas' => 'Setujui Penyusutan',
            'modul' => 'Penyusutan',
            'keterangan' => 'Menyetujui usulan penyusutan: ' . $penyusutan->nomor,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->route('penyusutan.show', $penyusutan)
            ->with('success', 'Usulan penyusutan disetujui! Silakan terbitkan Berita Acara pelaksanaan.');
    }

    public function reject(Request $request, Penyusutan $penyusutan)
    {
        if (!in_array(Auth::user()->role, ['pimpinan', 'admin'], true)) {
            abort(403);
        }

        $penyusutan->update([
            'status' => 'ditolak',
            'disetujui_oleh' => Auth::id(),
            'tanggal_persetujuan' => now(),
            'catatan_persetujuan' => $request->input('catatan_persetujuan'),
        ]);

        return redirect()->route('penyusutan.show', $penyusutan)
            ->with('success', 'Usulan penyusutan ditolak.');
    }

    public function eksekusi(Request $request, Penyusutan $penyusutan)
    {
        if (!in_array(Auth::user()->role, ['admin', 'pimpinan'], true)) {
            abort(403);
        }

        if ($penyusutan->status !== 'disetujui') {
            return redirect()->back()->with('error', 'Usulan harus disetujui terlebih dahulu sebelum dilaksanakan.');
        }

        $validated = $request->validate([
            'nomor_berita_acara' => 'required|string|max:100',
            'tanggal_pelaksanaan' => 'required|date',
        ]);

        DB::transaction(function () use ($penyusutan, $validated) {
            $penyusutan->update([
                'status' => 'selesai',
                'nomor_berita_acara' => $validated['nomor_berita_acara'],
                'tanggal_pelaksanaan' => $validated['tanggal_pelaksanaan'],
            ]);

            $targetStatus = match ($penyusutan->jenis) {
                'pemindahan' => 'inaktif',
                'pemusnahan' => 'musnah',
                'penyerahan' => 'statis',
            };

            foreach ($penyusutan->arsip as $arsip) {
                $arsip->update(['status_arsip' => $targetStatus]);
            }
        });

        DB::table('log_aktivitas')->insert([
            'user_id' => Auth::id(),
            'aktivitas' => 'Berita Acara ' . $penyusutan->jenis_label,
            'modul' => 'Penyusutan',
            'keterangan' => 'Berita Acara: ' . $validated['nomor_berita_acara'] . ' (' . $penyusutan->nomor . ')',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);

        return redirect()->route('penyusutan.show', $penyusutan)
            ->with('success', 'Penyusutan berhasil dilaksanakan dan Berita Acara siap dicetak!');
    }

    public function beritaAcaraPdf(Penyusutan $penyusutan)
    {
        $penyusutan->load(['arsip.kategori', 'pengusul', 'penyetuju']);
        $instansi = DB::table('pengaturan')->pluck('key_value', 'key_name');

        $pdf = Pdf::loadView('penyusutan.berita-acara-pdf', compact('penyusutan', 'instansi'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Berita-Acara-' . ucfirst($penyusutan->jenis) . '-' . str_replace('/', '-', $penyusutan->nomor) . '.pdf');
    }
}
