<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'unit_kerja',
        'kode_unit',
        'nip',
        'telepon',
        'foto',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function getKodeUnitResolvedAttribute(): string
    {
        if (!empty($this->kode_unit)) {
            return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $this->kode_unit));
        }

        if (!empty($this->unit_kerja)) {
            $words = preg_split('/\s+/', trim($this->unit_kerja));
            $acronym = '';
            foreach ($words as $w) {
                if ($w !== '') {
                    $acronym .= strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $w), 0, 1));
                }
            }
            if ($acronym !== '') {
                return substr($acronym, 0, 8);
            }
        }

        return 'TU';
    }

    // Tambahkan di dalam class User
    public function suratMasuk()
    {
        return $this->hasMany(SuratMasuk::class);
    }

    public function suratKeluar()
    {
        return $this->hasMany(SuratKeluar::class);
    }

    public function arsip()
    {
        return $this->hasMany(Arsip::class);
    }

    public function disposisiDari()
    {
        return $this->hasMany(Disposisi::class, 'dari_user_id');
    }

    public function disposisiKepada()
    {
        return $this->hasMany(Disposisi::class, 'kepada_user_id');
    }
}
