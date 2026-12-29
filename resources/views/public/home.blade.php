<x-layouts.public title="Beranda">
    {{-- 1. Hero Slider (Sesuai Desain Stitch) --}}
    @php
        $slidesData = $heroSlides->map(fn ($s) => [
            'title' => $s->title,
            'subtitle' => $s->subtitle,
            'image' => $s->image_url,
            'cta_text' => $s->cta_text ?: 'Jelajahi Paket Wisata Edukasi',
            'cta_url' => $s->cta_url ?: route('paket-wisata.index'),
        ])->values();
    @endphp

    <section
        aria-label="Sorotan Utama Kampus"
        class="relative bg-primary-dark text-on-primary overflow-hidden"
        x-data="{
            active: 0,
            total: {{ max(1, $slidesData->count()) }},
            timer: null,
            next() { this.active = (this.active + 1) % this.total },
            prev() { this.active = (this.active - 1 + this.total) % this.total },
            init() {
                if (this.total > 1) {
                    this.timer = setInterval(() => this.next(), 6500);
                }
            }
        }"
    >
        @if ($slidesData->isNotEmpty())
            <div class="relative min-h-[540px] lg:min-h-[680px] flex items-center">
                @foreach ($slidesData as $idx => $slide)
                    <div
                        x-cloak
                        x-show="active === {{ $idx }}"
                        x-transition.opacity.duration.500ms
                        class="absolute inset-0"
                    >
                        @if ($slide['image'])
                            <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] }}" class="w-full h-full object-cover object-center">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-r from-primary-dark/95 via-primary-dark/80 to-primary-dark/35"></div>
                    </div>
                @endforeach

                <div class="relative z-10 max-w-[1240px] mx-auto px-4 lg:px-6 py-16 lg:py-24 w-full">
                    <div class="max-w-2xl">
                        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-accent-container text-on-accent-container text-xs font-semibold uppercase tracking-wider mb-6 shadow-sm">
                            <svg class="w-4 h-4 text-accent-hover" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm0 14.2L5 13.38V17c0 2.76 3.13 5 7 5s7-2.24 7-5v-3.62L12 17.2z"/></svg>
                            <span>{{ config('portal.institution_name') }}</span>
                        </span>

                        @foreach ($slidesData as $idx => $slide)
                            <div x-show="active === {{ $idx }}">
                                <h1 class="font-serif font-bold text-[32px] leading-[40px] sm:text-5xl lg:text-[56px] lg:leading-[64px] text-white tracking-tight">
                                    {{ $slide['title'] }}
                                </h1>
                                @if ($slide['subtitle'])
                                    <p class="mt-5 text-base sm:text-[17px] text-white/90 leading-relaxed max-w-xl">
                                        {{ $slide['subtitle'] }}
                                    </p>
                                @endif
                                <div class="mt-8 flex flex-wrap items-center gap-4">
                                    <a href="{{ $slide['cta_url'] }}" class="inline-flex items-center justify-center gap-2.5 min-h-[48px] px-6 rounded-xl bg-accent text-on-accent hover:bg-accent-hover hover:text-white font-semibold text-sm transition-colors shadow-md">
                                        <span>{{ $slide['cta_text'] }}</span>
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                                    </a>
                                    <a href="{{ route('profil.index') }}" class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-xl border border-white/60 text-white hover:bg-white/15 font-semibold text-sm transition-colors backdrop-blur-[2px]">
                                        Profil Kampus
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($slidesData->count() > 1)
                        <div class="mt-12 flex items-center justify-between">
                            <div class="flex items-center gap-2" role="tablist" aria-label="Pilih slide hero">
                                @foreach ($slidesData as $idx => $slide)
                                    <button
                                        type="button"
                                        @click="active = {{ $idx }}"
                                        aria-label="Slide {{ $idx + 1 }}"
                                        :class="active === {{ $idx }} ? 'w-8 bg-accent' : 'w-4 bg-white/40 hover:bg-white/70'"
                                        class="h-2 rounded-full transition-all duration-200"
                                    ></button>
                                @endforeach
                            </div>
                            <div class="flex items-center gap-2.5">
                                <button type="button" @click="prev()" aria-label="Slide sebelumnya" class="w-11 h-11 rounded-full border border-white/40 text-white hover:bg-white/15 inline-flex items-center justify-center transition-colors">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                                </button>
                                <button type="button" @click="next()" aria-label="Slide berikutnya" class="w-11 h-11 rounded-full border border-white/40 text-white hover:bg-white/15 inline-flex items-center justify-center transition-colors">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @else
            <div class="max-w-[1240px] mx-auto px-4 lg:px-6 py-20">
                <h1 class="font-serif font-bold text-3xl sm:text-5xl text-white">{{ config('portal.institution_name') }}</h1>
                <p class="mt-4 text-white/80 max-w-2xl">{{ config('portal.tagline') }}</p>
            </div>
        @endif
    </section>

    {{-- 2. Sambutan Direktur (Bingkai Arsitektural + Verified Seal sesuai Stitch) --}}
    @if ($sambutan)
        @php
            $subtitleParts = explode('—', (string) $sambutan->subtitle, 2);
            $directorName = trim($subtitleParts[0] ?: 'Dr. Hendra Wijaya, M.Par.');
            $directorRole = trim($subtitleParts[1] ?? 'Direktur Politeknik Pariwisata Nusantara');
        @endphp
        <section class="py-14 lg:py-[88px] bg-surface border-b border-outline">
            <div class="max-w-[1240px] mx-auto px-4 lg:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-5">
                    <div class="relative p-4 bg-background rounded-2xl border border-outline shadow-[0_14px_34px_rgba(15,61,62,0.09)]">
                        <div class="aspect-[3/4] rounded-xl overflow-hidden bg-primary-container">
                            @if ($sambutan->image_url)
                                <img src="{{ $sambutan->image_url }}" alt="{{ $sambutan->subtitle ?? $sambutan->title }}" loading="lazy" class="w-full h-full object-cover object-top">
                            @endif
                        </div>
                        <div class="mt-4 pt-4 border-t-2 border-accent flex items-center justify-between gap-3">
                            <div>
                                <p class="font-semibold text-base sm:text-lg text-on-surface leading-snug">{{ $directorName }}</p>
                                <p class="text-xs sm:text-sm text-on-surface-variant">{{ $directorRole }}</p>
                            </div>
                            <span class="w-9 h-9 rounded-full bg-accent-container text-accent-hover flex items-center justify-center shrink-0" aria-hidden="true" title="Pimpinan Resmi Institusi">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M8.603 3.799A4.49 4.49 0 0112 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 013.498 1.307 4.491 4.491 0 011.307 3.497A4.49 4.49 0 0121.75 12a4.49 4.49 0 01-1.549 3.397 4.491 4.491 0 01-1.307 3.497 4.491 4.491 0 01-3.497 1.307A4.49 4.49 0 0112 21.75a4.49 4.49 0 01-3.397-1.549 4.49 4.49 0 01-3.498-1.306 4.491 4.491 0 01-1.307-3.498A4.49 4.49 0 012.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 011.307-3.497 4.49 4.49 0 013.497-1.307zm7.007 6.387a.75.75 0 10-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.75-5.25z" clip-rule="evenodd"/></svg>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 flex flex-col gap-4">
                    <span class="text-xs font-semibold uppercase tracking-[0.14em] text-primary">Sambutan Direktur</span>
                    <h2 class="font-serif font-bold text-3xl sm:text-[40px] sm:leading-[48px] text-on-surface tracking-tight">
                        {{ $sambutan->title }}
                    </h2>
                    <div class="w-16 h-1 bg-accent rounded-full"></div>
                    <blockquote class="mt-2 pl-5 border-l-2 border-accent/70 text-base text-on-surface-variant leading-relaxed italic">
                        &ldquo;{{ \Illuminate\Support\Str::limit(strip_tags($sambutan->content), 420) }}&rdquo;
                    </blockquote>
                    <div class="pt-2">
                        <a href="{{ route('profil.show', 'sambutan') }}" class="inline-flex items-center gap-2 min-h-[44px] text-sm font-semibold text-primary hover:text-primary-hover transition-colors">
                            <span>Baca selengkapnya</span>
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 3. Highlight Paket Wisata Edukasi (MODUL KHUSUS) --}}
    <section class="py-14 lg:py-[88px] bg-background">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            <x-section-header
                eyebrow="Wisata Edukasi"
                title="Paket Wisata Edukasi Unggulan"
                subtitle="Program kunjungan belajar kuliner, warisan budaya, ekowisata pesisir, dan imersi perhotelan yang dipandu langsung oleh sivitas akademika Poltekpar Nusantara."
                :actionUrl="route('paket-wisata.index')"
                actionLabel="Lihat Semua Paket"
            />

            @if ($featuredPackages->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                    @foreach ($featuredPackages as $package)
                        <x-tour-card :package="$package" />
                    @endforeach
                </div>
            @else
                <x-empty-state title="Paket wisata belum tersedia" message="Tim wisata edukasi sedang menyiapkan paket kunjungan terbaru." />
            @endif
        </div>
    </section>

    {{-- 4 & 5. Berita Terbaru & Pengumuman --}}
    <section class="py-14 lg:py-[88px] bg-surface border-y border-outline">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
            <div class="lg:col-span-8">
                <x-section-header
                    eyebrow="Kabar Kampus"
                    title="Berita Terbaru"
                    :actionUrl="route('berita.index')"
                    actionLabel="Semua Berita"
                />
                @if ($latestNews->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 items-stretch">
                        @foreach ($latestNews as $news)
                            <x-post-card :post="$news" />
                        @endforeach
                    </div>
                @else
                    <x-empty-state title="Belum ada berita" message="Berita terbaru kampus akan segera ditampilkan di sini." />
                @endif
            </div>

            <aside class="lg:col-span-4">
                <x-section-header
                    eyebrow="Informasi Resmi"
                    title="Pengumuman"
                    :actionUrl="route('pengumuman.index')"
                    actionLabel="Semua"
                />
                <div class="bg-background border border-outline rounded-2xl p-6 flex flex-col divide-y divide-outline shadow-[0_8px_24px_rgba(15,61,62,0.05)]">
                    @forelse ($announcements as $ann)
                        <article class="py-4 first:pt-0 last:pb-0">
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-accent-container text-on-accent-container text-[11px] font-semibold">
                                    {{ $ann->category ?: 'Pengumuman' }}
                                </span>
                                <span class="text-xs text-on-surface-variant">{{ $ann->formatted_date }}</span>
                            </div>
                            <h3 class="font-semibold text-sm text-on-surface leading-snug">
                                <a href="{{ route('berita.show', $ann->slug) }}" class="hover:text-primary transition-colors">
                                    {{ $ann->title }}
                                </a>
                            </h3>
                        </article>
                    @empty
                        <p class="text-sm text-on-surface-variant py-4">Belum ada pengumuman resmi terbaru.</p>
                    @endforelse
                </div>
            </aside>
        </div>
    </section>

    {{-- 6. Program Studi Unggulan (5 Kartu Ikon Vokasi sesuai Stitch) --}}
    <section class="py-14 lg:py-[88px] bg-background">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            <x-section-header
                eyebrow="Pendidikan Vokasi"
                title="Program Studi Unggulan"
                subtitle="Kurikulum terapan berbasis 70% praktik laboratorium industri perhotelan, seni kuliner, dan pengelolaan destinasi."
                :actionUrl="route('program-studi.index')"
                actionLabel="Semua Program Studi"
            />
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 items-stretch">
                @foreach ($studyPrograms as $idx => $prodi)
                    <a href="{{ route('program-studi.show', $prodi->slug) }}" class="group bg-surface border border-outline rounded-2xl p-5 shadow-[0_10px_28px_rgba(15,61,62,0.06)] hover:-translate-y-0.5 hover:border-primary transition-all duration-200 flex flex-col justify-between gap-4">
                        <div class="flex flex-col gap-2.5">
                            <div class="w-11 h-11 rounded-xl bg-primary-container text-primary group-hover:bg-primary group-hover:text-white transition-colors flex items-center justify-center">
                                @switch($idx % 5)
                                    @case(0)
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
                                        @break
                                    @case(1)
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21"/></svg>
                                        @break
                                    @case(2)
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.871c1.355 0 2.697.056 4.024.166C17.155 8.51 18 9.473 18 10.608v2.513M15 8.25v-1.5m-6 1.5v-1.5m12 9.75l-1.5.75a3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0L3 16.5m15-3.379a48.474 48.474 0 00-6-.371c-2.032 0-4.034.126-6 .371m12 0c.39.049.777.102 1.163.16 1.07.16 1.837 1.094 1.837 2.175v5.169c0 .621-.504 1.125-1.125 1.125H4.125A1.125 1.125 0 013 20.625v-5.17c0-1.08.768-2.014 1.837-2.174A47.78 47.78 0 016 13.12"/></svg>
                                        @break
                                    @case(3)
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582"/></svg>
                                        @break
                                    @default
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                @endswitch
                            </div>
                            <span class="text-xs font-semibold text-primary">{{ $prodi->degree_level }} &bull; Akreditasi {{ $prodi->accreditation }}</span>
                            <h3 class="font-semibold text-base text-on-surface group-hover:text-primary transition-colors leading-snug">{{ $prodi->name }}</h3>
                            <p class="text-xs text-on-surface-variant leading-relaxed line-clamp-3">{{ $prodi->summary }}</p>
                        </div>
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-primary pt-1">
                            <span>Detail Prodi</span>
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. Fasilitas Praktik Unggulan --}}
    <section class="py-14 lg:py-[88px] bg-surface border-t border-outline">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            <x-section-header
                eyebrow="Sarana Praktik"
                title="Fasilitas Praktik Unggulan"
                subtitle="Didukung Edotel Nusantara dan Dapur Gastronomi berstandar hotel internasional di lingkungan kampus."
                :actionUrl="route('fasilitas.index')"
                actionLabel="Semua Fasilitas"
            />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($facilities->take(2) as $facility)
                    <a href="{{ route('fasilitas.show', $facility->slug) }}" class="group bg-background border border-outline rounded-2xl overflow-hidden shadow-[0_12px_32px_rgba(15,61,62,0.08)] hover:-translate-y-0.5 hover:border-primary/50 transition-all duration-200 flex flex-col">
                        <div class="relative aspect-[16/9] bg-primary-container overflow-hidden">
                            @if ($facility->image_url)
                                <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-primary-dark/55 via-transparent to-transparent"></div>
                            <span class="absolute bottom-3 left-4 text-xs font-medium text-white/95 bg-primary-dark/70 backdrop-blur-sm px-3 py-1 rounded-full">
                                {{ $facility->location }}
                            </span>
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between gap-2">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h3 class="font-serif font-semibold text-2xl text-on-surface group-hover:text-primary transition-colors">{{ $facility->name }}</h3>
                                @if ($facility->capacity)
                                    <span class="px-3.5 py-1 rounded-full bg-primary-container text-primary text-xs font-semibold tabular-nums">
                                        Kapasitas {{ $facility->capacity }} {{ str_contains(strtolower($facility->name), 'edotel') ? 'Kamar Praktik' : 'Stasiun' }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-sm text-on-surface-variant line-clamp-2 leading-relaxed mt-1">{{ $facility->description }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8 & 9. Galeri Wisata Edukasi & Testimoni (Layout 7 + 5 sesuai Stitch) --}}
    <section class="py-14 lg:py-[88px] bg-background border-t border-outline">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-7">
                <x-section-header
                    eyebrow="Dokumentasi"
                    title="Galeri Wisata Edukasi"
                    :actionUrl="route('galeri-wisata.index')"
                    actionLabel="Buka Galeri"
                />
                @if ($galleries->isNotEmpty())
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @foreach ($galleries->take(6) as $photo)
                            <a href="{{ route('galeri-wisata.index') }}" class="group relative aspect-square rounded-2xl overflow-hidden bg-primary-container border border-outline shadow-sm">
                                @if ($photo->image_url)
                                    <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-primary-dark/90 via-primary-dark/20 to-transparent opacity-85 group-hover:opacity-100 transition-opacity flex flex-col justify-end p-3.5">
                                    <p class="text-[11px] text-accent-container font-semibold truncate">{{ $photo->tourPackage?->title ?? 'Galeri Umum' }}</p>
                                    <p class="text-xs font-semibold text-white line-clamp-1">{{ $photo->title }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="lg:col-span-5">
                <x-section-header
                    eyebrow="Suara Alumni & Mitra"
                    title="Testimoni"
                />
                @if ($testimonials->isNotEmpty())
                    <div
                        x-data="{ idx: 0, total: {{ $testimonials->count() }} }"
                        class="bg-surface border border-outline rounded-2xl p-6 sm:p-8 shadow-[0_12px_32px_rgba(15,61,62,0.08)] flex flex-col justify-between gap-6"
                    >
                        <div>
                            <svg class="w-10 h-10 text-accent mb-3" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                            @foreach ($testimonials->values() as $tIdx => $testi)
                                <div x-show="idx === {{ $tIdx }}" x-cloak>
                                    <blockquote class="text-base text-on-surface leading-relaxed italic">
                                        &ldquo;{{ $testi->quote }}&rdquo;
                                    </blockquote>
                                    <div class="mt-6 pt-5 border-t border-outline flex items-center gap-3.5">
                                        <div class="w-11 h-11 rounded-full bg-primary text-accent-container border border-accent flex items-center justify-center font-serif font-bold text-sm shrink-0">
                                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($testi->name, 0, 2)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-sm text-on-surface truncate">{{ $testi->name }}</p>
                                            @if ($testi->role_title)
                                                <p class="text-xs text-on-surface-variant line-clamp-2">{{ $testi->role_title }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if ($testimonials->count() > 1)
                            <div class="flex items-center justify-between pt-1">
                                <div class="flex items-center gap-2">
                                    @foreach ($testimonials->values() as $tIdx => $testi)
                                        <button
                                            type="button"
                                            @click="idx = {{ $tIdx }}"
                                            aria-label="Testimoni {{ $tIdx + 1 }}"
                                            :class="idx === {{ $tIdx }} ? 'w-6 bg-primary' : 'w-2 bg-outline-strong'"
                                            class="h-2 rounded-full transition-all"
                                        ></button>
                                    @endforeach
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" @click="idx = (idx - 1 + total) % total" aria-label="Testimoni sebelumnya" class="w-9 h-9 rounded-full border border-outline hover:bg-primary-container text-primary inline-flex items-center justify-center">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                                    </button>
                                    <button type="button" @click="idx = (idx + 1) % total" aria-label="Testimoni berikutnya" class="w-9 h-9 rounded-full border border-outline hover:bg-primary-container text-primary inline-flex items-center justify-center">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- 10. CTA Band --}}
    <section class="bg-primary text-white border-t-2 border-accent">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6 py-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <h2 class="font-serif font-bold text-2xl sm:text-[32px] leading-tight">Rencanakan Kunjungan Edukasi Anda</h2>
                <p class="mt-2 text-sm sm:text-base text-white/85">Konsultasikan jadwal kunjungan sekolah, instansi, atau komunitas bersama tim layanan edukasi kami.</p>
            </div>
            <a href="{{ route('paket-wisata.index') }}" class="inline-flex items-center justify-center gap-2 min-h-[48px] px-6 rounded-xl bg-accent text-on-accent hover:bg-accent-hover hover:text-white font-semibold text-sm transition-colors shrink-0 shadow-md">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                <span>Hubungi Kami</span>
            </a>
        </div>
    </section>
</x-layouts.public>
