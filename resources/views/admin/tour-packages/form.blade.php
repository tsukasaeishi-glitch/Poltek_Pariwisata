@php
    $initialItinerary = old('itinerary', $package->itinerary ?: [['day' => 1, 'title' => '', 'description' => '']]);
    $initialFacilities = old('facilities_included', $package->facilities_included ?: ['']);
    if (is_string($initialFacilities)) {
        $initialFacilities = preg_split('/\R+/', $initialFacilities) ?: [''];
    }
@endphp

<x-layouts.admin :title="$isEdit ? 'Edit Paket Wisata' : 'Tambah Paket Wisata'">
    <div class="flex items-center justify-between gap-4 mb-6">
        <div>
            <a href="{{ route('admin.tour-packages.index') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Daftar Paket Wisata</a>
            <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface mt-1">
                {{ $isEdit ? 'Edit Paket Wisata Edukasi' : 'Tambah Paket Wisata Edukasi' }}
            </h1>
        </div>
    </div>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.tour-packages.update', $package) : route('admin.tour-packages.store') }}"
        enctype="multipart/form-data"
        class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"
        x-data="{
            itinerary: {{ Js::from(array_values($initialItinerary)) }},
            facilities: {{ Js::from(array_values($initialFacilities)) }},
            addDay() {
                this.itinerary.push({ day: this.itinerary.length + 1, title: '', description: '' });
            },
            removeDay(i) {
                if (this.itinerary.length > 1) this.itinerary.splice(i, 1);
            },
            addFacility() {
                this.facilities.push('');
            },
            removeFacility(i) {
                if (this.facilities.length > 1) this.facilities.splice(i, 1);
            }
        }"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        {{-- Left Column --}}
        <div class="lg:col-span-8 flex flex-col gap-6">
            <section class="bg-surface border border-outline rounded-2xl p-6 space-y-4 shadow-[0_10px_30px_rgba(15,61,62,0.06)]">
                <h2 class="font-semibold text-lg text-on-surface pb-3 border-b border-outline">Informasi Dasar</h2>

                <label class="block">
                    <span class="block text-sm font-semibold text-on-surface mb-1">Judul Paket Wisata *</span>
                    <input type="text" name="title" value="{{ old('title', $package->title) }}" required class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="block">
                        <span class="block text-sm font-semibold text-on-surface mb-1">Kategori *</span>
                        <select name="category" required class="w-full min-h-[44px] px-3 rounded-[10px] border border-outline-strong text-sm">
                            @foreach ($categories as $k => $label)
                                <option value="{{ $k }}" @selected(old('category', $package->category) === $k)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="block">
                        <span class="block text-sm font-semibold text-on-surface mb-1">Durasi *</span>
                        <select name="duration" required class="w-full min-h-[44px] px-3 rounded-[10px] border border-outline-strong text-sm">
                            @foreach ($durations as $dur)
                                <option value="{{ $dur }}" @selected(old('duration', $package->duration) === $dur)>{{ $dur }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <label class="block">
                    <span class="block text-sm font-semibold text-on-surface mb-1">Destinasi / Lokasi Kunjungan *</span>
                    <input type="text" name="destination" value="{{ old('destination', $package->destination) }}" required class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="block">
                        <span class="block text-sm font-semibold text-on-surface mb-1">Harga per Peserta (Rp) *</span>
                        <input type="number" min="0" step="1" name="price" value="{{ old('price', $package->price ? (int) $package->price : '') }}" required class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm tabular-nums">
                    </label>
                    <label class="block">
                        <span class="block text-sm font-semibold text-on-surface mb-1">Kuota Peserta *</span>
                        <input type="number" min="0" name="quota" value="{{ old('quota', $package->quota) }}" required class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm tabular-nums">
                    </label>
                </div>

                <label class="block">
                    <span class="block text-sm font-semibold text-on-surface mb-1">Ringkasan Singkat (maks. 500 karakter) *</span>
                    <textarea name="summary" rows="2" maxlength="500" required class="w-full p-3 rounded-[10px] border border-outline-strong text-sm">{{ old('summary', $package->summary) }}</textarea>
                </label>

                <label class="block">
                    <span class="block text-sm font-semibold text-on-surface mb-1">Deskripsi Lengkap *</span>
                    <textarea name="description" rows="5" required class="w-full p-3 rounded-[10px] border border-outline-strong text-sm">{{ old('description', $package->description) }}</textarea>
                </label>
            </section>

            {{-- Repeatable Itinerary --}}
            <section class="bg-surface border border-outline rounded-2xl p-6 space-y-4 shadow-[0_10px_30px_rgba(15,61,62,0.06)]">
                <div class="flex items-center justify-between pb-3 border-b border-outline">
                    <h2 class="font-semibold text-lg text-on-surface">Itinerary per Hari *</h2>
                    <button type="button" @click="addDay()" class="min-h-[40px] px-4 rounded-xl border border-primary text-primary text-xs font-semibold">+ Tambah Hari</button>
                </div>
                <div class="space-y-3">
                    <template x-for="(row, idx) in itinerary" :key="idx">
                        <div class="p-4 rounded-xl bg-background border border-outline space-y-2.5">
                            <div class="flex items-center gap-2">
                                <input type="number" min="1" :name="`itinerary[${idx}][day]`" x-model="row.day" placeholder="Hari" class="w-20 min-h-[40px] px-3 rounded-[10px] border border-outline-strong bg-surface text-sm">
                                <input type="text" :name="`itinerary[${idx}][title]`" x-model="row.title" placeholder="Judul kegiatan hari ini" required class="flex-1 min-h-[40px] px-3 rounded-[10px] border border-outline-strong bg-surface text-sm">
                                <button type="button" @click="removeDay(idx)" x-show="itinerary.length > 1" class="px-3 min-h-[40px] rounded-lg text-error hover:bg-error-container text-xs font-semibold">Hapus</button>
                            </div>
                            <textarea :name="`itinerary[${idx}][description]`" x-model="row.description" rows="2" placeholder="Uraian kegiatan..." class="w-full p-2.5 rounded-[10px] border border-outline-strong bg-surface text-sm"></textarea>
                        </div>
                    </template>
                </div>
            </section>

            {{-- Repeatable Facilities Included --}}
            <section class="bg-surface border border-outline rounded-2xl p-6 space-y-4 shadow-[0_10px_30px_rgba(15,61,62,0.06)]">
                <div class="flex items-center justify-between pb-3 border-b border-outline">
                    <h2 class="font-semibold text-lg text-on-surface">Fasilitas Edukasi Termasuk *</h2>
                    <button type="button" @click="addFacility()" class="min-h-[40px] px-4 rounded-xl border border-primary text-primary text-xs font-semibold">+ Tambah Fasilitas</button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <template x-for="(fac, fIdx) in facilities" :key="fIdx">
                        <div class="flex items-center gap-2">
                            <input type="text" :name="`facilities_included[${fIdx}]`" x-model="facilities[fIdx]" placeholder="Contoh: Modul belajar & sertifikat" required class="flex-1 min-h-[44px] px-3 rounded-[10px] border border-outline-strong text-sm">
                            <button type="button" @click="removeFacility(fIdx)" x-show="facilities.length > 1" class="px-2.5 min-h-[44px] rounded-lg text-error hover:bg-error-container text-xs font-semibold">✕</button>
                        </div>
                    </template>
                </div>
            </section>
        </div>

        {{-- Right Sidebar --}}
        <aside class="lg:col-span-4 flex flex-col gap-6">
            <section class="bg-surface border border-outline rounded-2xl p-6 space-y-4 shadow-[0_10px_30px_rgba(15,61,62,0.06)]">
                <h2 class="font-semibold text-lg text-on-surface">Gambar Cover {{ $isEdit ? '' : '*' }}</h2>
                @if ($package->cover_url)
                    <div class="aspect-[16/10] rounded-xl overflow-hidden border border-outline bg-primary-container">
                        <img src="{{ $package->cover_url }}" alt="{{ $package->title }}" class="w-full h-full object-cover">
                    </div>
                @endif
                <input type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp" {{ $isEdit ? '' : 'required' }} class="w-full text-xs text-on-surface-variant file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:bg-primary-container file:text-primary file:font-semibold">
                <p class="text-xs text-on-surface-variant">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</p>
            </section>

            <section class="bg-surface border border-outline rounded-2xl p-6 space-y-4 shadow-[0_10px_30px_rgba(15,61,62,0.06)]">
                <h2 class="font-semibold text-lg text-on-surface">Publikasi</h2>
                @if ($isEdit)
                    <div>
                        <span class="block text-xs font-semibold text-on-surface-variant">Slug Otomatis</span>
                        <p class="mt-1 px-3 py-2 rounded-lg bg-surface-subtle border border-outline text-xs text-on-surface-variant break-all">{{ $package->slug }}</p>
                    </div>
                @endif
                <label class="flex items-center justify-between min-h-[44px] cursor-pointer">
                    <span class="text-sm font-semibold text-on-surface">Paket Unggulan</span>
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $package->is_featured)) class="rounded border-outline-strong text-primary focus:ring-accent">
                </label>
                <label class="flex items-center justify-between min-h-[44px] cursor-pointer">
                    <span class="text-sm font-semibold text-on-surface">Publikasikan di Portal</span>
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $package->is_published)) class="rounded border-outline-strong text-primary focus:ring-accent">
                </label>

                <div class="pt-4 border-t border-outline flex items-center justify-end gap-3">
                    <a href="{{ route('admin.tour-packages.index') }}" class="min-h-[44px] px-5 rounded-xl border border-outline-strong text-sm font-semibold flex items-center">Batal</a>
                    <button type="submit" class="min-h-[44px] px-6 rounded-xl bg-primary text-on-primary hover:bg-primary-hover text-sm font-semibold">Simpan Paket</button>
                </div>
            </section>
        </aside>
    </form>
</x-layouts.admin>
