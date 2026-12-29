@props(['package'])

<article class="group bg-surface border border-outline rounded-2xl overflow-hidden shadow-[0_10px_30px_rgba(15,61,62,0.08)] flex flex-col h-full transition-colors duration-150 hover:border-primary/50">
    <div class="relative aspect-[16/10] bg-primary-container overflow-hidden">
        @if ($package->cover_url)
            <img
                src="{{ $package->cover_url }}"
                alt="{{ $package->title }}"
                loading="lazy"
                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
            >
        @else
            <div class="w-full h-full flex items-center justify-center text-primary font-serif font-semibold text-lg px-4 text-center">
                {{ $package->title }}
            </div>
        @endif

        <div class="absolute top-3 left-3 right-3 flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-surface/95 text-primary text-xs font-semibold shadow-sm">
                {{ $package->category_label }}
            </span>
            @if ($package->is_featured)
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-accent-container text-on-accent-container text-xs font-semibold shadow-sm">
                    <svg class="w-3.5 h-3.5 text-accent-hover" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <span>Unggulan</span>
                </span>
            @endif
        </div>
    </div>

    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-4">
        <div>
            <h3 class="font-semibold text-lg leading-snug text-on-surface line-clamp-2">
                <a href="{{ route('paket-wisata.show', $package->slug) }}" class="hover:text-primary transition-colors">
                    {{ $package->title }}
                </a>
            </h3>

            <div class="mt-2.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-on-surface-variant">
                <span class="inline-flex items-center gap-1">
                    <svg class="w-4 h-4 text-primary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                    <span class="truncate max-w-[190px]">{{ $package->destination }}</span>
                </span>
                <span aria-hidden="true">•</span>
                <span>{{ $package->duration }}</span>
            </div>

            <p class="mt-3 text-sm text-on-surface-variant line-clamp-2 leading-relaxed">
                {{ $package->summary }}
            </p>
        </div>

        <div class="pt-4 border-t border-outline flex items-center justify-between gap-3">
            <div>
                <p class="font-serif font-semibold text-xl text-primary tabular-nums">{{ $package->formatted_price }}</p>
                <p class="text-xs text-on-surface-variant tabular-nums">Kuota: {{ $package->quota }} peserta</p>
            </div>
            <a
                href="{{ route('paket-wisata.show', $package->slug) }}"
                class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl bg-primary text-on-primary hover:bg-primary-hover text-sm font-semibold transition-colors shrink-0"
            >
                Lihat Detail
            </a>
        </div>
    </div>
</article>
