<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StrukturPosition extends Model
{
    protected $fillable = [
        'category',
        'name',
        'title',
        'photo_path',
        'sort_order',
    ];

    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category);
    }
}
