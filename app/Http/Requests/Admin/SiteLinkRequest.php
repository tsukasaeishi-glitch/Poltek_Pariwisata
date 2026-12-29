<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SiteLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url', 'max:500'],
            'category' => ['required', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'label.required' => 'Label tautan wajib diisi.',
            'url.required' => 'URL tautan wajib diisi.',
            'url.url' => 'Format URL harus diawali http:// atau https:// yang valid.',
            'category.required' => 'Kategori tautan wajib dipilih.',
        ];
    }
}
