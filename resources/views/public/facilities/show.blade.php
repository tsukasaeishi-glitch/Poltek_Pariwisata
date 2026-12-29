<x-layouts.public :title="$facility->name" :metaDescription="\Illuminate\Support\Str::limit($facility->description, 150)">
    <section class="bg-primary text-on-primary py-12 lg:py-16 border-b border-accent/40">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-on-primary/75 mb-3">
                <a href="{{ route('home') }}" class="hover:text-accent-container">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('fasilitas.index') }}" class="hover:text-accent-container">Fasilitas</a>
                <span aria-hidden="true">/</span>
                <span class="text-accent-container font-semibold">{{ $facility->name }}</span>
            </nav>
            <h1 class="font-serif font-bold text-3xl sm:text-[40px] sm:leading-[48px]">{{ $facility->name }}</h1>
            <p class="mt-2 text-sm text-accent-container">
                Lokasi: {{ $facility->location }}
                @if ($facility->capacity)
                    • Kapasitas {{ $facility->capacity }} peserta/unit
                @endif
            </p>
        </div>
    </section>

    <section class="py-12 lg:py-16">
        <div class="max-w-4xl mx-auto px-4 lg:px-6 bg-surface border border-outline rounded-2xl p-6 sm:p-10 shadow-[0_10px_30px_rgba(15,61,62,0.06)]">
            @if ($facility->image_url)
                <div class="mb-6 rounded-2xl overflow-hidden border border-outline aspect-[16/9]">
                    <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="w-full h-full object-cover">
                </div>
            @endif
            <div class="text-base text-on-surface leading-relaxed whitespace-pre-line">{{ $facility->description }}</div>
            <div class="mt-8 pt-6 border-t border-outline">
                <a href="{{ route('fasilitas.index') }}" class="inline-flex items-center min-h-[44px] text-sm font-semibold text-primary hover:underline">
                    ← Kembali ke Daftar Fasilitas
                </a>
            </div>
        </div>
    </section>
</x-layouts.public>
