<x-layouts.admin title="Edit Halaman Profil">
    <div class="mb-6">
        <a href="{{ route('admin.pages.index') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Halaman Profil</a>
        <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface mt-1">Edit Halaman: {{ $page->slug }}</h1>
    </div>

    <form method="POST" action="{{ route('admin.pages.update', $page) }}" enctype="multipart/form-data" class="max-w-3xl bg-surface border border-outline rounded-2xl p-6 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <span class="block text-xs font-semibold text-on-surface-variant">Slug Baku (Tidak dapat diubah)</span>
            <input type="text" value="{{ $page->slug }}" disabled class="mt-1 w-full min-h-[44px] px-4 rounded-[10px] bg-surface-subtle border border-outline text-sm text-on-surface-variant">
        </div>

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Judul Halaman *</span>
            <input type="text" name="title" value="{{ old('title', $page->title) }}" required class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
        </label>

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Subjudul / Jabatan Pimpinan</span>
            <input type="text" name="subtitle" value="{{ old('subtitle', $page->subtitle) }}" class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
        </label>

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Isi Halaman *</span>
            <textarea name="content" rows="10" required class="w-full p-3 rounded-[10px] border border-outline-strong text-sm">{{ old('content', $page->content) }}</textarea>
        </label>

        <div>
            <span class="block text-sm font-semibold text-on-surface mb-1">Gambar Pendukung (Opsional)</span>
            @if ($page->image_url)
                <img src="{{ $page->image_url }}" alt="{{ $page->title }}" class="mb-3 w-44 rounded-xl border border-outline">
            @endif
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full text-xs text-on-surface-variant file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:bg-primary-container file:text-primary file:font-semibold">
        </div>

        <div class="pt-4 border-t border-outline flex justify-end gap-3">
            <a href="{{ route('admin.pages.index') }}" class="min-h-[44px] px-5 rounded-xl border border-outline-strong text-sm font-semibold flex items-center">Batal</a>
            <button type="submit" class="min-h-[44px] px-6 rounded-xl bg-primary text-on-primary text-sm font-semibold">Simpan Perubahan</button>
        </div>
    </form>
</x-layouts.admin>
