<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'role_title' => ['nullable', 'string', 'max:255'],
            'quote' => ['required', 'string', 'max:2000'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama pemberi testimoni wajib diisi.',
            'quote.required' => 'Isi kutipan testimoni wajib diisi.',
            'avatar.mimes' => 'Format foto avatar harus JPG, JPEG, PNG, atau WEBP.',
            'avatar.max' => 'Ukuran foto avatar maksimal 2 MB (2048 KB).',
        ];
    }
}
