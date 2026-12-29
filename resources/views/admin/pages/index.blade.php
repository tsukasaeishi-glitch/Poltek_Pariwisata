<x-layouts.admin title="Halaman Profil">
    <div class="mb-6">
        <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface">Halaman Profil Institusi</h1>
        <p class="text-sm text-on-surface-variant">Kelola konten halaman baku Sambutan Direktur (`sambutan`) serta Sejarah, Visi & Misi (`visi-misi`).</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach ($pages as $page)
            <div class="bg-surface border border-outline rounded-2xl p-6 shadow-[0_10px_30px_rgba(15,61,62,0.06)] flex flex-col justify-between gap-4">
                <div>
                    <span class="px-3 py-1 rounded-full bg-primary-container text-primary text-xs font-semibold">/profil/{{ $page->slug }}</span>
                    <h2 class="font-serif font-semibold text-xl text-on-surface mt-3">{{ $page->title }}</h2>
                    @if ($page->subtitle)
                        <p class="text-xs font-medium text-primary mt-1">{{ $page->subtitle }}</p>
                    @endif
                    <p class="mt-3 text-sm text-on-surface-variant line-clamp-3">{{ $page->content }}</p>
                </div>
                <div class="pt-4 border-t border-outline flex items-center justify-between">
                    <a href="{{ route('profil.show', $page->slug) }}" target="_blank" class="text-xs font-semibold text-primary hover:underline">Lihat di Publik ↗</a>
                    <a href="{{ route('admin.pages.edit', $page) }}" class="min-h-[40px] px-4 rounded-xl bg-primary text-on-primary text-xs font-semibold inline-flex items-center">Edit Halaman</a>
                </div>
            </div>
        @endforeach
    </div>
</x-layouts.admin>
