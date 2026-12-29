<x-layouts.public title="Galeri Wisata Edukasi" metaDescription="Dokumentasi foto kegiatan Paket Wisata Edukasi Politeknik Pariwisata Nusantara.">
    <section class="bg-primary text-on-primary py-12 lg:py-16 border-b border-accent/40">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-on-primary/75 mb-3">
                <a href="{{ route('home') }}" class="hover:text-accent-container">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-accent-container font-semibold">Galeri Wisata Edukasi</span>
            </nav>
            <h1 class="font-serif font-bold text-3xl sm:text-[40px] sm:leading-[48px]">Galeri Wisata Edukasi</h1>
            <p class="mt-2.5 text-sm sm:text-base text-on-primary/85 max-w-2xl">
                Arsip visual kunjungan belajar, praktik gastronomi, konservasi pesisir, dan pengalaman perhotelan di Poltekpar Nusantara.
            </p>
        </div>
    </section>

    <section
        class="py-10 lg:py-14"
        x-data="{
            open: false,
            index: 0,
            items: {{ Js::from($lightboxItems) }},
            show(i) { this.index = i; this.open = true; },
            next() { if (this.items.length) this.index = (this.index + 1) % this.items.length; },
            prev() { if (this.items.length) this.index = (this.index - 1 + this.items.length) % this.items.length; }
        }"
        @keydown.escape.window="open = false"
        @keydown.arrow-right.window="if (open) next()"
        @keydown.arrow-left.window="if (open) prev()"
    >
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            {{-- Filter Chips per Paket --}}
            <div class="flex items-center gap-2 overflow-x-auto pb-3 mb-8" role="navigation" aria-label="Filter Galeri berdasarkan Paket">
                <a
                    href="{{ route('galeri-wisata.index') }}"
                    class="min-h-[44px] px-4 rounded-full text-xs font-semibold inline-flex items-center shrink-0 transition-colors {{ ! $selectedPackage && $paketSlug === '' ? 'bg-primary text-on-primary' : 'bg-surface border border-outline text-on-surface hover:border-primary' }}"
                >
                    Semua Paket
                </a>
                @foreach ($filterPackages as $pkg)
                    <a
                        href="{{ route('galeri-wisata.index', ['paket' => $pkg->slug]) }}"
                        class="min-h-[44px] px-4 rounded-full text-xs font-semibold inline-flex items-center shrink-0 transition-colors {{ $selectedPackage?->id === $pkg->id ? 'bg-primary text-on-primary' : 'bg-surface border border-outline text-on-surface hover:border-primary' }}"
                    >
                        {{ $pkg->title }}
                    </a>
                @endforeach
            </div>

            @if ($galleries->isNotEmpty())
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                    @foreach ($galleries as $idx => $gallery)
                        <button
                            type="button"
                            @click="show({{ $idx }})"
                            class="group relative aspect-[4/3] rounded-2xl overflow-hidden bg-primary-container border border-outline shadow-[0_10px_30px_rgba(15,61,62,0.06)] text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                        >
                            @if ($gallery->image_url)
                                <img
                                    src="{{ $gallery->image_url }}"
                                    alt="{{ $gallery->title }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                                >
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-primary-dark/90 via-primary-dark/25 to-transparent flex flex-col justify-end p-3.5 sm:p-4">
                                <span class="text-[11px] font-semibold text-accent-container line-clamp-1">
                                    {{ $gallery->tourPackage?->title ?? 'Galeri Umum' }}
                                </span>
                                <span class="text-xs sm:text-sm font-semibold text-white line-clamp-2 mt-0.5">
                                    {{ $gallery->title }}
                                </span>
                            </div>
                        </button>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $galleries->links() }}
                </div>
            @else
                <x-empty-state
                    title="Belum ada foto galeri untuk paket ini."
                    message="Silakan pilih kategori paket wisata edukasi lainnya untuk melihat dokumentasi kegiatan."
                    :resetUrl="route('galeri-wisata.index')"
                    resetLabel="Tampilkan Semua Foto"
                />
            @endif
        </div>

        {{-- Interactive Alpine Lightbox --}}
        <div
            x-cloak
            x-show="open"
            x-transition.opacity.duration.200ms
            class="fixed inset-0 z-50 bg-black/85 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-label="Pratinjau foto galeri wisata"
            @click.self="open = false"
        >
            <div class="max-w-4xl w-full">
                <div class="flex items-center justify-between text-white mb-3">
                    <span class="px-3 py-1 rounded-full bg-white/15 text-xs font-semibold tabular-nums" x-text="(index + 1) + ' / ' + items.length"></span>
                    <button
                        type="button"
                        @click="open = false"
                        aria-label="Tutup lightbox"
                        class="w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center text-lg"
                    >
                        ✕
                    </button>
                </div>

                <template x-if="items[index]">
                    <div class="bg-surface rounded-2xl overflow-hidden shadow-2xl">
                        <div class="relative bg-black flex items-center justify-center">
                            <img :src="items[index].image_url" :alt="items[index].title" class="max-h-[68vh] w-auto object-contain">
                            <button
                                x-show="items.length > 1"
                                type="button"
                                @click="prev()"
                                aria-label="Foto sebelumnya"
                                class="absolute left-3 w-11 h-11 rounded-full bg-black/60 hover:bg-black/80 text-white flex items-center justify-center text-xl"
                            >
                                ‹
                            </button>
                            <button
                                x-show="items.length > 1"
                                type="button"
                                @click="next()"
                                aria-label="Foto berikutnya"
                                class="absolute right-3 w-11 h-11 rounded-full bg-black/60 hover:bg-black/80 text-white flex items-center justify-center text-xl"
                            >
                                ›
                            </button>
                        </div>
                        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <span class="inline-block px-3 py-0.5 rounded-full bg-primary-container text-primary text-xs font-semibold mb-1.5" x-text="items[index].package_title"></span>
                                <h2 class="font-serif font-semibold text-lg text-on-surface" x-text="items[index].title"></h2>
                                <p class="text-sm text-on-surface-variant mt-0.5" x-show="items[index].caption" x-text="items[index].caption"></p>
                            </div>
                            <template x-if="items[index].package_url">
                                <a :href="items[index].package_url" class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl bg-primary text-on-primary text-xs font-semibold shrink-0">
                                    Lihat Paket
                                </a>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>
</x-layouts.public>
