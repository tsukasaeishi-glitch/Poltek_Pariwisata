<x-layouts.admin :title="$isEdit ? 'Edit Testimoni' : 'Tambah Testimoni'">
    <div class="mb-6">
        <a href="{{ route('admin.testimonials.index') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Testimoni</a>
        <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface mt-1">{{ $isEdit ? 'Edit Testimoni' : 'Tambah Testimoni' }}</h1>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" enctype="multipart/form-data" class="max-w-xl bg-surface border border-outline rounded-2xl p-6 space-y-4">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Nama Lengkap *</span>
            <input type="text" name="name" value="{{ old('name', $testimonial->name) }}" required class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
        </label>

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Peran / Jabatan</span>
            <input type="text" name="role_title" value="{{ old('role_title', $testimonial->role_title) }}" class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
        </label>

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Isi Kutipan *</span>
            <textarea name="quote" rows="4" required class="w-full p-3 rounded-[10px] border border-outline-strong text-sm">{{ old('quote', $testimonial->quote) }}</textarea>
        </label>

        <div>
            <span class="block text-sm font-semibold text-on-surface mb-1">Foto Avatar (Opsional)</span>
            <input type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp" class="w-full text-xs text-on-surface-variant file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:bg-primary-container file:text-primary file:font-semibold">
        </div>

        <label class="flex items-center gap-2 min-h-[44px] cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $testimonial->is_active)) class="rounded border-outline-strong text-primary">
            <span class="text-sm font-semibold text-on-surface">Tampilkan di Beranda</span>
        </label>

        <div class="pt-4 border-t border-outline flex justify-end gap-3">
            <a href="{{ route('admin.testimonials.index') }}" class="min-h-[44px] px-5 rounded-xl border border-outline-strong text-sm font-semibold flex items-center">Batal</a>
            <button type="submit" class="min-h-[44px] px-6 rounded-xl bg-primary text-on-primary text-sm font-semibold">Simpan</button>
        </div>
    </form>
</x-layouts.admin>
