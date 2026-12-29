<x-layouts.admin :title="$isEdit ? 'Edit Tautan Situs' : 'Tambah Tautan Situs'">
    <div class="mb-6">
        <a href="{{ route('admin.site-links.index') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Tautan Situs</a>
        <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface mt-1">{{ $isEdit ? 'Edit Tautan Situs' : 'Tambah Tautan Situs' }}</h1>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.site-links.update', $link) : route('admin.site-links.store') }}" class="max-w-xl bg-surface border border-outline rounded-2xl p-6 space-y-4">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Label Tautan *</span>
            <input type="text" name="label" value="{{ old('label', $link->label) }}" required class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
        </label>

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Kategori *</span>
            <select name="category" required class="w-full min-h-[44px] px-3 rounded-[10px] border border-outline-strong text-sm">
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" @selected(old('category', $link->category) === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
        </label>

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">URL Lengkap *</span>
            <input type="url" name="url" value="{{ old('url', $link->url) }}" placeholder="https://..." required class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
        </label>

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Urutan</span>
            <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $link->sort_order) }}" class="w-32 min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
        </label>

        <div class="pt-4 border-t border-outline flex justify-end gap-3">
            <a href="{{ route('admin.site-links.index') }}" class="min-h-[44px] px-5 rounded-xl border border-outline-strong text-sm font-semibold flex items-center">Batal</a>
            <button type="submit" class="min-h-[44px] px-6 rounded-xl bg-primary text-on-primary text-sm font-semibold">Simpan</button>
        </div>
    </form>
</x-layouts.admin>
