<?php

namespace App\Models;

use App\Services\ImageStorageService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    use HasFactory;

    public const DEGREE_LEVELS = ['D3', 'D4', 'Sarjana Terapan'];

    public const ACCREDITATIONS = ['Unggul', 'Baik Sekali', 'Baik', 'A', 'B'];

    protected $fillable = [
        'name',
        'slug',
        'degree_level',
        'accreditation',
        'summary',
        'description',
        'career_prospects',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'career_prospects' => 'array',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        return app(ImageStorageService::class)->url($this->image);
    }
}
