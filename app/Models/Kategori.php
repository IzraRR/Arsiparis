<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $fillable = [
        'parent_id',
        'tingkat',
        'kode',
        'nama_kategori',
        'deskripsi',
        'retensi_aktif',
        'retensi_inaktif',
        'nasib_akhir',
        'keterangan_jra',
    ];

    protected $casts = [
        'tingkat' => 'integer',
        'retensi_aktif' => 'integer',
        'retensi_inaktif' => 'integer',
    ];

    public const NASIB_AKHIR = [
        'musnah' => 'Musnah',
        'permanen' => 'Permanen',
        'dinilai_kembali' => 'Dinilai Kembali',
    ];

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('kode');
    }

    public function arsip()
    {
        return $this->hasMany(Arsip::class, 'kategori_id');
    }

    public function getNasibAkhirLabelAttribute(): string
    {
        return self::NASIB_AKHIR[$this->nasib_akhir] ?? '-';
    }

    public function getTotalRetensiAttribute(): ?int
    {
        if ($this->retensi_aktif === null && $this->retensi_inaktif === null) {
            return null;
        }

        return (int) $this->retensi_aktif + (int) $this->retensi_inaktif;
    }

    public function getLabelAttribute(): string
    {
        return $this->kode . ' - ' . $this->nama_kategori;
    }
}
