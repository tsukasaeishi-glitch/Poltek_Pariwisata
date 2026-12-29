<x-layouts.public :title="$page?->title ?? $fallbackTitle">
    <section class="bg-primary text-on-primary py-12 lg:py-16 border-b border-accent/40">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-on-primary/75 mb-3">
                <a href="{{ route('home') }}" class="hover:text-accent-container">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('profil.index') }}" class="hover:text-accent-container">Profil</a>
                <span aria-hidden="true">/</span>
                <span class="text-accent-container font-semibold">{{ $page?->title ?? $fallbackTitle }}</span>
            </nav>
            <h1 class="font-serif font-bold text-3xl sm:text-[40px] sm:leading-[48px]">{{ $page?->title ?? $fallbackTitle }}</h1>
            @if ($page?->subtitle)
                <p class="mt-2 text-sm sm:text-base text-accent-container">{{ $page->subtitle }}</p>
            @endif
        </div>
    </section>

    <section class="py-12 lg:py-16">
        <div class="max-w-4xl mx-auto px-4 lg:px-6">
            @if ($page)
                <article class="bg-surface border border-outline rounded-2xl p-6 sm:p-10 shadow-[0_10px_30px_rgba(15,61,62,0.06)]">
                    @if ($page->image_url)
                        <div class="mb-8 rounded-2xl overflow-hidden border border-outline bg-primary-container max-h-[380px]">
                            <img src="{{ $page->image_url }}" alt="{{ $page->title }}" class="w-full h-full object-cover">
                        </div>
                    @endif
                    <div class="text-base text-on-surface leading-[1.8] whitespace-pre-line">{{ $page->content }}</div>
                </article>
            @else
                <x-empty-state :title="$fallbackTitle" message="Halaman profil ini belum memiliki isi yang dipublikasikan." :resetUrl="route('profil.index')" resetLabel="Kembali ke Profil" />
            @endif
        </div>
    </section>
</x-layouts.public>
