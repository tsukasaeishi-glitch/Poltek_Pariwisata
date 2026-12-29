<x-layouts.public :title="$post->title" :metaDescription="$post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 150)">
    <section class="py-10 lg:py-14">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <article class="lg:col-span-8 bg-surface border border-outline rounded-2xl p-6 sm:p-10 shadow-[0_10px_30px_rgba(15,61,62,0.06)]">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-on-surface-variant mb-4">
                    <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('berita.index') }}" class="hover:text-primary">Berita & Pengumuman</a>
                    <span aria-hidden="true">/</span>
                    <span class="text-on-surface font-medium line-clamp-1">{{ $post->title }}</span>
                </nav>

                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $post->type === 'announcement' ? 'bg-accent-container text-on-accent-container' : 'bg-primary-container text-primary' }}">
                        {{ $post->type_label }}
                    </span>
                    @if ($post->category)
                        <span class="px-3 py-1 rounded-full bg-surface-subtle border border-outline text-xs font-medium text-on-surface">
                            {{ $post->category }}
                        </span>
                    @endif
                </div>

                <h1 class="font-serif font-bold text-2xl sm:text-4xl text-on-surface leading-tight">
                    {{ $post->title }}
                </h1>

                <div class="mt-4 pb-6 border-b border-outline flex flex-wrap items-center gap-3 text-xs sm:text-sm text-on-surface-variant">
                    <span>Oleh <strong class="text-on-surface">{{ $post->author?->name ?? 'Humas Poltekpar' }}</strong></span>
                    <span aria-hidden="true">•</span>
                    <span>{{ $post->formatted_date }}</span>
                </div>

                @if ($post->thumbnail_url)
                    <div class="my-6 rounded-2xl overflow-hidden border border-outline bg-primary-container aspect-[16/9]">
                        <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                    </div>
                @endif

                <div class="mt-6 space-y-4 text-base text-on-surface leading-[1.75] max-w-[720px]">
                    @foreach (preg_split('/\R{2,}/', trim((string) $post->content)) as $paragraph)
                        @if (trim($paragraph) !== '')
                            <p>{{ trim($paragraph) }}</p>
                        @endif
                    @endforeach
                </div>

                <div class="mt-10 pt-6 border-t border-outline">
                    <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-2 min-h-[44px] text-sm font-semibold text-primary hover:text-primary-hover">
                        <span>← Kembali ke Daftar Berita & Pengumuman</span>
                    </a>
                </div>
            </article>

            {{-- Sidebar --}}
            <aside class="lg:col-span-4 flex flex-col gap-6">
                <div class="bg-surface border border-outline rounded-2xl p-6 shadow-[0_10px_30px_rgba(15,61,62,0.06)]">
                    <h2 class="font-serif font-semibold text-xl text-on-surface mb-4">Pengumuman Terbaru</h2>
                    <div class="divide-y divide-outline">
                        @forelse ($latestAnnouncements as $ann)
                            <div class="py-3 first:pt-0 last:pb-0">
                                <p class="text-xs text-on-surface-variant">{{ $ann->formatted_date }}</p>
                                <a href="{{ route('berita.show', $ann->slug) }}" class="mt-0.5 block text-sm font-semibold text-on-surface hover:text-primary">
                                    {{ $ann->title }}
                                </a>
                            </div>
                        @empty
                            <p class="text-sm text-on-surface-variant">Belum ada pengumuman lainnya.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-primary text-on-primary rounded-2xl p-6 border border-accent/40">
                    <p class="text-xs font-semibold uppercase tracking-wider text-accent-container">Wisata Edukasi</p>
                    <h3 class="font-serif font-semibold text-xl mt-1">Kunjungi Kampus & Edotel Kami</h3>
                    <p class="mt-2 text-sm text-on-primary/80 leading-relaxed">
                        Jelajahi paket kunjungan edukatif bagi sekolah, perguruan tinggi, dan mitra komunitas.
                    </p>
                    <a href="{{ route('paket-wisata.index') }}" class="mt-4 inline-flex items-center justify-center w-full min-h-[44px] px-4 rounded-xl bg-accent text-on-accent font-semibold text-sm">
                        Lihat Paket Wisata
                    </a>
                </div>
            </aside>
        </div>

        @if ($relatedPosts->isNotEmpty())
            <div class="max-w-[1240px] mx-auto px-4 lg:px-6 mt-12 pt-10 border-t border-outline">
                <x-section-header eyebrow="Baca Juga" title="Publikasi Terkait" />
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($relatedPosts as $rel)
                        <x-post-card :post="$rel" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>
</x-layouts.public>
