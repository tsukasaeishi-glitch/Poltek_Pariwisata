<?php

namespace App\Http\Requests\Admin;

use App\Models\TourGallery;
use Illuminate\Foundation\Http\FormRequest;

class TourGalleryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $gallery = $this->route('tour_gallery');

        if ($gallery instanceof TourGallery) {
            return (bool) $this->user()?->can('update', $gallery);
        }

        return (bool) $this->user()?->can('create', TourGallery::class);
    }

    public function rules(): array
    {
        $isUpdate = $this->route('tour_gallery') instanceof TourGallery;

        return [
            'tour_package_id' => ['nullable', 'integer', 'exists:tour_packages,id'],
            'title' => ['required', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:500'],
            'image' => [
                $isUpdate ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul foto galeri wajib diisi.',
            'tour_package_id.exists' => 'Paket wisata yang dipilih tidak ditemukan.',
            'image.required' => 'Berkas foto galeri wajib diunggah.',
            'image.image' => 'Berkas unggahan harus berupa gambar.',
            'image.mimes' => 'Format foto galeri harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto galeri maksimal 2 MB (2048 KB).',
        ];
    }
}
