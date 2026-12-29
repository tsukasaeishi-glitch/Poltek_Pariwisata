<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $prospects = $this->input('career_prospects');
        if (is_string($prospects)) {
            $items = array_values(array_filter(
                array_map('trim', preg_split('/\R+/', $prospects) ?: []),
                fn ($v) => $v !== ''
            ));
            $this->merge(['career_prospects' => $items]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'degree_level' => ['required', 'string', 'max:30'],
            'accreditation' => ['required', 'string', 'max:30'],
            'summary' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'career_prospects' => ['nullable', 'array'],
            'career_prospects.*' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'degree_level.required' => 'Jenjang pendidikan wajib diisi.',
            'accreditation.required' => 'Status akreditasi wajib diisi.',
            'description.required' => 'Deskripsi program studi wajib diisi.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB (2048 KB).',
        ];
    }
}
