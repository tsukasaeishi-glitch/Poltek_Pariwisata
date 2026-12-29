@props([
    'title' => 'Data belum tersedia',
    'message' => 'Belum ada konten terpublikasi untuk ditampilkan pada bagian ini.',
    'resetUrl' => null,
    'resetLabel' => 'Reset Filter',
])

<div class="bg-surface border border-outline rounded-2xl p-8 sm:p-12 text-center shadow-[0_10px_30px_rgba(15,61,62,0.06)] max-w-xl mx-auto">
    <div class="w-14 h-14 rounded-full bg-primary-container text-primary flex items-center justify-center mx-auto mb-4">
        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
        </svg>
    </div>
    <h3 class="font-serif font-semibold text-xl text-on-surface">{{ $title }}</h3>
    <p class="mt-2 text-sm text-on-surface-variant leading-relaxed">{{ $message }}</p>
    @if ($resetUrl)
        <div class="mt-6">
            <a href="{{ $resetUrl }}" class="inline-flex items-center justify-center min-h-[44px] px-6 rounded-xl bg-primary text-on-primary hover:bg-primary-hover text-sm font-semibold transition-colors">
                {{ $resetLabel }}
            </a>
        </div>
    @endif
</div>
