<?php

namespace App\Models;

use App\Services\ImageStorageService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourGallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_package_id',
        'title',
        'caption',
        'image_path',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'tour_package_id' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function tourPackage(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class, 'tour_package_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function getImageUrlAttribute(): ?string
    {
        return app(ImageStorageService::class)->url($this->image_path);
    }
}
