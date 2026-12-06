<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Kode unit kerja pada users (untuk penomoran naskah berbasis klasifikasi + unit kerja)
        Schema::table('users', function (Blueprint $table) {
            $table->string('kode_unit', 20)->nullable()->after('unit_kerja');
        });

        // 2. Surat Masuk: kode klasifikasi + soft delete
        Schema::table('surat_masuk', function (Blueprint $table) {
            $table->foreignId('kategori_id')->nullable()->after('perihal')
                ->constrained('kategori')->nullOnDelete();
            $table->softDeletes();
        });

        // 3. Surat Keluar: kode klasifikasi + verifikasi berjenjang + soft delete
        Schema::table('surat_keluar', function (Blueprint $table) {
            $table->foreignId('kategori_id')->nullable()->after('perihal')
                ->constrained('kategori')->nullOnDelete();
            $table->enum('status_verifikasi', ['draft', 'menunggu_verifikasi', 'diverifikasi', 'disetujui', 'ditolak'])
                ->default('draft')->after('status');
            $table->foreignId('verifikator_id')->nullable()->after('status_verifikasi')
                ->constrained('users')->nullOnDelete();
            $table->dateTime('verified_at')->nullable()->after('verifikator_id');
            $table->text('catatan_verifikasi')->nullable()->after('verified_at');
            $table->foreignId('approved_by')->nullable()->after('catatan_verifikasi')
                ->constrained('users')->nullOnDelete();
            $table->dateTime('approved_at')->nullable()->after('approved_by');
            $table->softDeletes();

            $table->index('status_verifikasi');
        });

        // 4. Disposisi: soft delete
        Schema::table('disposisi', function (Blueprint $table) {
            $table->softDeletes();
        });

        // 5. Arsip: klasifikasi keamanan + soft delete
        Schema::table('arsip', function (Blueprint $table) {
            $table->enum('klasifikasi_keamanan', ['biasa', 'terbatas', 'rahasia', 'sangat_rahasia'])
                ->default('biasa')->after('tags');
            $table->softDeletes();

            $table->index('klasifikasi_keamanan');
        });

        // 6. Penyusutan Arsip & Berita Acara
        Schema::create('penyusutan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor', 60)->unique();
            $table->enum('jenis', ['pemindahan', 'pemusnahan', 'penyerahan']);
            $table->date('tanggal_usul');
            $table->string('lokasi_tujuan', 200)->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['draft', 'diajukan', 'disetujui', 'ditolak', 'selesai'])->default('draft');
            $table->foreignId('diusulkan_oleh')->constrained('users')->cascadeOnDelete();
            $table->foreignId('disetujui_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tanggal_persetujuan')->nullable();
            $table->text('catatan_persetujuan')->nullable();
            $table->string('nomor_berita_acara', 100)->nullable();
            $table->date('tanggal_pelaksanaan')->nullable();
            $table->timestamps();

            $table->index(['jenis', 'status']);
        });

        Schema::create('penyusutan_arsip', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penyusutan_id')->constrained('penyusutan')->cascadeOnDelete();
            $table->foreignId('arsip_id')->constrained('arsip')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['penyusutan_id', 'arsip_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyusutan_arsip');
        Schema::dropIfExists('penyusutan');

        Schema::table('arsip', function (Blueprint $table) {
            $table->dropIndex(['klasifikasi_keamanan']);
            $table->dropColumn('klasifikasi_keamanan');
            $table->dropSoftDeletes();
        });

        Schema::table('disposisi', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('surat_keluar', function (Blueprint $table) {
            $table->dropIndex(['status_verifikasi']);
            $table->dropConstrainedForeignId('kategori_id');
            $table->dropConstrainedForeignId('verifikator_id');
            $table->dropConstrainedForeignId('approved_by');
            $table->dropColumn(['status_verifikasi', 'verified_at', 'catatan_verifikasi', 'approved_at']);
            $table->dropSoftDeletes();
        });

        Schema::table('surat_masuk', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kategori_id');
            $table->dropSoftDeletes();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('kode_unit');
        });
    }
};
