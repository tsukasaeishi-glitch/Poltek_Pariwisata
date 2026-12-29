<x-layouts.public title="Fasilitas Praktik">
    <section class="bg-primary text-on-primary py-12 lg:py-16 border-b border-accent/40">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-on-primary/75 mb-3">
                <a href="{{ route('home') }}" class="hover:text-accent-container">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-accent-container font-semibold">Fasilitas Praktik</span>
            </nav>
            <h1 class="font-serif font-bold text-3xl sm:text-[40px] sm:leading-[48px]">Fasilitas Praktik, Edotel, & Lab Kuliner</h1>
            <p class="mt-2.5 text-sm sm:text-base text-on-primary/85 max-w-2xl">
                Sarana laboratorium pembelajaran nyata berstandar industri perhotelan dan pariwisata modern.
            </p>
        </div>
    </section>

    <section class="py-10 lg:py-14">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            @if ($facilities->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($facilities as $facility)
                        <article class="bg-surface border border-outline rounded-2xl overflow-hidden shadow-[0_10px_30px_rgba(15,61,62,0.08)] flex flex-col">
                            <div class="aspect-[16/10] bg-primary-container overflow-hidden">
                                @if ($facility->image_url)
                                    <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" loading="lazy" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="p-6 flex-1 flex flex-col justify-between gap-4">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2 mb-2">
                                        <span class="text-xs font-medium text-on-surface-variant">{{ $facility->location }}</span>
                                        @if ($facility->capacity)
                                            <span class="px-2.5 py-0.5 rounded-full bg-primary-container text-primary text-xs font-semibold tabular-nums">{{ $facility->capacity }} kursi/kamar</span>
                                        @endif
                                    </div>
                                    <h2 class="font-serif font-semibold text-xl text-on-surface">
                                        <a href="{{ route('fasilitas.show', $facility->slug) }}" class="hover:text-primary">{{ $facility->name }}</a>
                                    </h2>
                                    <p class="mt-2 text-sm text-on-surface-variant line-clamp-3 leading-relaxed">{{ $facility->description }}</p>
                                </div>
                                <a href="{{ route('fasilitas.show', $facility->slug) }}" class="inline-flex items-center gap-1.5 min-h-[44px] text-sm font-semibold text-primary hover:underline">
                                    Lihat Detail Fasilitas →
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="mt-8">{{ $facilities->links() }}</div>
            @else
                <x-empty-state title="Fasilitas belum tersedia" />
            @endif
        </div>
    </section>
</x-layouts.public>
