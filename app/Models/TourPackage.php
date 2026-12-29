<?php

namespace App\Models;

use App\Services\ImageStorageService;
use App\Support\FormatHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourPackage extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'kuliner' => 'Kuliner',
        'budaya-heritage' => 'Budaya & Heritage',
        'ekowisata' => 'Ekowisata',
        'perhotelan' => 'Perhotelan',
    ];

    public const DURATIONS = [
        '1 Hari',
        '2 Hari 1 Malam',
        '3 Hari 2 Malam',
    ];

    protected $fillable = [
        'title',
        'slug',
        'category',
        'destination',
        'duration',
        'price',
        'quota',
        'summary',
        'description',
        'itinerary',
        'facilities_included',
        'cover_image',
        'is_featured',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'quota' => 'integer',
            'itinerary' => 'array',
            'facilities_included' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(TourGallery::class, 'tour_package_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst((string) $this->category);
    }

    public function getFormattedPriceAttribute(): string
    {
        return FormatHelper::rupiah($this->price);
    }

    public function getCoverUrlAttribute(): ?string
    {
        return app(ImageStorageService::class)->url($this->cover_image);
    }
}
