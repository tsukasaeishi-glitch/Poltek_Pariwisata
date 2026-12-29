@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'actionUrl' => null,
    'actionLabel' => null,
])

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
    <div class="max-w-2xl">
        @if ($eyebrow)
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-accent-hover mb-2">{{ $eyebrow }}</p>
        @endif
        <h2 class="font-serif font-semibold text-2xl sm:text-[32px] sm:leading-[40px] text-on-surface">{{ $title }}</h2>
        @if ($subtitle)
            <p class="mt-2 text-sm sm:text-base text-on-surface-variant leading-relaxed">{{ $subtitle }}</p>
        @endif
    </div>

    @if ($actionUrl && $actionLabel)
        <a href="{{ $actionUrl }}" class="inline-flex items-center gap-1.5 min-h-[44px] text-sm font-semibold text-primary hover:text-primary-hover shrink-0">
            <span>{{ $actionLabel }}</span>
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
        </a>
    @endif
</div>
