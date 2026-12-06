<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel `kategori` dijadikan tabel kode klasifikasi arsip (berjenjang)
     * sekaligus tempat Jadwal Retensi Arsip (JRA). Tabel `arsip` mendapat
     * status siklus hidup dan tanggal jatuh tempo retensi.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE kategori MODIFY kode VARCHAR(30) NOT NULL');
        }

        Schema::table('kategori', function (Blueprint $table) {
            // Klasifikasi berjenjang (primer > sekunder > tersier)
            $table->foreignId('parent_id')->nullable()->after('id')
                ->constrained('kategori')->nullOnDelete();
            $table->unsignedTinyInteger('tingkat')->default(1)->after('parent_id');

            // JRA: retensi dalam tahun + nasib akhir
            $table->unsignedSmallInteger('retensi_aktif')->nullable()->after('deskripsi');
            $table->unsignedSmallInteger('retensi_inaktif')->nullable()->after('retensi_aktif');
            $table->enum('nasib_akhir', ['musnah', 'permanen', 'dinilai_kembali'])
                ->nullable()->after('retensi_inaktif');
            $table->text('keterangan_jra')->nullable()->after('nasib_akhir');
        });

        Schema::table('arsip', function (Blueprint $table) {
            $table->enum('status_arsip', ['aktif', 'inaktif', 'musnah', 'statis'])
                ->default('aktif')->after('tags');
            $table->date('tanggal_inaktif')->nullable()->after('status_arsip');
            $table->date('tanggal_nasib_akhir')->nullable()->after('tanggal_inaktif');

            $table->index('status_arsip');
            $table->index('tanggal_inaktif');
            $table->index('tanggal_nasib_akhir');
        });
    }

    public function down(): void
    {
        Schema::table('arsip', function (Blueprint $table) {
            $table->dropIndex(['status_arsip']);
            $table->dropIndex(['tanggal_inaktif']);
            $table->dropIndex(['tanggal_nasib_akhir']);
            $table->dropColumn(['status_arsip', 'tanggal_inaktif', 'tanggal_nasib_akhir']);
        });

        Schema::table('kategori', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn([
                'parent_id',
                'tingkat',
                'retensi_aktif',
                'retensi_inaktif',
                'nasib_akhir',
                'keterangan_jra',
            ]);
        });
    }
};
