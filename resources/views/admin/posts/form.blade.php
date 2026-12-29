<x-layouts.admin :title="$isEdit ? 'Edit Publikasi' : 'Tambah Publikasi'">
    <div class="mb-6">
        <a href="{{ route('admin.posts.index') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Berita & Pengumuman</a>
        <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface mt-1">
            {{ $isEdit ? 'Edit Berita / Pengumuman' : 'Tambah Berita / Pengumuman' }}
        </h1>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.posts.update', $post) : route('admin.posts.store') }}" enctype="multipart/form-data" class="max-w-3xl bg-surface border border-outline rounded-2xl p-6 space-y-4 shadow-[0_10px_30px_rgba(15,61,62,0.06)]">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <label class="block">
                <span class="block text-sm font-semibold text-on-surface mb-1">Tipe Publikasi *</span>
                <select name="type" required class="w-full min-h-[44px] px-3 rounded-[10px] border border-outline-strong text-sm">
                    @foreach ($types as $k => $label)
                        <option value="{{ $k }}" @selected(old('type', $post->type) === $k)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            <label class="block">
                <span class="block text-sm font-semibold text-on-surface mb-1">Kategori</span>
                <input type="text" name="category" list="kategori-berita" value="{{ old('category', $post->category) }}" class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
                <datalist id="kategori-berita">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}">
                    @endforeach
                </datalist>
            </label>
        </div>

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Judul *</span>
            <input type="text" name="title" value="{{ old('title', $post->title) }}" required class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
        </label>

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Ringkasan (maks. 500 karakter)</span>
            <textarea name="excerpt" rows="2" maxlength="500" class="w-full p-3 rounded-[10px] border border-outline-strong text-sm">{{ old('excerpt', $post->excerpt) }}</textarea>
        </label>

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Isi Artikel / Pengumuman *</span>
            <textarea name="content" rows="7" required class="w-full p-3 rounded-[10px] border border-outline-strong text-sm">{{ old('content', $post->content) }}</textarea>
        </label>

        <div>
            <span class="block text-sm font-semibold text-on-surface mb-1">Gambar Thumbnail (Opsional)</span>
            @if ($post->thumbnail_url)
                <div class="mb-3 w-48 aspect-[16/10] rounded-xl overflow-hidden border border-outline">
                    <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                </div>
            @endif
            <input type="file" name="thumbnail" accept=".jpg,.jpeg,.png,.webp" class="w-full text-xs text-on-surface-variant file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:bg-primary-container file:text-primary file:font-semibold">
        </div>

        <label class="flex items-center gap-2 min-h-[44px] cursor-pointer">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published)) class="rounded border-outline-strong text-primary focus:ring-accent">
            <span class="text-sm font-semibold text-on-surface">Terbitkan Sekarang</span>
        </label>

        <div class="pt-4 border-t border-outline flex justify-end gap-3">
            <a href="{{ route('admin.posts.index') }}" class="min-h-[44px] px-5 rounded-xl border border-outline-strong text-sm font-semibold flex items-center">Batal</a>
            <button type="submit" class="min-h-[44px] px-6 rounded-xl bg-primary text-on-primary text-sm font-semibold">Simpan Publikasi</button>
        </div>
    </form>
</x-layouts.admin>
