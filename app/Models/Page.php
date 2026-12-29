<?php

namespace App\Models;

use App\Services\ImageStorageService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    public const ALLOWED_SLUGS = [
        'sambutan' => 'Sambutan Direktur',
        'visi-misi' => 'Sejarah, Visi & Misi',
    ];

    protected $fillable = [
        'slug',
        'title',
        'subtitle',
        'content',
        'image',
    ];

    public function getImageUrlAttribute(): ?string
    {
        return app(ImageStorageService::class)->url($this->image);
    }
}
