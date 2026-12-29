<x-layouts.admin :title="$isEdit ? 'Edit Foto Galeri' : 'Unggah Foto Galeri'">
    <div class="mb-6">
        <a href="{{ route('admin.tour-galleries.index') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Daftar Galeri</a>
        <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface mt-1">
            {{ $isEdit ? 'Edit Foto Galeri Wisata' : 'Unggah Foto Galeri Wisata' }}
        </h1>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.tour-galleries.update', $gallery) : route('admin.tour-galleries.store') }}" enctype="multipart/form-data" class="max-w-2xl bg-surface border border-outline rounded-2xl p-6 space-y-4 shadow-[0_10px_30px_rgba(15,61,62,0.06)]">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Judul Foto *</span>
            <input type="text" name="title" value="{{ old('title', $gallery->title) }}" required class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
        </label>

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Paket Wisata Terkait (Opsional)</span>
            <select name="tour_package_id" class="w-full min-h-[44px] px-3 rounded-[10px] border border-outline-strong text-sm">
                <option value="">Umum / Tanpa Paket Tertentu</option>
                @foreach ($packages as $pkg)
                    <option value="{{ $pkg->id }}" @selected((string) old('tour_package_id', $gallery->tour_package_id) === (string) $pkg->id)>{{ $pkg->title }}</option>
                @endforeach
            </select>
        </label>

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Keterangan (Caption)</span>
            <textarea name="caption" rows="3" maxlength="500" class="w-full p-3 rounded-[10px] border border-outline-strong text-sm">{{ old('caption', $gallery->caption) }}</textarea>
        </label>

        <div>
            <span class="block text-sm font-semibold text-on-surface mb-1">Berkas Foto {{ $isEdit ? '' : '*' }}</span>
            @if ($gallery->image_url)
                <div class="mb-3 w-48 aspect-[4/3] rounded-xl overflow-hidden border border-outline">
                    <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover">
                </div>
            @endif
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" {{ $isEdit ? '' : 'required' }} class="w-full text-xs text-on-surface-variant file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:bg-primary-container file:text-primary file:font-semibold">
            <p class="mt-1 text-xs text-on-surface-variant">JPG, JPEG, PNG, atau WEBP, maks. 2 MB.</p>
        </div>

        <label class="flex items-center gap-2 min-h-[44px] cursor-pointer">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $gallery->is_published)) class="rounded border-outline-strong text-primary focus:ring-accent">
            <span class="text-sm font-semibold text-on-surface">Tampilkan di Galeri Publik</span>
        </label>

        <div class="pt-4 border-t border-outline flex justify-end gap-3">
            <a href="{{ route('admin.tour-galleries.index') }}" class="min-h-[44px] px-5 rounded-xl border border-outline-strong text-sm font-semibold flex items-center">Batal</a>
            <button type="submit" class="min-h-[44px] px-6 rounded-xl bg-primary text-on-primary text-sm font-semibold">Simpan Foto</button>
        </div>
    </form>
</x-layouts.admin>
