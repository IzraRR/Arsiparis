<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BulkDummyDataSeeder extends Seeder
{
    /**
     * Tambahkan minimal 20 data dummy untuk masing-masing modul utama
     * tanpa menghapus data yang sudah ada.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $batchTag = date('His');

        // Pastikan ada user
        $userIds = DB::table('users')->pluck('id')->toArray();
        if (empty($userIds)) {
            $roles = ['admin', 'pimpinan', 'staff', 'staff', 'staff'];
            foreach ($roles as $index => $role) {
                DB::table('users')->insert([
                    'name' => $role === 'admin' ? 'Administrator' : $faker->name(),
                    'email' => $role === 'admin' ? 'admin@example.com' : 'user' . ($index + 1) . '@example.com',
                    'email_verified_at' => now(),
                    'password' => Hash::make('password123'),
                    'role' => $role,
                    'unit_kerja' => $faker->company(),
                    'nip' => $role === 'admin' ? '198001011990011001' : $faker->numerify('1980##########'),
                    'telepon' => $faker->phoneNumber(),
                    'status' => 'aktif',
                    'remember_token' => Str::random(10),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            $userIds = DB::table('users')->pluck('id')->toArray();
        }

        $pimpinanIds = DB::table('users')->whereIn('role', ['pimpinan', 'admin'])->pluck('id')->toArray();
        $staffIds = DB::table('users')->where('role', 'staff')->pluck('id')->toArray();
        if (empty($pimpinanIds)) {
            $pimpinanIds = $userIds;
        }
        if (empty($staffIds)) {
            $staffIds = $userIds;
        }

        // Pastikan ada kategori
        $kategoriList = [
            ['kode' => 'ADM', 'nama_kategori' => 'Administrasi Umum', 'deskripsi' => 'Dokumen administrasi umum', 'retensi_aktif' => 2, 'retensi_inaktif' => 3, 'nasib_akhir' => 'musnah'],
            ['kode' => 'HKM', 'nama_kategori' => 'Hukum & Regulasi', 'deskripsi' => 'Surat keputusan dan regulasi', 'retensi_aktif' => 5, 'retensi_inaktif' => 10, 'nasib_akhir' => 'permanen'],
            ['kode' => 'KPG', 'nama_kategori' => 'Kepegawaian', 'deskripsi' => 'Dokumen kepegawaian', 'retensi_aktif' => 3, 'retensi_inaktif' => 5, 'nasib_akhir' => 'dinilai_kembali'],
            ['kode' => 'KEU', 'nama_kategori' => 'Keuangan', 'deskripsi' => 'Dokumen pertanggungjawaban keuangan', 'retensi_aktif' => 5, 'retensi_inaktif' => 5, 'nasib_akhir' => 'musnah'],
            ['kode' => 'LAP', 'nama_kategori' => 'Laporan & Evaluasi', 'deskripsi' => 'Laporan kegiatan dan evaluasi', 'retensi_aktif' => 2, 'retensi_inaktif' => 5, 'nasib_akhir' => 'permanen'],
            ['kode' => 'INF', 'nama_kategori' => 'Teknologi Informasi', 'deskripsi' => 'Dokumen sistem dan infrastruktur TI', 'retensi_aktif' => 2, 'retensi_inaktif' => 3, 'nasib_akhir' => 'musnah'],
        ];

        foreach ($kategoriList as $kat) {
            if (!DB::table('kategori')->where('kode', $kat['kode'])->exists()) {
                DB::table('kategori')->insert([
                    'kode' => $kat['kode'],
                    'nama_kategori' => $kat['nama_kategori'],
                    'deskripsi' => $kat['deskripsi'],
                    'tingkat' => 1,
                    'retensi_aktif' => $kat['retensi_aktif'],
                    'retensi_inaktif' => $kat['retensi_inaktif'],
                    'nasib_akhir' => $kat['nasib_akhir'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $kategoris = DB::table('kategori')->get();
        $kategoriIds = $kategoris->pluck('id')->toArray();

        $instansiList = [
            'Dinas Komunikasi dan Informatika',
            'Badan Kepegawaian Daerah',
            'Inspektorat Daerah',
            'Sekretariat Daerah',
            'Dinas Pendidikan dan Kebudayaan',
            'Dinas Kesehatan',
            'Badan Pengelola Keuangan dan Aset Daerah',
            'Dinas Kependudukan dan Pencatatan Sipil',
            'Badan Perencanaan Pembangunan Daerah',
            'Dinas Perpustakaan dan Kearsipan',
            'Kementerian Dalam Negeri RI',
            'Arsip Nasional Republik Indonesia (ANRI)',
        ];

        $perihalMasukList = [
            'Undangan Rapat Koordinasi Pengelolaan Arsip Digital',
            'Permohonan Data Inventarisasi Aset Semester II',
            'Pemberitahuan Jadwal Audit Kearsipan Internal',
            'Edaran Penerapan Tata Naskah Dinas Elektronik',
            'Permintaan Laporan Capaian Kinerja Triwulan',
            'Undangan Bimbingan Teknis Jadwal Retensi Arsip',
            'Penyampaian Hasil Evaluasi Sistem Pemerintahan Berbasis Elektronik',
            'Permohonan Verifikasi Berkas Usulan Kenaikan Pangkat',
            'Pemberitahuan Perubahan Jadwal Rapat Pimpinan',
            'Usulan Pemusnahan Arsip Inaktif Tahun Anggaran Lalu',
        ];

        $perihalKeluarList = [
            'Surat Tugas Mengikuti Sosialisasi Kearsipan Nasional',
            'Jawaban Permohonan Data Statistik Persuratan',
            'Undangan Rapat Evaluasi Kinerja Unit Kerja',
            'Nota Dinas Penertiban Penomoran Surat Keluar',
            'Pengantar Pengiriman Laporan Keuangan Bulanan',
            'Surat Keterangan Aktif Bekerja Pegawai',
            'Permohonan Dukungan Pemeliharaan Server Aplikasi',
            'Pemberitahuan Pelaksanaan Penyusutan Arsip',
            'Rekomendasi Pengelolaan Dokumen Rahasia Instansi',
            'Laporan Hasil Tindak Lanjut Disposisi Pimpinan',
        ];

        // 1. SURAT MASUK (25 data)
        $suratMasukCount = 25;
        $existingSmCount = DB::table('surat_masuk')->count();
        $suratMasukRows = [];
        for ($i = 1; $i <= $suratMasukCount; $i++) {
            $seq = $existingSmCount + $i;
            $tglSurat = Carbon::now()->subDays(rand(5, 180));
            $tglTerima = $tglSurat->copy()->addDays(rand(0, 4));
            $suratMasukRows[] = [
                'nomor_agenda' => sprintf('AG-%s-%s-%04d', date('Ym'), $batchTag, $seq),
                'nomor_surat' => sprintf('%03d/SM/%s/%s/%d', $seq, strtoupper(Str::random(3)), date('m'), date('Y')),
                'tanggal_surat' => $tglSurat->toDateString(),
                'tanggal_terima' => $tglTerima->toDateString(),
                'pengirim' => $faker->randomElement($instansiList),
                'perihal' => $faker->randomElement($perihalMasukList) . ' #' . $seq,
                'kategori_id' => $faker->randomElement($kategoriIds),
                'file_surat' => null,
                'status' => $faker->randomElement(['pending', 'disposisi', 'selesai']),
                'prioritas' => $faker->randomElement(['biasa', 'penting', 'segera']),
                'sifat' => $faker->randomElement(['biasa', 'rahasia', 'sangat_rahasia']),
                'keterangan' => $faker->sentence(10),
                'user_id' => $faker->randomElement($userIds),
                'created_at' => $tglTerima,
                'updated_at' => now(),
            ];
        }
        DB::table('surat_masuk')->insert($suratMasukRows);

        // 2. SURAT KELUAR (25 data)
        $suratKeluarCount = 25;
        $existingSkCount = DB::table('surat_keluar')->count();
        $suratKeluarRows = [];
        for ($i = 1; $i <= $suratKeluarCount; $i++) {
            $seq = $existingSkCount + $i;
            $tglSurat = Carbon::now()->subDays(rand(3, 150));
            $statusVerif = $faker->randomElement(['draft', 'menunggu_verifikasi', 'diverifikasi', 'disetujui', 'ditolak']);
            $status = match ($statusVerif) {
                'disetujui' => $faker->randomElement(['approved', 'sent']),
                default => 'draft',
            };
            $verifiedAt = in_array($statusVerif, ['diverifikasi', 'disetujui']) ? $tglSurat->copy()->addDay() : null;
            $approvedAt = $statusVerif === 'disetujui' ? $tglSurat->copy()->addDays(2) : null;

            $suratKeluarRows[] = [
                'nomor_surat' => sprintf('%03d/SK-%s/%s/%d', $seq, $batchTag, date('m'), date('Y')),
                'tanggal_surat' => $tglSurat->toDateString(),
                'tujuan' => $faker->randomElement($instansiList),
                'perihal' => $faker->randomElement($perihalKeluarList) . ' #' . $seq,
                'kategori_id' => $faker->randomElement($kategoriIds),
                'file_surat' => null,
                'penandatangan' => $faker->name(),
                'status' => $status,
                'status_verifikasi' => $statusVerif,
                'verifikator_id' => $verifiedAt ? $faker->randomElement($pimpinanIds) : null,
                'verified_at' => $verifiedAt,
                'catatan_verifikasi' => $statusVerif === 'ditolak' ? 'Mohon perbaiki format penomoran dan lampiran.' : ($verifiedAt ? 'Sudah sesuai tata naskah dinas.' : null),
                'approved_by' => $approvedAt ? $faker->randomElement($pimpinanIds) : null,
                'approved_at' => $approvedAt,
                'prioritas' => $faker->randomElement(['biasa', 'penting', 'segera']),
                'sifat' => $faker->randomElement(['biasa', 'rahasia', 'sangat_rahasia']),
                'keterangan' => $faker->sentence(8),
                'user_id' => $faker->randomElement($userIds),
                'created_at' => $tglSurat,
                'updated_at' => now(),
            ];
        }
        DB::table('surat_keluar')->insert($suratKeluarRows);

        // 3. ARSIP (25 data)
        $arsipCount = 25;
        $existingArsipCount = DB::table('arsip')->count();
        $judulArsipList = [
            'Keputusan Kepala Dinas tentang Tim Pengelola Arsip',
            'Laporan Realisasi Anggaran Tahun Berjalan',
            'Daftar Induk Dokumen Prosedur Operasional Standar',
            'Berita Acara Serah Terima Peralatan Kantor',
            'Rekapitulasi Kehadiran dan Kinerja Pegawai',
            'Notulen Rapat Koordinasi Bulanan Pimpinan',
            'Kontrak Pengadaan Barang dan Jasa Layanan TI',
            'Pedoman Klasifikasi Keamanan dan Akses Arsip',
            'Daftar Arsip Usul Musnah Unit Pengolah',
            'Surat Perjanjian Kerja Sama Antar Instansi',
        ];
        $tagPool = ['penting', 'arsip-digital', 'keuangan', 'kepegawaian', 'regulasi', 'laporan', 'audit', 'sk', 'notulen'];

        $arsipRows = [];
        for ($i = 1; $i <= $arsipCount; $i++) {
            $seq = $existingArsipCount + $i;
            $kat = $kategoris->random();
            $tglDok = Carbon::now()->subDays(rand(15, 700));
            $retAktif = $kat->retensi_aktif ?? 2;
            $retInaktif = $kat->retensi_inaktif ?? 3;
            $tglInaktif = $tglDok->copy()->addYears($retAktif);
            $tglNasib = $tglInaktif->copy()->addYears($retInaktif);

            $arsipRows[] = [
                'nomor_dokumen' => sprintf('ARS/%s/%s/%04d', $kat->kode, date('Y'), $seq),
                'judul' => $faker->randomElement($judulArsipList) . ' #' . $seq,
                'kategori_id' => $kat->id,
                'tanggal_dokumen' => $tglDok->toDateString(),
                'file_dokumen' => '',
                'keterangan' => $faker->sentence(12),
                'tags' => implode(',', $faker->randomElements($tagPool, 3)),
                'klasifikasi_keamanan' => $faker->randomElement(['biasa', 'terbatas', 'rahasia', 'sangat_rahasia']),
                'status_arsip' => $faker->randomElement(['aktif', 'inaktif', 'statis']),
                'tanggal_inaktif' => $tglInaktif->toDateString(),
                'tanggal_nasib_akhir' => $tglNasib->toDateString(),
                'user_id' => $faker->randomElement($userIds),
                'created_at' => $tglDok,
                'updated_at' => now(),
            ];
        }
        DB::table('arsip')->insert($arsipRows);

        // 4. DISPOSISI (25 data)
        $suratMasukIds = DB::table('surat_masuk')->pluck('id')->toArray();
        $instruksiList = [
            'Mohon ditindaklanjuti sesuai ketentuan yang berlaku.',
            'Siapkan bahan paparan dan data pendukung untuk rapat.',
            'Koordinasikan dengan bidang terkait segera.',
            'Telaah dan berikan saran tertulis paling lambat minggu ini.',
            'Arsipkan setelah proses verifikasi selesai.',
            'Wakili pimpinan untuk menghadiri kegiatan tersebut.',
        ];

        $disposisiRows = [];
        for ($i = 1; $i <= 25; $i++) {
            $tglDisp = Carbon::now()->subDays(rand(1, 60));
            $dari = $faker->randomElement($pimpinanIds);
            $kepada = $faker->randomElement($staffIds);
            $disposisiRows[] = [
                'surat_masuk_id' => $faker->randomElement($suratMasukIds),
                'dari_user_id' => $dari,
                'kepada_user_id' => $kepada,
                'instruksi' => $faker->randomElement($instruksiList),
                'tanggal_disposisi' => $tglDisp->toDateString(),
                'batas_waktu' => $tglDisp->copy()->addDays(rand(2, 10))->toDateString(),
                'status' => $faker->randomElement(['pending', 'dibaca', 'proses', 'selesai']),
                'catatan' => $faker->sentence(8),
                'file_lampiran' => null,
                'created_at' => $tglDisp,
                'updated_at' => now(),
            ];
        }
        DB::table('disposisi')->insert($disposisiRows);

        // 5. NOTIFIKASI (20 data)
        $notifikasiRows = [];
        for ($i = 1; $i <= 20; $i++) {
            $created = Carbon::now()->subHours(rand(1, 240));
            $notifikasiRows[] = [
                'user_id' => $faker->randomElement($userIds),
                'judul' => $faker->randomElement([
                    'Surat Masuk Baru',
                    'Disposisi Baru Diterima',
                    'Verifikasi Surat Keluar',
                    'Pengingat Retensi Arsip',
                    'Usulan Penyusutan Arsip',
                ]),
                'pesan' => $faker->sentence(12),
                'tipe' => $faker->randomElement(['info', 'warning', 'success', 'danger']),
                'is_read' => $faker->boolean(40),
                'url' => $faker->randomElement(['/surat-masuk', '/surat-keluar', '/disposisi', '/arsip']),
                'created_at' => $created,
                'updated_at' => $created,
            ];
        }
        DB::table('notifikasi')->insert($notifikasiRows);

        // 6. LOG AKTIVITAS (20 data)
        $logRows = [];
        $modulList = ['Surat Masuk', 'Surat Keluar', 'Disposisi', 'Arsip', 'Kategori', 'Penyusutan'];
        $aktivitasList = ['Tambah Data', 'Update Data', 'Lihat Detail', 'Download Dokumen', 'Verifikasi Surat'];
        for ($i = 1; $i <= 20; $i++) {
            $logRows[] = [
                'user_id' => $faker->randomElement($userIds),
                'aktivitas' => $faker->randomElement($aktivitasList),
                'modul' => $faker->randomElement($modulList),
                'keterangan' => $faker->sentence(10),
                'ip_address' => $faker->ipv4(),
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                'created_at' => Carbon::now()->subHours(rand(1, 300)),
            ];
        }
        DB::table('log_aktivitas')->insert($logRows);
    }
}
