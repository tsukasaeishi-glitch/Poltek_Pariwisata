<x-layouts.public title="Paket Wisata Edukasi" metaDescription="Katalog Paket Wisata Edukasi Politeknik Pariwisata Nusantara — Kuliner, Budaya & Heritage, Ekowisata, dan Perhotelan.">
    {{-- Page Header --}}
    <section class="bg-primary text-on-primary py-12 lg:py-16 border-b border-accent/40">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-on-primary/75 mb-3">
                <a href="{{ route('home') }}" class="hover:text-accent-container">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-accent-container font-semibold">Paket Wisata Edukasi</span>
            </nav>
            <h1 class="font-serif font-bold text-3xl sm:text-[40px] sm:leading-[48px]">Paket Wisata Edukasi</h1>
            <p class="mt-2.5 text-sm sm:text-base text-on-primary/85 max-w-2xl leading-relaxed">
                Temukan program kunjungan belajar kuliner, warisan budaya, ekowisata, dan praktik perhotelan yang dipandu langsung oleh sivitas akademika Poltekpar Nusantara.
            </p>
        </div>
    </section>

    <section class="py-10 lg:py-14" x-data="{ filterDrawerOpen: false }">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            {{-- Top Search & Category Chips --}}
            <form method="GET" action="{{ route('paket-wisata.index') }}" class="mb-6">
                @if ($filters['category'])
                    <input type="hidden" name="category" value="{{ $filters['category'] }}">
                @endif
                @if ($filters['duration'])
                    <input type="hidden" name="duration" value="{{ $filters['duration'] }}">
                @endif
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <input
                            type="search"
                            name="q"
                            value="{{ $filters['q'] }}"
                            placeholder="Cari judul paket wisata edukasi, destinasi, atau topik..."
                            aria-label="Cari paket wisata edukasi"
                            class="w-full min-h-[48px] pl-4 pr-4 rounded-xl bg-surface border border-outline-strong text-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-accent focus:outline-none"
                        >
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="submit" class="flex-1 sm:flex-none min-h-[48px] px-6 rounded-xl bg-primary text-on-primary hover:bg-primary-hover text-sm font-semibold transition-colors">
                            Cari
                        </button>
                        <button
                            type="button"
                            @click="filterDrawerOpen = true"
                            class="lg:hidden min-h-[48px] px-4 rounded-xl border border-outline-strong bg-surface text-on-surface text-sm font-semibold inline-flex items-center gap-1.5"
                        >
                            <span>Filter</span>
                        </button>
                    </div>
                </div>
            </form>

            {{-- Category Chips --}}
            <div class="flex items-center gap-2 overflow-x-auto pb-3 mb-6" role="navigation" aria-label="Filter Kategori Paket Wisata">
                @php
                    $baseQuery = array_filter([
                        'q' => $filters['q'] ?: null,
                        'duration' => $filters['duration'] ?: null,
                        'price_min' => $filters['price_min'],
                        'price_max' => $filters['price_max'],
                        'quota_min' => $filters['quota_min'],
                        'sort' => $filters['sort'] ?: null,
                    ], fn ($v) => $v !== null && $v !== '');
                @endphp
                <a
                    href="{{ route('paket-wisata.index', $baseQuery) }}"
                    class="min-h-[44px] px-4 rounded-full text-xs font-semibold inline-flex items-center shrink-0 transition-colors {{ $filters['category'] === '' ? 'bg-primary text-on-primary' : 'bg-surface border border-outline text-on-surface hover:border-primary' }}"
                >
                    Semua
                </a>
                @foreach ($categories as $catKey => $catLabel)
                    <a
                        href="{{ route('paket-wisata.index', array_merge($baseQuery, ['category' => $catKey])) }}"
                        class="min-h-[44px] px-4 rounded-full text-xs font-semibold inline-flex items-center shrink-0 transition-colors {{ $filters['category'] === $catKey ? 'bg-primary text-on-primary' : 'bg-surface border border-outline text-on-surface hover:border-primary' }}"
                    >
                        {{ $catLabel }}
                    </a>
                @endforeach
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                {{-- Desktop Sidebar Filter --}}
                <aside class="hidden lg:block lg:col-span-3 bg-surface border border-outline rounded-2xl p-6 shadow-[0_10px_30px_rgba(15,61,62,0.06)] sticky top-24">
                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-outline">
                        <h2 class="font-semibold text-base text-on-surface">Filter Paket</h2>
                        <a href="{{ route('paket-wisata.index') }}" class="text-xs font-semibold text-primary hover:underline">Reset</a>
                    </div>
                    <form method="GET" action="{{ route('paket-wisata.index') }}" class="flex flex-col gap-4">
                        @if ($filters['q'])
                            <input type="hidden" name="q" value="{{ $filters['q'] }}">
                        @endif
                        @if ($filters['category'])
                            <input type="hidden" name="category" value="{{ $filters['category'] }}">
                        @endif

                        <label class="flex flex-col gap-1.5">
                            <span class="text-xs font-semibold text-on-surface">Durasi</span>
                            <select name="duration" class="min-h-[44px] px-3 rounded-[10px] bg-surface border border-outline-strong text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-accent focus:outline-none">
                                <option value="">Semua Durasi</option>
                                @foreach ($durations as $dur)
                                    <option value="{{ $dur }}" @selected($filters['duration'] === $dur)>{{ $dur }}</option>
                                @endforeach
                            </select>
                        </label>

                        <div>
                            <span class="block text-xs font-semibold text-on-surface mb-1.5">Rentang Harga (Rp)</span>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="number" min="0" name="price_min" value="{{ $filters['price_min'] }}" placeholder="Min" aria-label="Harga minimum" class="min-h-[44px] px-3 rounded-[10px] bg-surface border border-outline-strong text-sm tabular-nums focus:border-primary focus:ring-2 focus:ring-accent focus:outline-none">
                                <input type="number" min="0" name="price_max" value="{{ $filters['price_max'] }}" placeholder="Maks" aria-label="Harga maksimum" class="min-h-[44px] px-3 rounded-[10px] bg-surface border border-outline-strong text-sm tabular-nums focus:border-primary focus:ring-2 focus:ring-accent focus:outline-none">
                            </div>
                        </div>

                        <label class="flex flex-col gap-1.5">
                            <span class="text-xs font-semibold text-on-surface">Kuota Minimal</span>
                            <select name="quota_min" class="min-h-[44px] px-3 rounded-[10px] bg-surface border border-outline-strong text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-accent focus:outline-none">
                                <option value="">Semua Kuota</option>
                                <option value="10" @selected((int) $filters['quota_min'] === 10)>Minimal 10 peserta</option>
                                <option value="20" @selected((int) $filters['quota_min'] === 20)>Minimal 20 peserta</option>
                            </select>
                        </label>

                        <label class="flex flex-col gap-1.5">
                            <span class="text-xs font-semibold text-on-surface">Urutkan</span>
                            <select name="sort" class="min-h-[44px] px-3 rounded-[10px] bg-surface border border-outline-strong text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-accent focus:outline-none">
                                <option value="">Unggulan & Terbaru</option>
                                <option value="terbaru" @selected($filters['sort'] === 'terbaru')>Terbaru</option>
                                <option value="termurah" @selected($filters['sort'] === 'termurah')>Harga Termurah</option>
                                <option value="termahal" @selected($filters['sort'] === 'termahal')>Harga Termahal</option>
                            </select>
                        </label>

                        <button type="submit" class="w-full min-h-[44px] rounded-xl bg-primary text-on-primary hover:bg-primary-hover text-sm font-semibold transition-colors">
                            Terapkan Filter
                        </button>
                    </form>
                </aside>

                {{-- Mobile Bottom Sheet Filter --}}
                <div
                    x-cloak
                    x-show="filterDrawerOpen"
                    class="lg:hidden fixed inset-0 z-50 bg-black/50 flex items-end"
                    @click.self="filterDrawerOpen = false"
                >
                    <div class="w-full bg-surface rounded-t-2xl p-5 max-h-[85vh] overflow-y-auto">
                        <div class="flex items-center justify-between pb-3 mb-4 border-b border-outline">
                            <h2 class="font-serif font-semibold text-lg text-on-surface">Filter Paket Wisata</h2>
                            <button type="button" @click="filterDrawerOpen = false" aria-label="Tutup filter" class="w-11 h-11 rounded-xl border border-outline inline-flex items-center justify-center">✕</button>
                        </div>
                        <form method="GET" action="{{ route('paket-wisata.index') }}" class="flex flex-col gap-4">
                            @if ($filters['q'])
                                <input type="hidden" name="q" value="{{ $filters['q'] }}">
                            @endif
                            <label class="flex flex-col gap-1.5">
                                <span class="text-xs font-semibold text-on-surface">Kategori</span>
                                <select name="category" class="min-h-[44px] px-3 rounded-[10px] bg-surface border border-outline-strong text-sm">
                                    <option value="">Semua Kategori</option>
                                    @foreach ($categories as $catKey => $catLabel)
                                        <option value="{{ $catKey }}" @selected($filters['category'] === $catKey)>{{ $catLabel }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="flex flex-col gap-1.5">
                                <span class="text-xs font-semibold text-on-surface">Durasi</span>
                                <select name="duration" class="min-h-[44px] px-3 rounded-[10px] bg-surface border border-outline-strong text-sm">
                                    <option value="">Semua Durasi</option>
                                    @foreach ($durations as $dur)
                                        <option value="{{ $dur }}" @selected($filters['duration'] === $dur)>{{ $dur }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="number" min="0" name="price_min" value="{{ $filters['price_min'] }}" placeholder="Harga Min" class="min-h-[44px] px-3 rounded-[10px] bg-surface border border-outline-strong text-sm">
                                <input type="number" min="0" name="price_max" value="{{ $filters['price_max'] }}" placeholder="Harga Maks" class="min-h-[44px] px-3 rounded-[10px] bg-surface border border-outline-strong text-sm">
                            </div>
                            <label class="flex flex-col gap-1.5">
                                <span class="text-xs font-semibold text-on-surface">Kuota Minimal</span>
                                <select name="quota_min" class="min-h-[44px] px-3 rounded-[10px] bg-surface border border-outline-strong text-sm">
                                    <option value="">Semua Kuota</option>
                                    <option value="10" @selected((int) $filters['quota_min'] === 10)>Minimal 10 peserta</option>
                                    <option value="20" @selected((int) $filters['quota_min'] === 20)>Minimal 20 peserta</option>
                                </select>
                            </label>
                            <div class="grid grid-cols-2 gap-3 pt-2">
                                <a href="{{ route('paket-wisata.index') }}" class="min-h-[44px] rounded-xl border border-outline-strong flex items-center justify-center text-sm font-semibold">Reset</a>
                                <button type="submit" class="min-h-[44px] rounded-xl bg-primary text-on-primary text-sm font-semibold">Terapkan</button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Package Grid --}}
                <div class="lg:col-span-9">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
                        <p class="text-sm text-on-surface-variant tabular-nums">
                            @if ($packages->total() > 0)
                                Menampilkan {{ $packages->firstItem() }}–{{ $packages->lastItem() }} dari {{ $packages->total() }} paket wisata edukasi
                            @else
                                0 paket wisata edukasi ditemukan
                            @endif
                        </p>
                    </div>

                    @if ($packages->isNotEmpty())
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach ($packages as $package)
                                <x-tour-card :package="$package" />
                            @endforeach
                        </div>

                        <div class="mt-8">
                            {{ $packages->links() }}
                        </div>
                    @else
                        <x-empty-state
                            title="Paket wisata edukasi tidak ditemukan"
                            message="Tidak ada paket wisata edukasi yang cocok dengan kriteria pencarian atau filter Anda saat ini."
                            :resetUrl="route('paket-wisata.index')"
                            resetLabel="Reset Filter"
                        />
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
