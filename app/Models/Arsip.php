<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Arsip extends Model
{
    use SoftDeletes;

    protected $table = 'arsip';

    protected $attributes = [
        'status_arsip' => 'aktif',
        'klasifikasi_keamanan' => 'biasa',
    ];

    protected $fillable = [
        'nomor_dokumen',
        'judul',
        'kategori_id',
        'tanggal_dokumen',
        'file_dokumen',
        'keterangan',
        'tags',
        'klasifikasi_keamanan',
        'status_arsip',
        'tanggal_inaktif',
        'tanggal_nasib_akhir',
        'user_id',
    ];

    protected $casts = [
        'tanggal_dokumen' => 'date',
        'tanggal_inaktif' => 'date',
        'tanggal_nasib_akhir' => 'date',
    ];

    public const STATUS_ARSIP = [
        'aktif' => 'Aktif',
        'inaktif' => 'Inaktif',
        'musnah' => 'Musnah',
        'statis' => 'Statis',
    ];

    public const KLASIFIKASI_KEAMANAN = [
        'biasa' => 'Biasa / Terbuka',
        'terbatas' => 'Terbatas',
        'rahasia' => 'Rahasia',
        'sangat_rahasia' => 'Sangat Rahasia',
    ];

    protected static function booted(): void
    {
        static::saving(function (Arsip $arsip) {
            if (
                $arsip->isDirty(['tanggal_dokumen', 'kategori_id'])
                || ($arsip->tanggal_inaktif === null && $arsip->tanggal_nasib_akhir === null)
            ) {
                $arsip->hitungJadwalRetensi();
            }
        });
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function penyusutan()
    {
        return $this->belongsToMany(Penyusutan::class, 'penyusutan_arsip')->withTimestamps();
    }

    public function hitungJadwalRetensi(): void
    {
        $kategori = $this->kategori_id ? Kategori::find($this->kategori_id) : null;
        if (!$kategori || !$this->tanggal_dokumen) {
            return;
        }

        if ($kategori->retensi_aktif === null && $kategori->retensi_inaktif === null) {
            return;
        }

        $dasar = Carbon::parse($this->tanggal_dokumen);
        $inaktif = $dasar->copy()->addYears((int) ($kategori->retensi_aktif ?? 0));

        $this->tanggal_inaktif = $inaktif->toDateString();
        $this->tanggal_nasib_akhir = $inaktif->copy()->addYears((int) ($kategori->retensi_inaktif ?? 0))->toDateString();
    }

    public function canBeAccessedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }
        if (in_array($this->klasifikasi_keamanan, ['biasa', 'terbatas'], true)) {
            return true;
        }
        if (in_array($user->role, ['admin', 'pimpinan'], true)) {
            return true;
        }

        return (int) $this->user_id === (int) $user->id;
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if (in_array($user->role, ['admin', 'pimpinan'], true)) {
            return $query;
        }

        return $query->where(function ($q) use ($user) {
            $q->whereIn('klasifikasi_keamanan', ['biasa', 'terbatas'])
              ->orWhere('user_id', $user->id);
        });
    }

    public function scopeBebasPenyusutan(Builder $query): Builder
    {
        return $query->whereDoesntHave('penyusutan', function ($q) {
            $q->whereIn('status', ['draft', 'diajukan', 'disetujui']);
        });
    }

    public function scopeJatuhTempoInaktif(Builder $query): Builder
    {
        return $query->where('status_arsip', 'aktif')
            ->whereNotNull('tanggal_inaktif')
            ->whereDate('tanggal_inaktif', '<=', now()->toDateString());
    }

    public function scopeJatuhTempoNasibAkhir(Builder $query, ?string $nasibAkhir = null): Builder
    {
        $query->where('status_arsip', 'inaktif')
            ->whereNotNull('tanggal_nasib_akhir')
            ->whereDate('tanggal_nasib_akhir', '<=', now()->toDateString());

        if ($nasibAkhir) {
            $query->whereHas('kategori', fn ($q) => $q->where('nasib_akhir', $nasibAkhir));
        }

        return $query;
    }

    public function getKlasifikasiKeamananLabelAttribute(): string
    {
        return self::KLASIFIKASI_KEAMANAN[$this->klasifikasi_keamanan] ?? 'Biasa / Terbuka';
    }

    public function getKlasifikasiKeamananColorAttribute(): string
    {
        return match ($this->klasifikasi_keamanan) {
            'sangat_rahasia' => 'danger',
            'rahasia' => 'warning',
            'terbatas' => 'info',
            default => 'secondary',
        };
    }

    public function getStatusArsipLabelAttribute(): string
    {
        return self::STATUS_ARSIP[$this->status_arsip] ?? ucfirst((string) $this->status_arsip);
    }

    public function getStatusArsipColorAttribute(): string
    {
        return match ($this->status_arsip) {
            'aktif' => 'success',
            'inaktif' => 'secondary',
            'statis' => 'info',
            'musnah' => 'dark',
            default => 'light',
        };
    }
}
