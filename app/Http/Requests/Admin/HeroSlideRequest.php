<?php

namespace App\Http\Requests\Admin;

use App\Models\HeroSlide;
use Illuminate\Foundation\Http\FormRequest;

class HeroSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        $isUpdate = $this->route('hero_slide') instanceof HeroSlide;

        return [
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'image' => [
                $isUpdate ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'cta_text' => ['nullable', 'string', 'max:100'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul slide hero wajib diisi.',
            'image.required' => 'Gambar hero wajib diunggah.',
            'image.image' => 'Berkas hero harus berupa gambar.',
            'image.mimes' => 'Format gambar hero harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar hero maksimal 2 MB (2048 KB).',
        ];
    }
}
