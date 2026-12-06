<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SuratKeluar extends Model
{
    use SoftDeletes;

    protected $table = 'surat_keluar';

    protected $attributes = [
        'status' => 'draft',
        'status_verifikasi' => 'draft',
    ];

    protected $fillable = [
        'nomor_surat',
        'tanggal_surat',
        'tujuan',
        'perihal',
        'kategori_id',
        'lampiran',
        'file_surat',
        'penandatangan',
        'status',
        'status_verifikasi',
        'verifikator_id',
        'verified_at',
        'catatan_verifikasi',
        'approved_by',
        'approved_at',
        'prioritas',
        'sifat',
        'keterangan',
        'user_id',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
        'verified_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public const STATUS_VERIFIKASI = [
        'draft' => 'Draft',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'diverifikasi' => 'Terverifikasi (Menunggu Pimpinan)',
        'disetujui' => 'Disetujui Pimpinan',
        'ditolak' => 'Ditolak / Revisi',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'verifikator_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function canBeAccessedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }
        if ($this->sifat === 'biasa' || $this->sifat === null) {
            return true;
        }
        if (in_array($user->role, ['admin', 'pimpinan'], true)) {
            return true;
        }

        return (int) $this->user_id === (int) $user->id
            || (int) $this->verifikator_id === (int) $user->id;
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if (in_array($user->role, ['admin', 'pimpinan'], true)) {
            return $query;
        }

        return $query->where(function ($q) use ($user) {
            $q->where('sifat', 'biasa')
              ->orWhere('user_id', $user->id)
              ->orWhere('verifikator_id', $user->id);
        });
    }

    public function getStatusVerifikasiLabelAttribute(): string
    {
        return self::STATUS_VERIFIKASI[$this->status_verifikasi] ?? ucfirst((string) $this->status_verifikasi);
    }
}
