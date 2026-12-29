<x-layouts.public title="Beranda">
    {{-- 1. Hero Slider --}}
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
            <div class="relative min-h-[520px] lg:min-h-[600px] flex items-center">
                @foreach ($slidesData as $idx => $slide)
                    <div
                        x-cloak
                        x-show="active === {{ $idx }}"
                        x-transition.opacity.duration.300ms
                        class="absolute inset-0"
                    >
                        @if ($slide['image'])
                            <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] }}" class="w-full h-full object-cover opacity-35">
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-r from-primary-dark/95 via-primary-dark/80 to-primary/65"></div>
                    </div>
                @endforeach

                <div class="relative z-10 max-w-[1240px] mx-auto px-4 lg:px-6 py-16 lg:py-24 w-full">
                    <div class="max-w-3xl">
                        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-accent/20 border border-accent/50 text-accent-container text-xs font-semibold uppercase tracking-[0.14em] mb-5">
                            <span class="w-2 h-2 rounded-full bg-accent"></span>
                            <span>{{ config('portal.institution_name') }}</span>
                        </span>

                        @foreach ($slidesData as $idx => $slide)
                            <div x-show="active === {{ $idx }}">
                                <h1 class="font-serif font-bold text-[32px] leading-[40px] sm:text-5xl lg:text-[54px] lg:leading-[64px] text-white tracking-tight">
                                    {{ $slide['title'] }}
                                </h1>
                                @if ($slide['subtitle'])
                                    <p class="mt-5 text-base sm:text-lg text-white/85 leading-relaxed max-w-2xl">
                                        {{ $slide['subtitle'] }}
                                    </p>
                                @endif
                                <div class="mt-8 flex flex-wrap items-center gap-3.5">
                                    <a href="{{ $slide['cta_url'] }}" class="inline-flex items-center justify-center gap-2 min-h-[48px] px-6 rounded-xl bg-accent text-on-accent hover:bg-accent-hover hover:text-white font-semibold text-sm transition-colors">
                                        <span>{{ $slide['cta_text'] }}</span>
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                                    </a>
                                    <a href="{{ route('profil.index') }}" class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-xl border border-white/40 text-white hover:bg-white/10 font-semibold text-sm transition-colors">
                                        Profil Kampus
                                    </a>
                                </div>
                            </div>
                        @endforeach

                        @if ($slidesData->count() > 1)
                            <div class="mt-10 flex items-center gap-4">
                                <div class="flex items-center gap-2" role="tablist" aria-label="Pilih slide hero">
                                    @foreach ($slidesData as $idx => $slide)
                                        <button
                                            type="button"
                                            @click="active = {{ $idx }}"
                                            aria-label="Slide {{ $idx + 1 }}"
                                            :class="active === {{ $idx }} ? 'w-8 bg-accent' : 'w-2.5 bg-white/40 hover:bg-white/70'"
                                            class="h-2.5 rounded-full transition-all duration-200"
                                        ></button>
                                    @endforeach
                                </div>
                                <div class="flex items-center gap-2 ml-2">
                                    <button type="button" @click="prev()" aria-label="Slide sebelumnya" class="w-11 h-11 rounded-full border border-white/25 text-white hover:bg-white/10 inline-flex items-center justify-center">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                                    </button>
                                    <button type="button" @click="next()" aria-label="Slide berikutnya" class="w-11 h-11 rounded-full border border-white/25 text-white hover:bg-white/10 inline-flex items-center justify-center">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <div class="max-w-[1240px] mx-auto px-4 lg:px-6 py-20">
                <h1 class="font-serif font-bold text-3xl sm:text-5xl text-white">{{ config('portal.institution_name') }}</h1>
                <p class="mt-4 text-white/80 max-w-2xl">{{ config('portal.tagline') }}</p>
            </div>
        @endif
    </section>

    {{-- 2. Sambutan Direktur --}}
    @if ($sambutan)
        <section class="py-14 lg:py-[88px] bg-surface border-b border-outline">
            <div class="max-w-[1240px] mx-auto px-4 lg:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-5">
                    <div class="relative rounded-2xl overflow-hidden border-2 border-accent/40 shadow-[0_10px_30px_rgba(15,61,62,0.10)] bg-primary-container aspect-[4/4]">
                        @if ($sambutan->image_url)
                            <img src="{{ $sambutan->image_url }}" alt="{{ $sambutan->subtitle ?? $sambutan->title }}" loading="lazy" class="w-full h-full object-cover">
                        @endif
                    </div>
                </div>
                <div class="lg:col-span-7">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-accent-hover mb-2">Sambutan Direktur</p>
                    <h2 class="font-serif font-semibold text-2xl sm:text-4xl text-on-surface leading-tight">
                        {{ $sambutan->title }}
                    </h2>
                    <p class="mt-5 text-base text-on-surface-variant leading-relaxed">
                        {{ \Illuminate\Support\Str::limit(strip_tags($sambutan->content), 360) }}
                    </p>
                    @if ($sambutan->subtitle)
                        <div class="mt-6 pt-5 border-t border-outline">
                            <p class="font-semibold text-on-surface">{{ $sambutan->subtitle }}</p>
                        </div>
                    @endif
                    <div class="mt-6">
                        <a href="{{ route('profil.show', 'sambutan') }}" class="inline-flex items-center gap-2 min-h-[44px] text-sm font-semibold text-primary hover:text-primary-hover">
                            <span>Baca sambutan selengkapnya</span>
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 3. Highlight Paket Wisata Edukasi (MODUL KHUSUS) --}}
    <section class="py-14 lg:py-[88px]">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            <x-section-header
                eyebrow="Wisata Edukasi Unggulan"
                title="Paket Wisata Edukasi Terkurasi"
                subtitle="Program kunjungan belajar kuliner, warisan budaya, ekowisata pesisir, dan imersi perhotelan yang dipandu langsung oleh sivitas akademika Poltekpar Nusantara."
                :actionUrl="route('paket-wisata.index')"
                actionLabel="Lihat Semua Paket"
            />

            @if ($featuredPackages->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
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
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-8">
                <x-section-header
                    eyebrow="Kabar Kampus"
                    title="Berita Terbaru"
                    :actionUrl="route('berita.index')"
                    actionLabel="Semua Berita"
                />
                @if ($latestNews->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @foreach ($latestNews as $news)
                            <x-post-card :post="$news" />
                        @endforeach
                    </div>
                @else
                    <x-empty-state title="Belum ada berita" message="Berita terbaru kampus akan segera ditampilkan di sini." />
                @endif
            </div>

            <div class="lg:col-span-4">
                <x-section-header
                    eyebrow="Informasi Resmi"
                    title="Pengumuman"
                    :actionUrl="route('pengumuman.index')"
                    actionLabel="Semua"
                />
                <div class="bg-background border border-outline rounded-2xl p-5 flex flex-col divide-y divide-outline">
                    @forelse ($announcements as $ann)
                        <article class="py-3.5 first:pt-0 last:pb-0">
                            <div class="flex items-center justify-between gap-2 mb-1">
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
            </div>
        </div>
    </section>

    {{-- 6. Program Studi --}}
    <section class="py-14 lg:py-[88px]">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            <x-section-header
                eyebrow="Pendidikan Vokasi"
                title="Program Studi Unggulan"
                subtitle="Kurikulum terapan berbasis 70% praktik laboratorium industri perhotelan, seni kuliner, dan pengelolaan destinasi."
                :actionUrl="route('program-studi.index')"
                actionLabel="Semua Program Studi"
            />
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($studyPrograms as $prodi)
                    <a href="{{ route('program-studi.show', $prodi->slug) }}" class="group bg-surface border border-outline rounded-2xl p-6 shadow-[0_10px_30px_rgba(15,61,62,0.06)] hover:border-primary transition-colors flex flex-col justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2 mb-3">
                                <span class="px-3 py-1 rounded-full bg-primary-container text-primary text-xs font-semibold">{{ $prodi->degree_level }}</span>
                                <span class="px-3 py-1 rounded-full bg-accent-container text-on-accent-container text-xs font-semibold">Akreditasi {{ $prodi->accreditation }}</span>
                            </div>
                            <h3 class="font-serif font-semibold text-xl text-on-surface group-hover:text-primary transition-colors">{{ $prodi->name }}</h3>
                            <p class="mt-2 text-sm text-on-surface-variant leading-relaxed line-clamp-3">{{ $prodi->summary }}</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary">
                            <span>Pelajari Kurikulum</span>
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. Fasilitas Praktik Unggulan --}}
    <section class="py-14 lg:py-[88px] bg-surface border-y border-outline">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            <x-section-header
                eyebrow="Sarana Praktik"
                title="Fasilitas Praktik & Laboratorium Hidup"
                subtitle="Didukung Edotel Nusantara dan Dapur Gastronomi berstandar hotel internasional di lingkungan kampus."
                :actionUrl="route('fasilitas.index')"
                actionLabel="Semua Fasilitas"
            />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($facilities->take(2) as $facility)
                    <a href="{{ route('fasilitas.show', $facility->slug) }}" class="group bg-background border border-outline rounded-2xl overflow-hidden shadow-[0_10px_30px_rgba(15,61,62,0.08)] flex flex-col">
                        <div class="aspect-[16/9] bg-primary-container overflow-hidden">
                            @if ($facility->image_url)
                                <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                            @endif
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between gap-3">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                                    <h3 class="font-serif font-semibold text-xl text-on-surface group-hover:text-primary">{{ $facility->name }}</h3>
                                    @if ($facility->capacity)
                                        <span class="px-3 py-1 rounded-full bg-primary-container text-primary text-xs font-semibold tabular-nums">Kapasitas {{ $facility->capacity }} orang</span>
                                    @endif
                                </div>
                                <p class="text-xs text-on-surface-variant mb-2">{{ $facility->location }}</p>
                                <p class="text-sm text-on-surface-variant line-clamp-2 leading-relaxed">{{ $facility->description }}</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. Galeri Wisata Edukasi --}}
    <section class="py-14 lg:py-[88px]">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            <x-section-header
                eyebrow="Dokumentasi"
                title="Galeri Wisata Edukasi"
                subtitle="Momen kegiatan belajar lapangan, lokakarya kuliner, dan simulasi perhotelan peserta wisata edukasi."
                :actionUrl="route('galeri-wisata.index')"
                actionLabel="Buka Galeri Lengkap"
            />
            @if ($galleries->isNotEmpty())
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
                    @foreach ($galleries as $photo)
                        <a href="{{ route('galeri-wisata.index') }}" class="group relative aspect-[16/10] rounded-2xl overflow-hidden bg-primary-container border border-outline">
                            @if ($photo->image_url)
                                <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-primary-dark/90 via-primary-dark/20 to-transparent opacity-90 flex flex-col justify-end p-4">
                                <p class="text-xs text-accent-container font-semibold">{{ $photo->tourPackage?->title ?? 'Galeri Umum' }}</p>
                                <p class="text-sm font-semibold text-white line-clamp-1">{{ $photo->title }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- 9. Testimoni --}}
    @if ($testimonials->isNotEmpty())
        <section class="py-14 lg:py-[88px] bg-surface border-t border-outline">
            <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
                <x-section-header
                    eyebrow="Suara Alumni & Mitra"
                    title="Testimoni Sivitas & Peserta Edukasi"
                />
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($testimonials as $testi)
                        <blockquote class="bg-background border border-outline rounded-2xl p-6 flex flex-col justify-between gap-5 shadow-[0_10px_30px_rgba(15,61,62,0.05)]">
                            <div>
                                <span class="font-serif text-4xl text-accent leading-none" aria-hidden="true">&ldquo;</span>
                                <p class="mt-2 text-sm text-on-surface leading-relaxed italic">{{ $testi->quote }}</p>
                            </div>
                            <footer class="flex items-center gap-3 pt-4 border-t border-outline">
                                <div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-semibold text-xs shrink-0">
                                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($testi->name, 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-semibold text-sm text-on-surface truncate">{{ $testi->name }}</p>
                                    @if ($testi->role_title)
                                        <p class="text-xs text-on-surface-variant line-clamp-1">{{ $testi->role_title }}</p>
                                    @endif
                                </div>
                            </footer>
                        </blockquote>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- CTA Band --}}
    <section class="bg-primary-dark text-white border-t border-accent/40">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6 py-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-accent-container mb-1">Layanan Kunjungan Kampus</p>
                <h2 class="font-serif font-semibold text-2xl sm:text-3xl">Rencanakan Kunjungan Wisata Edukasi Anda</h2>
                <p class="mt-1.5 text-sm text-white/80">Konsultasikan jadwal kunjungan sekolah, instansi, atau komunitas bersama tim edukasi Poltekpar Nusantara.</p>
            </div>
            <a href="{{ route('paket-wisata.index') }}" class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-xl bg-accent text-on-accent hover:bg-accent-hover hover:text-white font-semibold text-sm transition-colors shrink-0">
                Pilih Paket Wisata
            </a>
        </div>
    </section>
</x-layouts.public>
