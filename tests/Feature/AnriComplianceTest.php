<?php

namespace Tests\Feature;

use App\Models\Arsip;
use App\Models\Kategori;
use App\Models\Penyusutan;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Pengujian 5 kriteria kearsipan standar ANRI/SRIKANDI di proyek arsiparis:
 * 1. Kode klasifikasi berjenjang pada surat & arsip
 * 2. JRA, status aktif/inaktif, penyusutan + Berita Acara PDF, dan Soft Delete
 * 3. Akses berbasis klasifikasi keamanan + penyimpanan file di storage private
 * 4. Penomoran berbasis klasifikasi & unit kerja + verifikasi berjenjang
 * 5. Log audit yang immutable (tidak bisa dihapus) + registrasi publik ditutup
 */
class AnriComplianceTest extends TestCase
{
    use RefreshDatabase;

    public function test_1_klasifikasi_berjenjang_dipakai_di_surat_dan_arsip(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif', 'kode_unit' => 'KEP']);
        $induk = Kategori::create(['kode' => '800', 'nama_kategori' => 'Kepegawaian', 'tingkat' => 1, 'retensi_aktif' => 2, 'retensi_inaktif' => 3, 'nasib_akhir' => 'musnah']);

        $this->actingAs($admin)->post(route('admin.kategori.store'), [
            'parent_id' => $induk->id,
            'kode' => '800.1',
            'nama_kategori' => 'Pengadaan Pegawai',
            'retensi_aktif' => 2,
            'retensi_inaktif' => 5,
            'nasib_akhir' => 'permanen',
        ])->assertRedirect();

        $anak = Kategori::where('kode', '800.1')->firstOrFail();
        $this->assertSame($induk->id, $anak->parent_id);
        $this->assertSame(2, $anak->tingkat);

        // Dipakai pada Surat Masuk
        $this->post(route('surat-masuk.store'), [
            'nomor_agenda' => 'AG-TEST-001',
            'nomor_surat' => '800.1/01/2026',
            'tanggal_surat' => '2026-01-10',
            'tanggal_terima' => '2026-01-11',
            'pengirim' => 'BKN',
            'perihal' => 'Formasi ASN',
            'kategori_id' => $anak->id,
            'prioritas' => 'penting',
            'sifat' => 'biasa',
        ])->assertRedirect();

        $this->assertSame($anak->id, SuratMasuk::firstOrFail()->kategori_id);
    }

    public function test_2_jra_penyusutan_berita_acara_dan_soft_delete(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif']);
        $pimpinan = User::factory()->create(['role' => 'pimpinan', 'status' => 'aktif']);
        $k = Kategori::create(['kode' => '000.1', 'nama_kategori' => 'Ketatausahaan', 'tingkat' => 2, 'retensi_aktif' => 1, 'retensi_inaktif' => 1, 'nasib_akhir' => 'musnah']);

        $arsip = Arsip::create([
            'nomor_dokumen' => '0001/000.1/TU/I/2018',
            'judul' => 'Surat Undangan Rapat 2018',
            'kategori_id' => $k->id,
            'tanggal_dokumen' => '2018-01-10',
            'file_dokumen' => 'dummy.pdf',
            'user_id' => $admin->id,
        ]);

        // JRA otomatis
        $this->assertSame('2019-01-10', $arsip->tanggal_inaktif->toDateString());
        $this->assertSame('2020-01-10', $arsip->tanggal_nasib_akhir->toDateString());
        $this->assertSame(1, Arsip::jatuhTempoInaktif()->count());

        // Alur penyusutan: Pemindahan -> Persetujuan Pimpinan -> Berita Acara PDF
        $this->actingAs($admin)->post(route('penyusutan.store'), [
            'nomor' => 'PND/2026/001',
            'jenis' => 'pemindahan',
            'tanggal_usul' => now()->toDateString(),
            'lokasi_tujuan' => 'Record Center',
            'arsip_ids' => [$arsip->id],
            'langsung_ajukan' => 1,
        ])->assertRedirect();

        $p = Penyusutan::firstOrFail();
        $this->actingAs($pimpinan)->post(route('penyusutan.approve', $p))->assertRedirect();
        $this->post(route('penyusutan.eksekusi', $p), [
            'nomor_berita_acara' => '000.5/BA-01/2026',
            'tanggal_pelaksanaan' => now()->toDateString(),
        ])->assertRedirect();

        $this->assertSame('inaktif', $arsip->fresh()->status_arsip);
        $this->actingAs($admin)->get(route('penyusutan.berita-acara-pdf', $p))->assertOk();

        // Soft Delete (record tetap ada di database sebagai trashed)
        $this->actingAs($admin)->delete(route('arsip.destroy', $arsip))->assertRedirect();
        $this->assertSoftDeleted('arsip', ['id' => $arsip->id]);
    }

    public function test_3_klasifikasi_keamanan_dan_storage_private(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif']);
        $staff = User::factory()->create(['role' => 'staff', 'status' => 'aktif']);
        $k = Kategori::create(['kode' => '700', 'nama_kategori' => 'Pengawasan', 'tingkat' => 1, 'retensi_aktif' => 2, 'retensi_inaktif' => 5, 'nasib_akhir' => 'musnah']);

        $file = UploadedFile::fake()->create('audit_rahasia.pdf', 50, 'application/pdf');

        $this->actingAs($admin)->post(route('arsip.store'), [
            'judul' => 'Laporan Hasil Audit Rahasia',
            'kategori_id' => $k->id,
            'tanggal_dokumen' => '2026-02-01',
            'klasifikasi_keamanan' => 'rahasia',
            'file_dokumen' => $file,
        ])->assertRedirect();

        $arsip = Arsip::firstOrFail();
        // Tersimpan di storage/app/private/arsip (bukan public/uploads)
        Storage::disk('local')->assertExists('private/arsip/' . $arsip->file_dokumen);

        // Staff lain diblokir 403 saat membuka atau mengunduh arsip rahasia
        $this->actingAs($staff)->get(route('arsip.show', $arsip))->assertForbidden();
        $this->actingAs($staff)->get(route('arsip.download', $arsip))->assertForbidden();
        // Admin boleh akses
        $this->actingAs($admin)->get(route('arsip.show', $arsip))->assertOk();
    }

    public function test_4_penomoran_berbasis_klasifikasi_unit_dan_verifikasi_berjenjang(): void
    {
        $staff = User::factory()->create(['role' => 'staff', 'status' => 'aktif', 'kode_unit' => 'KEU']);
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif']);
        $pimpinan = User::factory()->create(['role' => 'pimpinan', 'status' => 'aktif']);
        $k = Kategori::create(['kode' => '900.1', 'nama_kategori' => 'Penganggaran', 'tingkat' => 2]);

        $this->actingAs($staff)->post(route('surat-keluar.store'), [
            'tanggal_surat' => '2026-11-21',
            'tujuan' => 'BPKAD',
            'perihal' => 'Usulan DPA',
            'kategori_id' => $k->id,
            'penandatangan' => 'Kepala Dinas',
            'prioritas' => 'penting',
            'sifat' => 'biasa',
        ])->assertRedirect();

        $sk = SuratKeluar::firstOrFail();
        // Penomoran otomatis mengandung kode klasifikasi (900.1) dan kode unit (KEU)
        $this->assertStringContainsString('/900.1/KEU/', $sk->nomor_surat);

        // Pimpinan TIDAK boleh approve langsung sebelum diverifikasi
        $this->actingAs($pimpinan)->post(route('surat-keluar.approve', $sk))->assertSessionHas('error');
        $this->assertSame('draft', $sk->fresh()->status);

        // Staff tidak boleh approve (403)
        $this->actingAs($staff)->post(route('surat-keluar.approve', $sk))->assertForbidden();

        // Tahap 1: Ajukan verifikasi -> Tahap 2: Admin verifikasi -> Tahap 3: Pimpinan approve
        $this->actingAs($staff)->post(route('surat-keluar.ajukan-verifikasi', $sk))->assertRedirect();
        $this->assertSame('menunggu_verifikasi', $sk->fresh()->status_verifikasi);

        $this->actingAs($admin)->post(route('surat-keluar.verifikasi', $sk))->assertRedirect();
        $this->assertSame('diverifikasi', $sk->fresh()->status_verifikasi);

        $this->actingAs($pimpinan)->post(route('surat-keluar.approve', $sk))->assertRedirect();
        $this->assertSame('approved', $sk->fresh()->status);
        $this->assertSame('disetujui', $sk->fresh()->status_verifikasi);
    }

    public function test_5_log_audit_tidak_bisa_dihapus_dan_register_publik_ditutup(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'aktif']);

        $logId = DB::table('log_aktivitas')->insertGetId([
            'user_id' => $admin->id,
            'aktivitas' => 'Uji Audit',
            'modul' => 'System',
            'keterangan' => 'Log tidak boleh dihapus',
            'created_at' => now(),
        ]);

        // Halaman index & show log audit bisa diakses
        $this->actingAs($admin)->get(route('admin.log-aktivitas.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.log-aktivitas.show', $logId))->assertOk();

        // Route DELETE log & clearOld tidak tersedia (405 Method Not Allowed / 404 Not Found)
        $respDelete = $this->actingAs($admin)->delete('/admin/log-aktivitas/' . $logId);
        $this->assertTrue(in_array($respDelete->getStatusCode(), [403, 404, 405], true));
        $this->assertDatabaseHas('log_aktivitas', ['id' => $logId]);

        // Registrasi publik ditutup
        $this->post('/logout');
        $this->get('/register')->assertNotFound();
    }
}
