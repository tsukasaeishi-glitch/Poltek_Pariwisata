<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ImageStorageService
{
    public function diskName(): string
    {
        return (string) config('filesystems.default', 'public');
    }

    public function store(UploadedFile $file, string $directory): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        if ($extension === 'jpeg') {
            $extension = 'jpg';
        }

        $filename = Str::uuid()->toString().'.'.$extension;
        $cleanDir = trim($directory, '/');

        Storage::disk($this->diskName())->putFileAs($cleanDir, $file, $filename);

        return $cleanDir.'/'.$filename;
    }

    public function replace(?UploadedFile $newFile, ?string $oldPath, string $directory): ?string
    {
        if (! $newFile instanceof UploadedFile) {
            return $oldPath;
        }

        $newPath = $this->store($newFile, $directory);

        if ($oldPath && $oldPath !== $newPath) {
            $this->delete($oldPath);
        }

        return $newPath;
    }

    public function delete(?string $path): void
    {
        if (! $path || $this->isStaticOrExternal($path)) {
            return;
        }

        try {
            $disk = Storage::disk($this->diskName());
            if ($disk->exists($path)) {
                $disk->delete($path);
            }
        } catch (Throwable $e) {
            Log::warning('Gagal menghapus berkas gambar dari storage.', [
                'path' => $path,
                'disk' => $this->diskName(),
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, ['images/', '/images/'])) {
            $clean = ltrim($path, '/');
            if (Str::endsWith($clean, '.svg')) {
                $jpgCandidate = substr($clean, 0, -4).'.jpg';
                if (is_file(public_path($jpgCandidate))) {
                    return asset($jpgCandidate);
                }
            }

            return asset($clean);
        }

        return Storage::disk($this->diskName())->url($path);
    }

    private function isStaticOrExternal(string $path): bool
    {
        return Str::startsWith($path, ['http://', 'https://', 'images/', '/images/']);
    }
}
