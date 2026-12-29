<x-layouts.public title="Profil Institusi">
    <section class="bg-primary text-on-primary py-12 lg:py-16 border-b border-accent/40">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-on-primary/75 mb-3">
                <a href="{{ route('home') }}" class="hover:text-accent-container">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-accent-container font-semibold">Profil Institusi</span>
            </nav>
            <h1 class="font-serif font-bold text-3xl sm:text-[40px] sm:leading-[48px]">Profil {{ config('portal.institution_name') }}</h1>
            <p class="mt-2.5 text-sm sm:text-base text-on-primary/85 max-w-2xl">
                Sejarah perjalanan, sambutan pimpinan, serta visi dan misi pendidikan tinggi vokasi kepariwisataan Nusantara.
            </p>
        </div>
    </section>

    <section class="py-12 lg:py-16">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6 flex flex-col gap-10">
            {{-- Sambutan Direktur --}}
            <div class="bg-surface border border-outline rounded-2xl p-6 sm:p-10 shadow-[0_10px_30px_rgba(15,61,62,0.06)] grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                @if ($sambutan?->image_url)
                    <div class="lg:col-span-4 p-3 bg-background rounded-2xl border border-outline shadow-sm">
                        <div class="rounded-xl overflow-hidden aspect-[3/4] bg-primary-container">
                            <img src="{{ $sambutan->image_url }}" alt="{{ $sambutan->title }}" class="w-full h-full object-cover object-top">
                        </div>
                    </div>
                @endif
                <div class="{{ $sambutan?->image_url ? 'lg:col-span-8' : 'lg:col-span-12' }}">
                    <p class="text-xs font-semibold uppercase tracking-wider text-accent-hover mb-2">Pimpinan Institusi</p>
                    <h2 class="font-serif font-semibold text-2xl sm:text-3xl text-on-surface">{{ $sambutan?->title ?? 'Sambutan Direktur' }}</h2>
                    @if ($sambutan?->subtitle)
                        <p class="mt-1 text-sm font-semibold text-primary">{{ $sambutan->subtitle }}</p>
                    @endif
                    <div class="mt-4 space-y-3 text-sm sm:text-base text-on-surface-variant leading-relaxed">
                        @if ($sambutan)
                            @foreach (preg_split('/\R{2,}/', trim((string) $sambutan->content)) as $p)
                                <p>{{ trim($p) }}</p>
                            @endforeach
                        @else
                            <p>Konten sambutan direktur sedang diperbarui oleh pengelola portal.</p>
                        @endif
                    </div>
                    <div class="mt-5">
                        <a href="{{ route('profil.show', 'sambutan') }}" class="inline-flex items-center gap-1.5 min-h-[44px] text-sm font-semibold text-primary hover:underline">
                            Buka Halaman Sambutan Direktur →
                        </a>
                    </div>
                </div>
            </div>

            {{-- Sejarah & Visi-Misi --}}
            <div class="bg-surface border border-outline rounded-2xl p-6 sm:p-10 shadow-[0_10px_30px_rgba(15,61,62,0.06)]">
                <p class="text-xs font-semibold uppercase tracking-wider text-accent-hover mb-2">Jati Diri & Arah Akademik</p>
                <h2 class="font-serif font-semibold text-2xl sm:text-3xl text-on-surface">{{ $visiMisi?->title ?? 'Sejarah Singkat, Visi, dan Misi' }}</h2>
                @if ($visiMisi?->subtitle)
                    <p class="mt-1 text-sm font-medium text-primary">{{ $visiMisi->subtitle }}</p>
                @endif

                <div class="mt-6 space-y-4 text-sm sm:text-base text-on-surface leading-relaxed max-w-4xl whitespace-pre-line">{{ $visiMisi?->content ?? 'Konten sejarah serta visi dan misi institusi sedang disiapkan.' }}</div>

                <div class="mt-6 pt-5 border-t border-outline">
                    <a href="{{ route('profil.show', 'visi-misi') }}" class="inline-flex items-center gap-1.5 min-h-[44px] text-sm font-semibold text-primary hover:underline">
                        Buka Halaman Khusus Visi & Misi →
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
