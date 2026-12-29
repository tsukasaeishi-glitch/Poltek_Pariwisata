<?php

namespace App\Models;

use App\Services\ImageStorageService;
use App\Support\FormatHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasFactory;

    public const TYPE_NEWS = 'news';

    public const TYPE_ANNOUNCEMENT = 'announcement';

    public const TYPES = [
        self::TYPE_NEWS => 'Berita',
        self::TYPE_ANNOUNCEMENT => 'Pengumuman',
    ];

    public const DEFAULT_CATEGORIES = [
        'Akademik',
        'Kemahasiswaan',
        'Kerja Sama',
        'Prestasi',
        'Wisata Edukasi',
        'Penerimaan',
        'Umum',
    ];

    protected $fillable = [
        'type',
        'category',
        'title',
        'slug',
        'excerpt',
        'content',
        'thumbnail',
        'is_published',
        'published_at',
        'author_id',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'author_id' => 'integer',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->where(function (Builder $q) {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? 'Berita';
    }

    public function getFormattedDateAttribute(): string
    {
        return FormatHelper::tanggal($this->published_at ?? $this->created_at);
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return app(ImageStorageService::class)->url($this->thumbnail);
    }
}
