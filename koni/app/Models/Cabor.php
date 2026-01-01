<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Cabor extends Model
{
    protected $fillable = [
        'nama',
        'kategori',
        'slug',
        'singkatan',
        'icon',
        'deskripsi',
        'lokasi_latihan',
        'jadwal_latihan',
        'jadwal_senin',
        'jadwal_selasa',
        'jadwal_rabu',
        'jadwal_kamis',
        'jadwal_jumat',
        'jadwal_sabtu',
        'jadwal_minggu',
        'gambar',
        'ketua',
        'pelatih',
        'pelatih_2',
        'pelatih_3',
        'pelatih_4',
        'asisten_pelatih',
        'asisten_pelatih_2',
        'asisten_pelatih_3',
        'asisten_pelatih_4',
        'kontak',
        'is_unggulan',
        'is_active',
    ];

    protected $casts = [
        'is_unggulan' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($cabor) {
            if (empty($cabor->slug)) {
                $cabor->slug = Str::slug($cabor->nama);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeUnggulan($query)
    {
        return $query->where('is_unggulan', true);
    }

    public function getGambarUrlAttribute()
    {
        if ($this->gambar) {
            return asset('storage/' . $this->gambar);
        }
        return asset('images/default-sport.jpg');
    }

    /**
     * Get the users for the cabor.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
