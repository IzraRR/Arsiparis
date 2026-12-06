<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyusutan extends Model
{
    protected $table = 'penyusutan';

    protected $fillable = [
        'nomor',
        'jenis',
        'tanggal_usul',
        'lokasi_tujuan',
        'keterangan',
        'status',
        'diusulkan_oleh',
        'disetujui_oleh',
        'tanggal_persetujuan',
        'catatan_persetujuan',
        'nomor_berita_acara',
        'tanggal_pelaksanaan',
    ];

    protected $casts = [
        'tanggal_usul' => 'date',
        'tanggal_persetujuan' => 'datetime',
        'tanggal_pelaksanaan' => 'date',
    ];

    public const JENIS = [
        'pemindahan' => 'Pemindahan Arsip Inaktif',
        'pemusnahan' => 'Pemusnahan Arsip',
        'penyerahan' => 'Penyerahan Arsip Statis',
    ];

    public const STATUS = [
        'draft' => 'Draft',
        'diajukan' => 'Diajukan',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
        'selesai' => 'Selesai',
    ];

    public function arsip()
    {
        return $this->belongsToMany(Arsip::class, 'penyusutan_arsip')->withTimestamps();
    }

    public function pengusul()
    {
        return $this->belongsTo(User::class, 'diusulkan_oleh');
    }

    public function penyetuju()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    public function getJenisLabelAttribute(): string
    {
        return self::JENIS[$this->jenis] ?? $this->jenis;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'secondary',
            'diajukan' => 'warning',
            'disetujui' => 'primary',
            'ditolak' => 'danger',
            'selesai' => 'success',
            default => 'light',
        };
    }

    public static function generateNomor(string $jenis): string
    {
        $prefix = match ($jenis) {
            'pemindahan' => 'PND',
            'pemusnahan' => 'PMS',
            'penyerahan' => 'PNY',
            default => 'PSY',
        };
        $tahun = date('Y');
        $last = static::where('nomor', 'like', "{$prefix}/{$tahun}/%")->orderByDesc('id')->value('nomor');
        $next = ($last && preg_match('/(\d+)$/', $last, $m)) ? ((int) $m[1] + 1) : 1;

        do {
            $nomor = $prefix . '/' . $tahun . '/' . str_pad($next, 3, '0', STR_PAD_LEFT);
            $next++;
        } while (static::where('nomor', $nomor)->exists());

        return $nomor;
    }
}
