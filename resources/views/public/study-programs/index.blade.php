<x-layouts.public title="Program Studi">
    <section class="bg-primary text-on-primary py-12 lg:py-16 border-b border-accent/40">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-on-primary/75 mb-3">
                <a href="{{ route('home') }}" class="hover:text-accent-container">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-accent-container font-semibold">Program Studi</span>
            </nav>
            <h1 class="font-serif font-bold text-3xl sm:text-[40px] sm:leading-[48px]">Program Studi Vokasi</h1>
            <p class="mt-2.5 text-sm sm:text-base text-on-primary/85 max-w-2xl">
                Pilihan jenjang Diploma Tiga (D3) dan Sarjana Terapan (D4) kepariwisataan, perhotelan, dan seni kuliner.
            </p>
        </div>
    </section>

    <section class="py-10 lg:py-14">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            <form method="GET" action="{{ route('program-studi.index') }}" class="mb-8 flex flex-col sm:flex-row gap-3 max-w-xl">
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama program studi atau jenjang..." aria-label="Cari program studi" class="flex-1 min-h-[44px] px-4 rounded-xl bg-surface border border-outline-strong text-sm focus:border-primary focus:ring-2 focus:ring-accent focus:outline-none">
                <button type="submit" class="min-h-[44px] px-6 rounded-xl bg-primary text-on-primary text-sm font-semibold">Cari</button>
            </form>

            @if ($programs->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($programs as $prodi)
                        <article class="bg-surface border border-outline rounded-2xl overflow-hidden shadow-[0_10px_30px_rgba(15,61,62,0.08)] flex flex-col">
                            @if ($prodi->image_url)
                                <div class="aspect-[16/10] bg-primary-container overflow-hidden">
                                    <img src="{{ $prodi->image_url }}" alt="{{ $prodi->name }}" loading="lazy" class="w-full h-full object-cover">
                                </div>
                            @endif
                            <div class="p-6 flex-1 flex flex-col justify-between gap-4">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2 mb-3">
                                        <span class="px-3 py-1 rounded-full bg-primary-container text-primary text-xs font-semibold">{{ $prodi->degree_level }}</span>
                                        <span class="px-3 py-1 rounded-full bg-accent-container text-on-accent-container text-xs font-semibold">Akreditasi {{ $prodi->accreditation }}</span>
                                    </div>
                                    <h2 class="font-serif font-semibold text-xl text-on-surface">
                                        <a href="{{ route('program-studi.show', $prodi->slug) }}" class="hover:text-primary">{{ $prodi->name }}</a>
                                    </h2>
                                    <p class="mt-2 text-sm text-on-surface-variant leading-relaxed">{{ $prodi->summary }}</p>
                                </div>
                                <a href="{{ route('program-studi.show', $prodi->slug) }}" class="inline-flex items-center gap-1.5 min-h-[44px] text-sm font-semibold text-primary hover:underline">
                                    Lihat Detail Program Studi →
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="mt-8">{{ $programs->links() }}</div>
            @else
                <x-empty-state title="Program studi tidak ditemukan" :resetUrl="route('program-studi.index')" />
            @endif
        </div>
    </section>
</x-layouts.public>
