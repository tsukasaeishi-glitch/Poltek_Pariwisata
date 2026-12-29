<?php

namespace App\Http\Requests\Admin;

use App\Models\TourPackage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TourPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $package = $this->route('tour_package');

        if ($package instanceof TourPackage) {
            return (bool) $this->user()?->can('update', $package);
        }

        return (bool) $this->user()?->can('create', TourPackage::class);
    }

    protected function prepareForValidation(): void
    {
        $facilities = $this->input('facilities_included');
        if (is_string($facilities)) {
            $facilities = array_values(array_filter(
                array_map('trim', preg_split('/\R+/', $facilities) ?: []),
                fn ($item) => $item !== ''
            ));
            $this->merge(['facilities_included' => $facilities]);
        } elseif (is_array($facilities)) {
            $facilities = array_values(array_filter(
                array_map(fn ($v) => trim((string) $v), $facilities),
                fn ($item) => $item !== ''
            ));
            $this->merge(['facilities_included' => $facilities]);
        }

        $itinerary = $this->input('itinerary');
        if (is_array($itinerary)) {
            $cleaned = [];
            foreach ($itinerary as $row) {
                if (! is_array($row)) {
                    continue;
                }
                $title = trim((string) ($row['title'] ?? ''));
                $desc = trim((string) ($row['description'] ?? ''));
                $day = $row['day'] ?? null;
                if ($title === '' && $desc === '') {
                    continue;
                }
                $cleaned[] = [
                    'day' => is_numeric($day) ? (int) $day : (count($cleaned) + 1),
                    'title' => $title,
                    'description' => $desc,
                ];
            }
            $this->merge(['itinerary' => $cleaned]);
        }
    }

    public function rules(): array
    {
        $isUpdate = $this->route('tour_package') instanceof TourPackage;

        return [
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', Rule::in(array_keys(TourPackage::CATEGORIES))],
            'destination' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'string', 'max:50'],
            'price' => ['required', 'numeric', 'min:0'],
            'quota' => ['required', 'integer', 'min:0'],
            'summary' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'itinerary' => ['required', 'array', 'min:1'],
            'itinerary.*.day' => ['required', 'integer', 'min:1'],
            'itinerary.*.title' => ['required', 'string', 'max:255'],
            'itinerary.*.description' => ['nullable', 'string'],
            'facilities_included' => ['required', 'array', 'min:1'],
            'facilities_included.*' => ['required', 'string', 'max:255'],
            'cover_image' => [
                $isUpdate ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul paket wisata wajib diisi.',
            'category.required' => 'Kategori paket wisata wajib dipilih.',
            'category.in' => 'Kategori paket wisata tidak valid.',
            'destination.required' => 'Destinasi wajib diisi.',
            'duration.required' => 'Durasi paket wisata wajib diisi.',
            'price.required' => 'Harga paket wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka yang valid.',
            'price.min' => 'Harga tidak boleh bernilai negatif.',
            'quota.required' => 'Kuota peserta wajib diisi.',
            'quota.integer' => 'Kuota peserta harus berupa bilangan bulat.',
            'summary.required' => 'Ringkasan paket wajib diisi.',
            'summary.max' => 'Ringkasan maksimal 500 karakter.',
            'description.required' => 'Deskripsi lengkap wajib diisi.',
            'itinerary.required' => 'Minimal satu baris itinerary wajib diisi.',
            'itinerary.min' => 'Minimal satu baris itinerary wajib diisi.',
            'itinerary.*.title.required' => 'Judul kegiatan pada setiap hari itinerary wajib diisi.',
            'facilities_included.required' => 'Minimal satu fasilitas edukasi wajib diisi.',
            'facilities_included.min' => 'Minimal satu fasilitas edukasi wajib diisi.',
            'cover_image.required' => 'Gambar cover paket wisata wajib diunggah.',
            'cover_image.image' => 'Berkas cover harus berupa gambar.',
            'cover_image.mimes' => 'Format gambar cover harus JPG, JPEG, PNG, atau WEBP.',
            'cover_image.max' => 'Ukuran gambar cover maksimal 2 MB (2048 KB).',
        ];
    }
}
