<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SlugService
{
    /**
     * Generate a unique slug for the given Eloquent model class.
     *
     * @param  class-string<Model>  $modelClass
     */
    public function generate(string $modelClass, string $source, string $column = 'slug', ?int $ignoreId = null): string
    {
        $base = Str::slug($source);
        if ($base === '') {
            $base = 'konten';
        }

        $base = Str::limit($base, 235, '');
        $candidate = $base;
        $counter = 2;

        while ($this->exists($modelClass, $candidate, $column, $ignoreId)) {
            $suffix = '-'.$counter;
            $trimmedBase = Str::limit($base, 255 - strlen($suffix), '');
            $candidate = $trimmedBase.$suffix;
            $counter++;
        }

        return $candidate;
    }

    /**
     * @param  class-string<Model>  $modelClass
     */
    private function exists(string $modelClass, string $slug, string $column, ?int $ignoreId): bool
    {
        $query = $modelClass::query()->where($column, $slug);

        if ($ignoreId !== null) {
            $query->whereKeyNot($ignoreId);
        }

        return $query->exists();
    }
}
