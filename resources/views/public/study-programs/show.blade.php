<x-layouts.public :title="$program->name" :metaDescription="$program->summary">
    <section class="bg-primary text-on-primary py-12 lg:py-16 border-b border-accent/40">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-on-primary/75 mb-3">
                <a href="{{ route('home') }}" class="hover:text-accent-container">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('program-studi.index') }}" class="hover:text-accent-container">Program Studi</a>
                <span aria-hidden="true">/</span>
                <span class="text-accent-container font-semibold">{{ $program->name }}</span>
            </nav>
            <div class="flex items-center gap-2 mb-3">
                <span class="px-3 py-1 rounded-full bg-accent text-on-accent text-xs font-semibold">{{ $program->degree_level }}</span>
                <span class="px-3 py-1 rounded-full bg-white/15 text-white text-xs font-semibold">Akreditasi {{ $program->accreditation }}</span>
            </div>
            <h1 class="font-serif font-bold text-3xl sm:text-[40px] sm:leading-[48px]">{{ $program->name }}</h1>
            @if ($program->summary)
                <p class="mt-3 text-sm sm:text-base text-on-primary/85 max-w-2xl">{{ $program->summary }}</p>
            @endif
        </div>
    </section>

    <section class="py-12 lg:py-16">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-8 bg-surface border border-outline rounded-2xl p-6 sm:p-8 shadow-[0_10px_30px_rgba(15,61,62,0.06)]">
                @if ($program->image_url)
                    <div class="mb-6 rounded-2xl overflow-hidden border border-outline aspect-[16/9]">
                        <img src="{{ $program->image_url }}" alt="{{ $program->name }}" class="w-full h-full object-cover">
                    </div>
                @endif
                <h2 class="font-serif font-semibold text-2xl text-on-surface mb-4">Profil & Fokus Pembelajaran</h2>
                <div class="text-base text-on-surface-variant leading-relaxed whitespace-pre-line">{{ $program->description }}</div>
            </div>

            <aside class="lg:col-span-4 bg-surface border border-outline rounded-2xl p-6 shadow-[0_10px_30px_rgba(15,61,62,0.06)]">
                <h2 class="font-serif font-semibold text-xl text-on-surface mb-4">Prospek Karier Lulusan</h2>
                @if (! empty($program->career_prospects))
                    <ul class="space-y-2.5">
                        @foreach ($program->career_prospects as $career)
                            <li class="flex items-center gap-2.5 text-sm text-on-surface">
                                <span class="w-5 h-5 rounded-full bg-primary-container text-primary flex items-center justify-center text-xs font-bold">✓</span>
                                <span>{{ $career }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-on-surface-variant">Profesional industri pariwisata dan hospitality nasional maupun internasional.</p>
                @endif
                <div class="mt-6 pt-5 border-t border-outline">
                    <a href="{{ route('paket-wisata.index') }}" class="w-full min-h-[44px] px-4 rounded-xl bg-primary text-on-primary text-sm font-semibold flex items-center justify-center">
                        Jelajahi Paket Wisata Edukasi
                    </a>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.public>
