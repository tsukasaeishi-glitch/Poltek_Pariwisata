<x-layouts.admin :title="$isEdit ? 'Edit Slide Hero' : 'Tambah Slide Hero'">
    <div class="mb-6">
        <a href="{{ route('admin.hero-slides.index') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Hero Slider</a>
        <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface mt-1">{{ $isEdit ? 'Edit Slide Hero' : 'Tambah Slide Hero' }}</h1>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.hero-slides.update', $slide) : route('admin.hero-slides.store') }}" enctype="multipart/form-data" class="max-w-2xl bg-surface border border-outline rounded-2xl p-6 space-y-4">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Judul Utama *</span>
            <input type="text" name="title" value="{{ old('title', $slide->title) }}" required class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
        </label>

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Subjudul</span>
            <textarea name="subtitle" rows="3" class="w-full p-3 rounded-[10px] border border-outline-strong text-sm">{{ old('subtitle', $slide->subtitle) }}</textarea>
        </label>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <label class="block">
                <span class="block text-sm font-semibold text-on-surface mb-1">Teks Tombol CTA</span>
                <input type="text" name="cta_text" value="{{ old('cta_text', $slide->cta_text) }}" class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
            </label>
            <label class="block">
                <span class="block text-sm font-semibold text-on-surface mb-1">URL Tombol CTA</span>
                <input type="text" name="cta_url" value="{{ old('cta_url', $slide->cta_url) }}" placeholder="/paket-wisata" class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
            </label>
        </div>

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Urutan Tampil</span>
            <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $slide->sort_order) }}" class="w-32 min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
        </label>

        <div>
            <span class="block text-sm font-semibold text-on-surface mb-1">Gambar Hero {{ $isEdit ? '' : '*' }}</span>
            @if ($slide->image_url)
                <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" class="mb-3 w-56 rounded-xl border border-outline">
            @endif
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" {{ $isEdit ? '' : 'required' }} class="w-full text-xs text-on-surface-variant file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:bg-primary-container file:text-primary file:font-semibold">
        </div>

        <label class="flex items-center gap-2 min-h-[44px] cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $slide->is_active)) class="rounded border-outline-strong text-primary">
            <span class="text-sm font-semibold text-on-surface">Aktifkan Slide</span>
        </label>

        <div class="pt-4 border-t border-outline flex justify-end gap-3">
            <a href="{{ route('admin.hero-slides.index') }}" class="min-h-[44px] px-5 rounded-xl border border-outline-strong text-sm font-semibold flex items-center">Batal</a>
            <button type="submit" class="min-h-[44px] px-6 rounded-xl bg-primary text-on-primary text-sm font-semibold">Simpan Slide</button>
        </div>
    </form>
</x-layouts.admin>
