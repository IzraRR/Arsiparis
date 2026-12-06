<?php

namespace Database\Seeders;

use App\Models\Arsip;
use App\Models\Kategori;
use App\Models\Penyusutan;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenyusutanJraDummySeeder extends Seeder
{
    /**
     * 1. Menyeragamkan Skema Klasifikasi Arsip & JRA (kode angka standar ANRI/Permendagri, anti-duplikat)
     *    sekaligus menggabungkan kode huruf duplikat (ADM/HKM/KGM/KPN/KPG/KEU/LAP/INF) bila ada.
     * 2. Menambahkan arsip dummy jatuh tempo JRA (pindah inaktif, musnah, serah statis).
     * 3. Menambahkan data dummy Usulan Penyusutan (pemindahan, pemusnahan, penyerahan) berbagai status.
     */
    public function run(): void
    {
        $userIds = DB::table('users')->pluck('id')->toArray();
        if (empty($userIds)) {
            $this->command?->warn('Tabel users kosong. Jalankan DemoDataSeeder terlebih dahulu.');
            return;
        }

        $adminId = DB::table('users')->where('role', 'admin')->value('id') ?? $userIds[0];
        $pimpinanId = DB::table('users')->where('role', 'pimpinan')->value('id') ?? $adminId;

        // ============================================================
        // 1. SKEMA KLASIFIKASI ARSIP & JRA (STANDAR ANRI - ANTI DOBEL)
        // ============================================================
        $skemaInduk = [
            [
                'kode' => '000',
                'nama_kategori' => 'Umum',
                'deskripsi' => 'Urusan umum, ketatausahaan, dan rumah tangga instansi',
                'tingkat' => 1,
                'retensi_aktif' => 2,
                'retensi_inaktif' => 3,
                'nasib_akhir' => 'musnah',
                'keterangan_jra' => '2 tahun aktif, 3 tahun inaktif, kemudian musnah',
            ],
            [
                'kode' => '100',
                'nama_kategori' => 'Pemerintahan & Hukum',
                'deskripsi' => 'Kebijakan pemerintahan, peraturan, dan produk hukum',
                'tingkat' => 1,
                'retensi_aktif' => 5,
                'retensi_inaktif' => 10,
                'nasib_akhir' => 'permanen',
                'keterangan_jra' => '5 tahun aktif, 10 tahun inaktif, diserahkan sebagai arsip statis (permanen)',
            ],
            [
                'kode' => '400',
                'nama_kategori' => 'Kesejahteraan Rakyat & Layanan',
                'deskripsi' => 'Program layanan masyarakat, sosial, dan kemitraan',
                'tingkat' => 1,
                'retensi_aktif' => 2,
                'retensi_inaktif' => 3,
                'nasib_akhir' => 'dinilai_kembali',
                'keterangan_jra' => '2 tahun aktif, 3 tahun inaktif, dinilai kembali oleh tim penilai arsip',
            ],
            [
                'kode' => '500',
                'nama_kategori' => 'Perekonomian & Pengadaan',
                'deskripsi' => 'Pengadaan barang/jasa, kontrak kerja sama, dan aset',
                'tingkat' => 1,
                'retensi_aktif' => 3,
                'retensi_inaktif' => 5,
                'nasib_akhir' => 'musnah',
                'keterangan_jra' => '3 tahun aktif setelah kontrak selesai, 5 tahun inaktif, kemudian musnah',
            ],
            [
                'kode' => '800',
                'nama_kategori' => 'Kepegawaian',
                'deskripsi' => 'Administrasi kepegawaian, mutasi, pangkat, dan pembinaan SDM',
                'tingkat' => 1,
                'retensi_aktif' => 3,
                'retensi_inaktif' => 5,
                'nasib_akhir' => 'dinilai_kembali',
                'keterangan_jra' => '3 tahun aktif, 5 tahun inaktif, dinilai kembali',
            ],
            [
                'kode' => '900',
                'nama_kategori' => 'Keuangan',
                'deskripsi' => 'Pengelolaan anggaran, pembukuan, dan pertanggungjawaban keuangan',
                'tingkat' => 1,
                'retensi_aktif' => 5,
                'retensi_inaktif' => 5,
                'nasib_akhir' => 'musnah',
                'keterangan_jra' => '5 tahun aktif, 5 tahun inaktif (setelah diaudit BPK/Inspektorat), musnah',
            ],
        ];

        $kodeToId = [];
        foreach ($skemaInduk as $item) {
            $kat = Kategori::updateOrCreate(
                ['kode' => $item['kode']],
                array_merge($item, ['parent_id' => null])
            );
            $kodeToId[$item['kode']] = $kat->id;
        }

        $skemaSub = [
            [
                'kode' => '000.1',
                'parent_kode' => '000',
                'nama_kategori' => 'Ketatausahaan & Persuratan',
                'deskripsi' => 'Agenda surat, ekspedisi, undangan, dan tata naskah dinas',
                'tingkat' => 2,
                'retensi_aktif' => 1,
                'retensi_inaktif' => 2,
                'nasib_akhir' => 'musnah',
                'keterangan_jra' => '1 tahun aktif, 2 tahun inaktif, musnah',
            ],
            [
                'kode' => '000.5',
                'parent_kode' => '000',
                'nama_kategori' => 'Kearsipan & Pelaporan',
                'deskripsi' => 'Daftar arsip, laporan tahunan, dan berita acara penyusutan',
                'tingkat' => 2,
                'retensi_aktif' => 2,
                'retensi_inaktif' => 3,
                'nasib_akhir' => 'permanen',
                'keterangan_jra' => '2 tahun aktif, 3 tahun inaktif, permanen (arsip statis)',
            ],
            [
                'kode' => '100.3',
                'parent_kode' => '100',
                'nama_kategori' => 'Produk Hukum & Surat Keputusan',
                'deskripsi' => 'SK Kepala Dinas, SOP resmi, dan peraturan internal',
                'tingkat' => 2,
                'retensi_aktif' => 2,
                'retensi_inaktif' => 3,
                'nasib_akhir' => 'permanen',
                'keterangan_jra' => '2 tahun aktif, 3 tahun inaktif, permanen (diserahkan ke lembaga kearsipan)',
            ],
            [
                'kode' => '800.1',
                'parent_kode' => '800',
                'nama_kategori' => 'Pengadaan & Pengangkatan Pegawai',
                'deskripsi' => 'SK pengangkatan, berkas formasi, dan kontrak pegawai',
                'tingkat' => 2,
                'retensi_aktif' => 2,
                'retensi_inaktif' => 3,
                'nasib_akhir' => 'permanen',
                'keterangan_jra' => '2 tahun aktif, 3 tahun inaktif, permanen',
            ],
            [
                'kode' => '900.1',
                'parent_kode' => '900',
                'nama_kategori' => 'Realisasi & SPJ Keuangan',
                'deskripsi' => 'Bukti kas, SPJ kegiatan, dan laporan realisasi anggaran',
                'tingkat' => 2,
                'retensi_aktif' => 2,
                'retensi_inaktif' => 3,
                'nasib_akhir' => 'musnah',
                'keterangan_jra' => '2 tahun aktif, 3 tahun inaktif setelah audit, musnah',
            ],
        ];

        foreach ($skemaSub as $item) {
            $parentId = $kodeToId[$item['parent_kode']] ?? null;
            $data = $item;
            unset($data['parent_kode']);
            $data['parent_id'] = $parentId;

            $kat = Kategori::updateOrCreate(['kode' => $item['kode']], $data);
            $kodeToId[$item['kode']] = $kat->id;
        }

        // Gabungkan kategori kode huruf lama (jika ada) agar TIDAK DOUBLE di halaman Kategori & JRA
        $legacyMap = [
            'ADM' => '000.1',
            'HKM' => '100.3',
            'KGM' => '800',
            'KPG' => '800',
            'KPN' => '900',
            'KEU' => '900',
            'LAP' => '000.5',
            'INF' => '000',
        ];

        foreach ($legacyMap as $oldKode => $newKode) {
            $oldKat = DB::table('kategori')->where('kode', $oldKode)->first();
            $targetId = $kodeToId[$newKode] ?? null;
            if ($oldKat && $targetId && $oldKat->id !== $targetId) {
                DB::table('arsip')->where('kategori_id', $oldKat->id)->update(['kategori_id' => $targetId]);
                DB::table('surat_masuk')->where('kategori_id', $oldKat->id)->update(['kategori_id' => $targetId]);
                DB::table('surat_keluar')->where('kategori_id', $oldKat->id)->update(['kategori_id' => $targetId]);
                DB::table('kategori')->where('parent_id', $oldKat->id)->update(['parent_id' => $targetId]);
                DB::table('kategori')->where('id', $oldKat->id)->delete();
            }
        }

        // ============================================================
        // 2. ARSIP DUMMY JATUH TEMPO JRA (BEBAS PENYUSUTAN)
        // ============================================================
        $jraArsipSpecs = [
            // A. Jatuh Tempo Pindah (Aktif -> siap pindah ke Inaktif)
            ['nomor' => 'JRA/PND/001', 'kode' => '000.1', 'judul' => 'Buku Agenda Surat Masuk & Keluar Tahun 2023', 'status' => 'aktif', 'tahun_lalu' => 3, 'keamanan' => 'biasa'],
            ['nomor' => 'JRA/PND/002', 'kode' => '000.1', 'judul' => 'Daftar Ekspedisi Pengiriman Naskah Dinas 2023', 'status' => 'aktif', 'tahun_lalu' => 3, 'keamanan' => 'biasa'],
            ['nomor' => 'JRA/PND/003', 'kode' => '000', 'judul' => 'Berkas Pemeliharaan Sarana Prasarana Kantor 2023', 'status' => 'aktif', 'tahun_lalu' => 3, 'keamanan' => 'terbatas'],
            ['nomor' => 'JRA/PND/004', 'kode' => '900.1', 'judul' => 'Laporan Realisasi Anggaran Semester I Tahun 2023', 'status' => 'aktif', 'tahun_lalu' => 3, 'keamanan' => 'terbatas'],
            ['nomor' => 'JRA/PND/005', 'kode' => '400', 'judul' => 'Rekapitulasi Pengaduan Layanan Publik Tahun 2023', 'status' => 'aktif', 'tahun_lalu' => 3, 'keamanan' => 'biasa'],
            ['nomor' => 'JRA/PND/006', 'kode' => '800.1', 'judul' => 'Berkas Seleksi Administrasi Pegawai Non-ASN 2023', 'status' => 'aktif', 'tahun_lalu' => 3, 'keamanan' => 'rahasia'],

            // B. Jatuh Tempo Musnah (Inaktif -> kategori musnah & lewat tanggal_nasib_akhir)
            ['nomor' => 'JRA/MSN/001', 'kode' => '000.1', 'judul' => 'Undangan Rapat Koordinasi Rutin Tahun 2020', 'status' => 'inaktif', 'tahun_lalu' => 6, 'keamanan' => 'biasa'],
            ['nomor' => 'JRA/MSN/002', 'kode' => '000.1', 'judul' => 'Nota Dinas Permintaan ATK Triwulan I-IV 2020', 'status' => 'inaktif', 'tahun_lalu' => 6, 'keamanan' => 'biasa'],
            ['nomor' => 'JRA/MSN/003', 'kode' => '000', 'judul' => 'Daftar Hadir Apel Pagi Pegawai Tahun 2019', 'status' => 'inaktif', 'tahun_lalu' => 7, 'keamanan' => 'biasa'],
            ['nomor' => 'JRA/MSN/004', 'kode' => '900.1', 'judul' => 'Bukti Kas & SPJ Perjalanan Dinas Tahun 2019', 'status' => 'inaktif', 'tahun_lalu' => 7, 'keamanan' => 'terbatas'],
            ['nomor' => 'JRA/MSN/005', 'kode' => '900.1', 'judul' => 'Kwitansi Pengeluaran Operasional Kantor 2018', 'status' => 'inaktif', 'tahun_lalu' => 8, 'keamanan' => 'terbatas'],

            // C. Jatuh Tempo Serah / Statis (Inaktif -> kategori permanen & lewat tanggal_nasib_akhir)
            ['nomor' => 'JRA/SRH/001', 'kode' => '100.3', 'judul' => 'SK Kepala Dinas tentang Struktur Organisasi Tahun 2019', 'status' => 'inaktif', 'tahun_lalu' => 7, 'keamanan' => 'biasa'],
            ['nomor' => 'JRA/SRH/002', 'kode' => '000.5', 'judul' => 'Laporan Kinerja Tahunan Instansi Tahun 2019', 'status' => 'inaktif', 'tahun_lalu' => 7, 'keamanan' => 'biasa'],
            ['nomor' => 'JRA/SRH/003', 'kode' => '800.1', 'judul' => 'SK Pengangkatan CPNS & Pegawai Tetap Tahun 2018', 'status' => 'inaktif', 'tahun_lalu' => 8, 'keamanan' => 'rahasia'],
            ['nomor' => 'JRA/SRH/004', 'kode' => '100.3', 'judul' => 'Pedoman Standar Operasional Prosedur (SOP) Induk 2018', 'status' => 'inaktif', 'tahun_lalu' => 8, 'keamanan' => 'biasa'],
        ];

        foreach ($jraArsipSpecs as $spec) {
            $kat = Kategori::where('kode', $spec['kode'])->first();
            if (!$kat) {
                continue;
            }
            $tglDok = Carbon::now()->subYears($spec['tahun_lalu'])->subMonths(2);
            $tglInaktif = $tglDok->copy()->addYears((int) ($kat->retensi_aktif ?? 2));
            $tglAkhir = $tglInaktif->copy()->addYears((int) ($kat->retensi_inaktif ?? 3));

            $existing = Arsip::where('nomor_dokumen', $spec['nomor'])->first();

            Arsip::updateOrCreate(
                ['nomor_dokumen' => $spec['nomor']],
                [
                    'judul' => $spec['judul'],
                    'kategori_id' => $kat->id,
                    'tanggal_dokumen' => $tglDok->toDateString(),
                    'file_dokumen' => $existing?->file_dokumen ?: '',
                    'keterangan' => 'Arsip simulasi monitoring JRA (' . $kat->kode . ' - ' . $kat->nama_kategori . ').',
                    'tags' => 'jra,retensi,' . strtolower($spec['status']),
                    'klasifikasi_keamanan' => $spec['keamanan'],
                    'status_arsip' => $spec['status'],
                    'tanggal_inaktif' => $tglInaktif->toDateString(),
                    'tanggal_nasib_akhir' => $tglAkhir->toDateString(),
                    'user_id' => $adminId,
                ]
            );
        }

        // ============================================================
        // 3. DATA DUMMY USULAN PENYUSUTAN (SEMUA JENIS & STATUS)
        // ============================================================
        $usulanSpecs = [
            [
                'nomor' => 'PND/2026/001',
                'jenis' => 'pemindahan',
                'status' => 'selesai',
                'tanggal_usul' => Carbon::now()->subDays(45),
                'lokasi_tujuan' => 'Record Center Unit Kearsipan Lantai 2',
                'keterangan' => 'Pemindahan arsip inaktif urusan umum dan keuangan tahun 2021-2022.',
                'nomor_berita_acara' => '000.5/BA-PND/001/2026',
                'tanggal_pelaksanaan' => Carbon::now()->subDays(30),
                'catatan_persetujuan' => 'Disetujui untuk segera dipindahkan ke Record Center.',
                'arsip_status_akhir' => 'inaktif',
                'kode_kategori' => '000.1',
                'arsip_items' => [
                    ['nomor' => 'PSY/PND1/01', 'judul' => 'Arsip Surat Menyurat Umum Semester I 2021'],
                    ['nomor' => 'PSY/PND1/02', 'judul' => 'Arsip Surat Menyurat Umum Semester II 2021'],
                    ['nomor' => 'PSY/PND1/03', 'judul' => 'Buku Ekspedisi Tata Usaha Tahun 2022'],
                ],
            ],
            [
                'nomor' => 'PND/2026/002',
                'jenis' => 'pemindahan',
                'status' => 'disetujui',
                'tanggal_usul' => Carbon::now()->subDays(14),
                'lokasi_tujuan' => 'Record Center Gedung Arsip B',
                'keterangan' => 'Usulan pemindahan berkas pengadaan dan keuangan tahun 2022.',
                'nomor_berita_acara' => null,
                'tanggal_pelaksanaan' => null,
                'catatan_persetujuan' => 'Disetujui pimpinan, silakan jadwalkan pelaksanaan dan terbitkan Berita Acara.',
                'arsip_status_akhir' => 'aktif',
                'kode_kategori' => '500',
                'arsip_items' => [
                    ['nomor' => 'PSY/PND2/01', 'judul' => 'Berkas Tender Pengadaan Perangkat Komputer 2022'],
                    ['nomor' => 'PSY/PND2/02', 'judul' => 'Dokumen Kontrak Jasa Pemeliharaan Jaringan 2022'],
                ],
            ],
            [
                'nomor' => 'PND/2026/003',
                'jenis' => 'pemindahan',
                'status' => 'diajukan',
                'tanggal_usul' => Carbon::now()->subDays(5),
                'lokasi_tujuan' => 'Record Center Unit Kearsipan',
                'keterangan' => 'Menunggu persetujuan pimpinan untuk pemindahan berkas kepegawaian.',
                'nomor_berita_acara' => null,
                'tanggal_pelaksanaan' => null,
                'catatan_persetujuan' => null,
                'arsip_status_akhir' => 'aktif',
                'kode_kategori' => '800',
                'arsip_items' => [
                    ['nomor' => 'PSY/PND3/01', 'judul' => 'Rekapitulasi Cuti & Izin Pegawai Tahun 2022'],
                    ['nomor' => 'PSY/PND3/02', 'judul' => 'Berkas Usulan Kenaikan Gaji Berkala 2022'],
                ],
            ],
            [
                'nomor' => 'PMS/2026/001',
                'jenis' => 'pemusnahan',
                'status' => 'selesai',
                'tanggal_usul' => Carbon::now()->subDays(60),
                'lokasi_tujuan' => 'Ruang Pencacah Arsip — Unit Kearsipan',
                'keterangan' => 'Pemusnahan arsip yang telah habis masa retensi inaktif & tidak memiliki nilai guna.',
                'nomor_berita_acara' => '000.5/BA-PMS/001/2026',
                'tanggal_pelaksanaan' => Carbon::now()->subDays(40),
                'catatan_persetujuan' => 'Telah dinilai panitia penilai arsip, disetujui untuk dimusnahkan dengan pencacahan.',
                'arsip_status_akhir' => 'musnah',
                'kode_kategori' => '900.1',
                'arsip_items' => [
                    ['nomor' => 'PSY/PMS1/01', 'judul' => 'Nota Belanja Konsumsi Rapat Tahun 2017'],
                    ['nomor' => 'PSY/PMS1/02', 'judul' => 'Tanda Terima Honorarium Kegiatan 2017'],
                    ['nomor' => 'PSY/PMS1/03', 'judul' => 'Bukti Pembayaran Utilitas Listrik & Air 2017'],
                ],
            ],
            [
                'nomor' => 'PMS/2026/002',
                'jenis' => 'pemusnahan',
                'status' => 'disetujui',
                'tanggal_usul' => Carbon::now()->subDays(12),
                'lokasi_tujuan' => 'Unit Pencacahan Kertas Instansi',
                'keterangan' => 'Usulan pemusnahan arsip korespondensi rutin tahun 2018-2019.',
                'nomor_berita_acara' => null,
                'tanggal_pelaksanaan' => null,
                'catatan_persetujuan' => 'Disetujui, laksanakan pemusnahan disaksikan tim pengawas.',
                'arsip_status_akhir' => 'inaktif',
                'kode_kategori' => '000.1',
                'arsip_items' => [
                    ['nomor' => 'PSY/PMS2/01', 'judul' => 'Surat Pengantar Pengiriman Barang Tahun 2018'],
                    ['nomor' => 'PSY/PMS2/02', 'judul' => 'Daftar Tamu & Buku Piket Kantor Tahun 2019'],
                ],
            ],
            [
                'nomor' => 'PMS/2026/003',
                'jenis' => 'pemusnahan',
                'status' => 'diajukan',
                'tanggal_usul' => Carbon::now()->subDays(3),
                'lokasi_tujuan' => 'Unit Pencacahan Kertas Instansi',
                'keterangan' => 'Menunggu review pimpinan atas daftar arsip usul musnah tahun 2018.',
                'nomor_berita_acara' => null,
                'tanggal_pelaksanaan' => null,
                'catatan_persetujuan' => null,
                'arsip_status_akhir' => 'inaktif',
                'kode_kategori' => '000',
                'arsip_items' => [
                    ['nomor' => 'PSY/PMS3/01', 'judul' => 'Formulir Peminjaman Ruang Rapat Tahun 2018'],
                    ['nomor' => 'PSY/PMS3/02', 'judul' => 'Laporan Kerusakan Inventaris Ringan Tahun 2018'],
                ],
            ],
            [
                'nomor' => 'PMS/2026/004',
                'jenis' => 'pemusnahan',
                'status' => 'ditolak',
                'tanggal_usul' => Carbon::now()->subDays(20),
                'lokasi_tujuan' => 'Unit Pencacahan Kertas Instansi',
                'keterangan' => 'Usulan pemusnahan berkas proyek gedung 2018.',
                'nomor_berita_acara' => null,
                'tanggal_pelaksanaan' => null,
                'catatan_persetujuan' => 'Ditolak: dokumen masih diperlukan untuk verifikasi aset jangka panjang.',
                'arsip_status_akhir' => 'inaktif',
                'kode_kategori' => '500',
                'arsip_items' => [
                    ['nomor' => 'PSY/PMS4/01', 'judul' => 'Dokumen Serah Terima Renovasi Gedung Utama 2018'],
                ],
            ],
            [
                'nomor' => 'PNY/2026/001',
                'jenis' => 'penyerahan',
                'status' => 'selesai',
                'tanggal_usul' => Carbon::now()->subDays(50),
                'lokasi_tujuan' => 'Lembaga Kearsipan Daerah (LKD) / ANRI',
                'keterangan' => 'Penyerahan arsip bernilai guna sejarah dan regulasi permanen.',
                'nomor_berita_acara' => '000.5/BA-PNY/001/2026',
                'tanggal_pelaksanaan' => Carbon::now()->subDays(25),
                'catatan_persetujuan' => 'Disetujui untuk diserahkan ke Lembaga Kearsipan sebagai arsip statis.',
                'arsip_status_akhir' => 'statis',
                'kode_kategori' => '100.3',
                'arsip_items' => [
                    ['nomor' => 'PSY/PNY1/01', 'judul' => 'Peraturan Pembentukan Unit Kerja & Tata Kelola 2015'],
                    ['nomor' => 'PSY/PNY1/02', 'judul' => 'Naskah Kesepakatan Kerja Sama Strategis Daerah 2016'],
                ],
            ],
            [
                'nomor' => 'PNY/2026/002',
                'jenis' => 'penyerahan',
                'status' => 'diajukan',
                'tanggal_usul' => Carbon::now()->subDays(4),
                'lokasi_tujuan' => 'Lembaga Kearsipan Daerah (LKD)',
                'keterangan' => 'Usulan penyerahan arsip laporan tahunan dan kebijakan strategis 2017.',
                'nomor_berita_acara' => null,
                'tanggal_pelaksanaan' => null,
                'catatan_persetujuan' => null,
                'arsip_status_akhir' => 'inaktif',
                'kode_kategori' => '000.5',
                'arsip_items' => [
                    ['nomor' => 'PSY/PNY2/01', 'judul' => 'Laporan Akuntabilitas Kinerja Instansi (LAKIP) 2017'],
                    ['nomor' => 'PSY/PNY2/02', 'judul' => 'Daftar Induk Arsip Vital & Statis Tahun 2017'],
                ],
            ],
        ];

        foreach ($usulanSpecs as $spec) {
            $kat = Kategori::where('kode', $spec['kode_kategori'])->first() ?? Kategori::first();

            $arsipIds = [];
            foreach ($spec['arsip_items'] as $aItem) {
                $tglDok = Carbon::now()->subYears(7);
                $tglInaktif = $tglDok->copy()->addYears((int) ($kat->retensi_aktif ?? 2));
                $tglAkhir = $tglInaktif->copy()->addYears((int) ($kat->retensi_inaktif ?? 3));

                $existing = Arsip::where('nomor_dokumen', $aItem['nomor'])->first();

                $arsip = Arsip::updateOrCreate(
                    ['nomor_dokumen' => $aItem['nomor']],
                    [
                        'judul' => $aItem['judul'],
                        'kategori_id' => $kat->id,
                        'tanggal_dokumen' => $tglDok->toDateString(),
                        'file_dokumen' => $existing?->file_dokumen ?: '',
                        'keterangan' => 'Arsip bagian dari usulan penyusutan ' . $spec['nomor'],
                        'tags' => 'penyusutan,' . $spec['jenis'],
                        'klasifikasi_keamanan' => 'biasa',
                        'status_arsip' => $spec['arsip_status_akhir'],
                        'tanggal_inaktif' => $tglInaktif->toDateString(),
                        'tanggal_nasib_akhir' => $tglAkhir->toDateString(),
                        'user_id' => $adminId,
                    ]
                );
                $arsipIds[] = $arsip->id;
            }

            $isReviewed = in_array($spec['status'], ['disetujui', 'ditolak', 'selesai'], true);

            $penyusutan = Penyusutan::updateOrCreate(
                ['nomor' => $spec['nomor']],
                [
                    'jenis' => $spec['jenis'],
                    'tanggal_usul' => $spec['tanggal_usul']->toDateString(),
                    'lokasi_tujuan' => $spec['lokasi_tujuan'],
                    'keterangan' => $spec['keterangan'],
                    'status' => $spec['status'],
                    'diusulkan_oleh' => $adminId,
                    'disetujui_oleh' => $isReviewed ? $pimpinanId : null,
                    'tanggal_persetujuan' => $isReviewed ? $spec['tanggal_usul']->copy()->addDays(4) : null,
                    'catatan_persetujuan' => $spec['catatan_persetujuan'],
                    'nomor_berita_acara' => $spec['nomor_berita_acara'],
                    'tanggal_pelaksanaan' => $spec['tanggal_pelaksanaan']?->toDateString(),
                ]
            );

            $penyusutan->arsip()->sync($arsipIds);
        }

        // Pastikan arsip baru yang dibuat juga langsung memiliki file PDF dummy
        $this->call(AttachDummyFilesSeeder::class);
    }
}
