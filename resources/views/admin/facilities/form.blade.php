<x-layouts.admin :title="$isEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas'">
    <div class="mb-6">
        <a href="{{ route('admin.facilities.index') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Fasilitas</a>
        <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface mt-1">{{ $isEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas' }}</h1>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}" enctype="multipart/form-data" class="max-w-2xl bg-surface border border-outline rounded-2xl p-6 space-y-4">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Nama Fasilitas *</span>
            <input type="text" name="name" value="{{ old('name', $facility->name) }}" required class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
        </label>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <label class="block">
                <span class="block text-sm font-semibold text-on-surface mb-1">Lokasi *</span>
                <input type="text" name="location" value="{{ old('location', $facility->location) }}" required class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
            </label>
            <label class="block">
                <span class="block text-sm font-semibold text-on-surface mb-1">Kapasitas</span>
                <input type="number" min="0" name="capacity" value="{{ old('capacity', $facility->capacity) }}" class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
            </label>
        </div>

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Deskripsi *</span>
            <textarea name="description" rows="5" required class="w-full p-3 rounded-[10px] border border-outline-strong text-sm">{{ old('description', $facility->description) }}</textarea>
        </label>

        <div>
            <span class="block text-sm font-semibold text-on-surface mb-1">Foto Fasilitas (Opsional)</span>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="w-full text-xs text-on-surface-variant file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:bg-primary-container file:text-primary file:font-semibold">
        </div>

        <div class="pt-4 border-t border-outline flex justify-end gap-3">
            <a href="{{ route('admin.facilities.index') }}" class="min-h-[44px] px-5 rounded-xl border border-outline-strong text-sm font-semibold flex items-center">Batal</a>
            <button type="submit" class="min-h-[44px] px-6 rounded-xl bg-primary text-on-primary text-sm font-semibold">Simpan</button>
        </div>
    </form>
</x-layouts.admin>
