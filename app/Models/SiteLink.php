<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteLink extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Sistem Informasi',
        'Tautan Cepat',
        'Kontak Edukasi',
        'Media Sosial',
    ];

    protected $fillable = [
        'label',
        'url',
        'category',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }
}
