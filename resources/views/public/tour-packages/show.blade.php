<x-layouts.public :title="$package->title" :metaDescription="$package->summary">
    @php
        $waNumber = preg_replace('/\D+/', '', (string) config('portal.whatsapp', '628125550115'));
        $waText = rawurlencode("Halo Unit Wisata Edukasi Poltekpar Nusantara, saya ingin menanyakan jadwal paket \"{$package->title}\".");
        $waUrl = "https://wa.me/{$waNumber}?text={$waText}";
        $eduEmail = config('portal.education_email', config('portal.email'));

        $galleryJson = $galleries->map(fn ($g) => [
            'title' => $g->title,
            'caption' => $g->caption ?? '',
            'image_url' => $g->image_url,
        ])->values();
    @endphp

    {{-- Hero Banner --}}
    <section class="relative bg-primary-dark text-white overflow-hidden">
        @if ($package->cover_url)
            <img src="{{ $package->cover_url }}" alt="{{ $package->title }}" class="absolute inset-0 w-full h-full object-cover opacity-30">
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-primary-dark via-primary-dark/80 to-primary-dark/65"></div>

        <div class="relative z-10 max-w-[1240px] mx-auto px-4 lg:px-6 py-12 lg:py-16">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-white/75 mb-4">
                <a href="{{ route('home') }}" class="hover:text-accent-container">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('paket-wisata.index') }}" class="hover:text-accent-container">Paket Wisata Edukasi</a>
                <span aria-hidden="true">/</span>
                <span class="text-accent-container font-semibold line-clamp-1">{{ $package->title }}</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2 mb-3">
                <span class="px-3 py-1 rounded-full bg-primary-container text-primary text-xs font-semibold">{{ $package->category_label }}</span>
                @if ($package->is_featured)
                    <span class="px-3 py-1 rounded-full bg-accent-container text-on-accent-container text-xs font-semibold">Paket Unggulan</span>
                @endif
            </div>

            <h1 class="font-serif font-bold text-3xl sm:text-[40px] sm:leading-[48px] max-w-3xl">{{ $package->title }}</h1>

            <div class="mt-4 flex flex-wrap items-center gap-4 text-sm text-white/85">
                <span>Destinasi: <strong class="text-white">{{ $package->destination }}</strong></span>
                <span aria-hidden="true">•</span>
                <span>Durasi: <strong class="text-white">{{ $package->duration }}</strong></span>
                <span aria-hidden="true">•</span>
                <span class="tabular-nums">Kuota: <strong class="text-white">{{ $package->quota }} peserta</strong></span>
            </div>
        </div>
    </section>

    {{-- Main Content + Sticky Contact Card --}}
    <section
        class="py-10 lg:py-14 pb-24 lg:pb-14"
        x-data="{
            lightboxOpen: false,
            activeIndex: 0,
            photos: {{ Js::from($galleryJson) }},
            openPhoto(i) { this.activeIndex = i; this.lightboxOpen = true; },
            next() { if (this.photos.length) this.activeIndex = (this.activeIndex + 1) % this.photos.length; },
            prev() { if (this.photos.length) this.activeIndex = (this.activeIndex - 1 + this.photos.length) % this.photos.length; }
        }"
        @keydown.escape.window="lightboxOpen = false"
    >
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Left Column (8 cols) --}}
            <div class="lg:col-span-8 flex flex-col gap-8">
                @if ($package->cover_url)
                    <div class="rounded-2xl overflow-hidden border border-outline shadow-[0_10px_30px_rgba(15,61,62,0.08)] bg-primary-container aspect-[16/9]">
                        <img src="{{ $package->cover_url }}" alt="{{ $package->title }}" class="w-full h-full object-cover">
                    </div>
                @endif

                {{-- Deskripsi --}}
                <div class="bg-surface border border-outline rounded-2xl p-6 sm:p-8 shadow-[0_10px_30px_rgba(15,61,62,0.06)]">
                    <h2 class="font-serif font-semibold text-2xl text-on-surface mb-3">Deskripsi Program</h2>
                    <p class="text-base font-medium text-primary mb-4 leading-relaxed">{{ $package->summary }}</p>
                    <div class="space-y-4 text-sm sm:text-base text-on-surface-variant leading-relaxed max-w-[720px]">
                        @foreach (preg_split('/\R{2,}/', trim((string) $package->description)) as $paragraph)
                            @if (trim($paragraph) !== '')
                                <p>{{ trim($paragraph) }}</p>
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- Timeline Itinerary --}}
                <div class="bg-surface border border-outline rounded-2xl p-6 sm:p-8 shadow-[0_10px_30px_rgba(15,61,62,0.06)]">
                    <h2 class="font-serif font-semibold text-2xl text-on-surface mb-6">Rangkaian Kegiatan (Itinerary)</h2>
                    @if (! empty($package->itinerary))
                        <ol class="relative border-l-2 border-accent/60 ml-4 space-y-6">
                            @foreach ($package->itinerary as $item)
                                <li class="pl-6 relative">
                                    <span class="absolute -left-[15px] top-0.5 w-7 h-7 rounded-full bg-accent text-on-accent font-bold text-xs flex items-center justify-center tabular-nums">
                                        {{ $item['day'] ?? $loop->iteration }}
                                    </span>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-accent-hover">Hari {{ $item['day'] ?? $loop->iteration }}</p>
                                    <h3 class="font-semibold text-base sm:text-lg text-on-surface mt-0.5">{{ $item['title'] ?? 'Sesi Edukasi' }}</h3>
                                    @if (! empty($item['description']))
                                        <p class="mt-1.5 text-sm text-on-surface-variant leading-relaxed">{{ $item['description'] }}</p>
                                    @endif
                                </li>
                            @endforeach
                        </ol>
                    @else
                        <p class="text-sm text-on-surface-variant">Rincian jadwal kegiatan disesuaikan bersama tim edukasi.</p>
                    @endif
                </div>

                {{-- Checklist Fasilitas Edukasi --}}
                <div class="bg-surface border border-outline rounded-2xl p-6 sm:p-8 shadow-[0_10px_30px_rgba(15,61,62,0.06)]">
                    <h2 class="font-serif font-semibold text-2xl text-on-surface mb-5">Fasilitas Edukasi Termasuk</h2>
                    @if (! empty($package->facilities_included))
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            @foreach ($package->facilities_included as $facItem)
                                <li class="flex items-start gap-2.5 text-sm text-on-surface">
                                    <span class="w-5 h-5 rounded-full bg-success-container text-success flex items-center justify-center shrink-0 mt-0.5">✓</span>
                                    <span>{{ $facItem }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                {{-- Galeri Terkait --}}
                <div class="bg-surface border border-outline rounded-2xl p-6 sm:p-8 shadow-[0_10px_30px_rgba(15,61,62,0.06)]">
                    <div class="flex items-center justify-between gap-2 mb-5">
                        <h2 class="font-serif font-semibold text-2xl text-on-surface">Galeri Dokumentasi Terkait</h2>
                        <a href="{{ route('galeri-wisata.index', ['paket' => $package->slug]) }}" class="text-sm font-semibold text-primary hover:underline">Lihat di Galeri</a>
                    </div>

                    @if ($galleries->isNotEmpty())
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            @foreach ($galleries as $idx => $photo)
                                <button
                                    type="button"
                                    @click="openPhoto({{ $idx }})"
                                    class="group relative aspect-[16/10] rounded-xl overflow-hidden border border-outline bg-primary-container text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                                >
                                    @if ($photo->image_url)
                                        <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent flex items-end p-3">
                                        <span class="text-xs font-semibold text-white line-clamp-1">{{ $photo->title }}</span>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-on-surface-variant">Belum ada dokumentasi galeri khusus untuk paket wisata ini.</p>
                    @endif
                </div>
            </div>

            {{-- Right Sticky Sidebar (4 cols) --}}
            <aside id="kontak-edukasi" class="lg:col-span-4 bg-surface border border-outline rounded-2xl p-6 shadow-[0_10px_30px_rgba(15,61,62,0.08)] lg:sticky lg:top-24">
                <p class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant">Biaya Kunjungan Edukasi</p>
                <p class="mt-1 font-serif font-bold text-3xl text-primary tabular-nums">
                    {{ $package->formatted_price }}
                    <span class="font-sans font-normal text-sm text-on-surface-variant">/ peserta</span>
                </p>

                <dl class="mt-5 pt-4 border-t border-outline space-y-2.5 text-sm">
                    <div class="flex justify-between gap-2">
                        <dt class="text-on-surface-variant">Kategori</dt>
                        <dd class="font-semibold text-on-surface">{{ $package->category_label }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-on-surface-variant">Durasi</dt>
                        <dd class="font-semibold text-on-surface">{{ $package->duration }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-on-surface-variant">Kuota Rombongan</dt>
                        <dd class="font-semibold text-on-surface tabular-nums">{{ $package->quota }} peserta</dd>
                    </div>
                </dl>

                <div class="mt-6 flex flex-col gap-3">
                    <a
                        href="{{ $waUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="w-full min-h-[48px] px-4 rounded-xl bg-accent text-on-accent hover:bg-accent-hover hover:text-white font-semibold text-sm flex items-center justify-center gap-2 transition-colors"
                    >
                        <span>Hubungi via WhatsApp Edukasi</span>
                    </a>
                    <a
                        href="mailto:{{ $eduEmail }}?subject={{ rawurlencode('Reservasi Wisata Edukasi: '.$package->title) }}"
                        class="w-full min-h-[44px] px-4 rounded-xl border border-primary text-primary hover:bg-primary-container font-semibold text-sm flex items-center justify-center transition-colors"
                    >
                        Email Unit Edukasi
                    </a>
                </div>

                <div class="mt-6 pt-5 border-t border-outline text-xs text-on-surface-variant space-y-2">
                    <p class="font-semibold text-on-surface">Kontak Resmi Wisata Edukasi</p>
                    @if ($educationContacts->isNotEmpty())
                        <ul class="space-y-1.5">
                            @foreach ($educationContacts as $contact)
                                <li>
                                    <a href="{{ $contact->url }}" target="_blank" rel="noopener noreferrer" class="text-primary hover:underline font-medium">
                                        {{ $contact->label }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p>Telp: {{ config('portal.phone') }}</p>
                        <p>Email: {{ $eduEmail }}</p>
                    @endif
                    <p class="pt-1 text-[11px] leading-relaxed">
                        Pemesanan jadwal rombongan dilakukan langsung melalui kontak edukasi resmi Poltekpar Nusantara (tanpa pembayaran online di situs ini).
                    </p>
                </div>
            </aside>
        </div>

        {{-- Related Packages --}}
        @if ($relatedPackages->isNotEmpty())
            <div class="max-w-[1240px] mx-auto px-4 lg:px-6 mt-14 pt-12 border-t border-outline">
                <x-section-header eyebrow="Rekomendasi" title="Paket Wisata Edukasi Lainnya" />
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($relatedPackages as $rel)
                        <x-tour-card :package="$rel" />
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Mobile Sticky Bottom CTA --}}
        <div class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-surface border-t border-outline px-4 py-3 flex items-center justify-between gap-3 shadow-lg">
            <div>
                <p class="font-serif font-bold text-lg text-primary tabular-nums leading-tight">{{ $package->formatted_price }}</p>
                <p class="text-[11px] text-on-surface-variant">Per peserta • {{ $package->duration }}</p>
            </div>
            <a href="#kontak-edukasi" class="min-h-[44px] px-5 rounded-xl bg-accent text-on-accent font-semibold text-sm inline-flex items-center justify-center">
                Pesan Sekarang
            </a>
        </div>

        {{-- Lightbox Modal --}}
        <div
            x-cloak
            x-show="lightboxOpen"
            class="fixed inset-0 z-50 bg-black/85 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-label="Pratinjau foto paket wisata"
            @click.self="lightboxOpen = false"
        >
            <div class="relative max-w-3xl w-full">
                <div class="flex items-center justify-between text-white mb-3">
                    <span class="text-xs font-semibold tabular-nums" x-text="(activeIndex + 1) + ' / ' + photos.length"></span>
                    <button type="button" @click="lightboxOpen = false" aria-label="Tutup pratinjau" class="w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center text-white">✕</button>
                </div>
                <template x-if="photos[activeIndex]">
                    <div class="bg-surface rounded-2xl overflow-hidden">
                        <img :src="photos[activeIndex].image_url" :alt="photos[activeIndex].title" class="w-full max-h-[65vh] object-contain bg-black">
                        <div class="p-4 flex items-center justify-between gap-4">
                            <div>
                                <h3 class="font-semibold text-base text-on-surface" x-text="photos[activeIndex].title"></h3>
                                <p class="text-sm text-on-surface-variant" x-text="photos[activeIndex].caption"></p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0" x-show="photos.length > 1">
                                <button type="button" @click="prev()" aria-label="Foto sebelumnya" class="w-11 h-11 rounded-xl border border-outline flex items-center justify-center">‹</button>
                                <button type="button" @click="next()" aria-label="Foto berikutnya" class="w-11 h-11 rounded-xl border border-outline flex items-center justify-center">›</button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>
</x-layouts.public>
