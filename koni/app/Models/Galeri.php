<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'deskripsi',
        'gambar',
        'kategori',
        'published_at',
        'is_active',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getGambarUrlAttribute()
    {
        $gambar = $this->gambar;
        if (!is_string($gambar) || $gambar === '') {
            return null;
        }
        // If stored as base64 data URI, return it directly
        if (str_starts_with($gambar, 'data:image/')) {
            return $gambar;
        }
        // Otherwise assume it's a storage path
        return asset('storage/' . $gambar);
    }
}
