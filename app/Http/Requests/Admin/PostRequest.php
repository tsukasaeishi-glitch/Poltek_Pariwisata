<?php

namespace App\Http\Requests\Admin;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        $post = $this->route('post');

        if ($post instanceof Post) {
            return (bool) $this->user()?->can('update', $post);
        }

        return (bool) $this->user()?->can('create', Post::class);
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'string', Rule::in(array_keys(Post::TYPES))],
            'category' => ['nullable', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'Tipe publikasi wajib dipilih.',
            'type.in' => 'Tipe publikasi harus Berita atau Pengumuman.',
            'title.required' => 'Judul berita/pengumuman wajib diisi.',
            'excerpt.max' => 'Ringkasan maksimal 500 karakter.',
            'content.required' => 'Isi konten wajib diisi.',
            'thumbnail.image' => 'Thumbnail harus berupa berkas gambar.',
            'thumbnail.mimes' => 'Format thumbnail harus JPG, JPEG, PNG, atau WEBP.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2 MB (2048 KB).',
        ];
    }
}
