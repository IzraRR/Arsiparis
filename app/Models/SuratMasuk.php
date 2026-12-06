<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SuratMasuk extends Model
{
    use SoftDeletes;

    protected $table = 'surat_masuk';

    protected $fillable = [
        'nomor_agenda',
        'nomor_surat',
        'tanggal_surat',
        'tanggal_terima',
        'pengirim',
        'perihal',
        'kategori_id',
        'file_surat',
        'status',
        'prioritas',
        'sifat',
        'keterangan',
        'user_id',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
        'tanggal_terima' => 'date',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function disposisi()
    {
        return $this->hasMany(Disposisi::class, 'surat_masuk_id');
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
        if ((int) $this->user_id === (int) $user->id) {
            return true;
        }

        return $this->disposisi()->where('kepada_user_id', $user->id)->exists();
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if (in_array($user->role, ['admin', 'pimpinan'], true)) {
            return $query;
        }

        return $query->where(function ($q) use ($user) {
            $q->where('sifat', 'biasa')
              ->orWhere('user_id', $user->id)
              ->orWhereHas('disposisi', fn ($d) => $d->where('kepada_user_id', $user->id));
        });
    }
}
