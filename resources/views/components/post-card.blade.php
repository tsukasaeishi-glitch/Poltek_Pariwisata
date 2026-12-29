@props(['post'])

<article class="group bg-surface border border-outline rounded-2xl overflow-hidden shadow-[0_10px_30px_rgba(15,61,62,0.08)] flex flex-col h-full hover:border-primary/50 transition-colors">
    <div class="aspect-[16/10] bg-primary-container overflow-hidden relative">
        @if ($post->thumbnail_url)
            <img
                src="{{ $post->thumbnail_url }}"
                alt="{{ $post->title }}"
                loading="lazy"
                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
            >
        @else
            <div class="w-full h-full bg-gradient-to-br from-primary to-primary-hover flex items-center justify-center p-6 text-center">
                <span class="font-serif text-accent-container text-base font-semibold line-clamp-2">{{ $post->title }}</span>
            </div>
        @endif

        <div class="absolute top-3 left-3 flex flex-wrap items-center gap-1.5">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $post->type === 'announcement' ? 'bg-accent-container text-on-accent-container' : 'bg-primary-container text-on-primary-container' }}">
                {{ $post->type_label }}
            </span>
            @if ($post->category)
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-surface/95 text-on-surface text-xs font-medium">
                    {{ $post->category }}
                </span>
            @endif
        </div>
    </div>

    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-4">
        <div>
            <p class="text-xs text-on-surface-variant mb-2">{{ $post->formatted_date }}</p>
            <h3 class="font-semibold text-lg leading-snug text-on-surface line-clamp-2">
                <a href="{{ route('berita.show', $post->slug) }}" class="hover:text-primary transition-colors">
                    {{ $post->title }}
                </a>
            </h3>
            @if ($post->excerpt)
                <p class="mt-2.5 text-sm text-on-surface-variant line-clamp-3 leading-relaxed">
                    {{ $post->excerpt }}
                </p>
            @endif
        </div>

        <div>
            <a href="{{ route('berita.show', $post->slug) }}" class="inline-flex items-center gap-1.5 min-h-[44px] text-sm font-semibold text-primary hover:text-primary-hover">
                <span>Baca selengkapnya</span>
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
    </div>
</article>
