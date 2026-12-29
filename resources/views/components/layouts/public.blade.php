@props([
    'title' => null,
    'metaDescription' => 'Portal Resmi Politeknik Pariwisata Nusantara — Pendidikan Vokasi Pariwisata, Perhotelan, Seni Kuliner, dan Paket Wisata Edukasi.',
])

@php
    $institutionName = config('portal.institution_name', 'Politeknik Pariwisata Nusantara');
    $pageTitle = $title ? "{$title} — {$institutionName}" : $institutionName;
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'route' => 'profil.index', 'active' => request()->routeIs('profil.*')],
        ['label' => 'Program Studi', 'route' => 'program-studi.index', 'active' => request()->routeIs('program-studi.*')],
        ['label' => 'Fasilitas', 'route' => 'fasilitas.index', 'active' => request()->routeIs('fasilitas.*')],
        ['label' => 'Berita', 'route' => 'berita.index', 'active' => request()->routeIs('berita.*')],
        ['label' => 'Pengumuman', 'route' => 'pengumuman.index', 'active' => request()->routeIs('pengumuman.*')],
        ['label' => 'Paket Wisata', 'route' => 'paket-wisata.index', 'active' => request()->routeIs('paket-wisata.*')],
        ['label' => 'Galeri', 'route' => 'galeri-wisata.index', 'active' => request()->routeIs('galeri-wisata.*')],
    ];
    $systemLinks = ($footerLinks ?? collect())->get('Sistem Informasi', collect());
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $metaDescription }}">
    <title>{{ $pageTitle }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-background text-on-background font-sans antialiased overflow-x-hidden" x-data="{ mobileMenuOpen: false }" @keydown.escape.window="mobileMenuOpen = false">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2.5 focus:rounded-xl focus:bg-accent focus:text-on-accent focus:font-semibold">
        Lewati ke konten utama
    </a>

    {{-- Sticky Public Navbar --}}
    <header class="sticky top-0 z-40 bg-surface/95 backdrop-blur border-b border-outline">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6 h-[76px] flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent rounded-xl">
                <span class="w-11 h-11 rounded-full bg-primary border-2 border-accent text-on-primary flex items-center justify-center font-serif font-bold text-base shrink-0">
                    PN
                </span>
                <span class="flex flex-col min-w-0">
                    <span class="font-serif font-bold text-base sm:text-lg text-primary leading-tight truncate">Politeknik Pariwisata</span>
                    <span class="text-[11px] font-semibold uppercase tracking-[0.16em] text-accent-hover leading-tight">Nusantara</span>
                </span>
            </a>

            {{-- Desktop Menu --}}
            <nav aria-label="Navigasi Utama" class="hidden xl:flex items-center gap-1">
                @foreach ($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        @if ($item['active']) aria-current="page" @endif
                        class="relative inline-flex items-center min-h-[44px] px-3 text-sm font-semibold transition-colors duration-150 rounded-lg {{ $item['active'] ? 'text-primary' : 'text-on-surface-variant hover:text-primary' }}"
                    >
                        <span>{{ $item['label'] }}</span>
                        @if ($item['active'])
                            <span class="absolute bottom-1.5 left-3 right-3 h-0.5 bg-accent rounded-full"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="hidden xl:flex items-center gap-2 shrink-0">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 rounded-xl border border-primary text-primary bg-surface hover:bg-primary-container text-sm font-semibold transition-colors">
                        <span>Dashboard Admin</span>
                    </a>
                @else
                    <a href="{{ route('admin.login') }}" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 rounded-xl border border-primary text-primary bg-surface hover:bg-primary-container text-sm font-semibold transition-colors">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                        <span>Login Admin</span>
                    </a>
                @endauth
            </div>

            {{-- Mobile Hamburger --}}
            <button
                type="button"
                @click="mobileMenuOpen = !mobileMenuOpen"
                :aria-expanded="mobileMenuOpen.toString()"
                aria-controls="drawer-navigasi-mobile"
                aria-label="Buka menu navigasi"
                class="xl:hidden inline-flex items-center justify-center w-11 h-11 rounded-xl border border-outline bg-surface text-primary hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent"
            >
                <svg x-show="!mobileMenuOpen" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                <svg x-cloak x-show="mobileMenuOpen" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Mobile Navigation Drawer --}}
        <div
            id="drawer-navigasi-mobile"
            x-cloak
            x-show="mobileMenuOpen"
            x-transition.opacity.duration.200ms
            class="xl:hidden fixed inset-0 z-50 bg-black/50"
            @click.self="mobileMenuOpen = false"
        >
            <nav aria-label="Navigasi Seluler" class="ml-auto w-full max-w-xs h-full bg-surface border-l border-outline p-5 flex flex-col justify-between overflow-y-auto shadow-2xl">
                <div class="flex flex-col gap-2">
                    <div class="flex items-center justify-between pb-4 mb-2 border-b border-outline">
                        <span class="font-serif font-bold text-base text-primary">Menu Navigasi</span>
                        <button type="button" @click="mobileMenuOpen = false" aria-label="Tutup menu navigasi" class="w-11 h-11 inline-flex items-center justify-center rounded-xl border border-outline text-on-surface hover:bg-primary-container">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    @foreach ($navItems as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            class="min-h-[44px] px-4 rounded-xl flex items-center justify-between text-sm font-semibold {{ $item['active'] ? 'bg-primary text-on-primary' : 'text-on-surface hover:bg-primary-container' }}"
                        >
                            <span>{{ $item['label'] }}</span>
                            @if ($item['active'])
                                <span class="w-2 h-2 rounded-full bg-accent"></span>
                            @endif
                        </a>
                    @endforeach
                </div>

                <div class="pt-4 mt-4 border-t border-outline">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="w-full min-h-[44px] px-4 rounded-xl bg-primary text-on-primary flex items-center justify-center text-sm font-semibold">
                            Buka Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('admin.login') }}" class="w-full min-h-[44px] px-4 rounded-xl border border-primary text-primary hover:bg-primary-container flex items-center justify-center text-sm font-semibold">
                            Login Admin
                        </a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <main id="konten-utama" class="flex-1">
        {{ $slot }}
    </main>

    {{-- 4-Column Deep Teal Footer --}}
    <footer class="bg-primary text-on-primary border-t-2 border-accent/60">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6 py-14 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <div class="flex flex-col gap-4">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-full bg-primary-dark border-2 border-accent text-on-primary flex items-center justify-center font-serif font-bold text-sm shrink-0">PN</span>
                    <div>
                        <p class="font-serif font-bold text-base leading-tight">{{ config('portal.institution_name') }}</p>
                        <p class="text-xs text-accent-container">Vokasi Hospitality & Pariwisata</p>
                    </div>
                </div>
                <p class="text-sm text-on-primary/80 leading-relaxed">
                    {{ config('portal.address') }}
                </p>
                <div class="text-sm text-on-primary/85 space-y-1">
                    <p>Telp: {{ config('portal.phone') }}</p>
                    <p>Email: {{ config('portal.email') }}</p>
                    <p class="text-xs text-on-primary/70">{{ config('portal.service_hours') }}</p>
                </div>
            </div>

            <div>
                <h2 class="font-serif font-semibold text-base text-accent-container mb-4">Tautan Cepat</h2>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('profil.index') }}" class="text-on-primary/85 hover:text-accent-container transition-colors">Profil & Visi-Misi</a></li>
                    <li><a href="{{ route('program-studi.index') }}" class="text-on-primary/85 hover:text-accent-container transition-colors">Program Studi Vokasi</a></li>
                    <li><a href="{{ route('fasilitas.index') }}" class="text-on-primary/85 hover:text-accent-container transition-colors">Fasilitas & Edotel</a></li>
                    <li><a href="{{ route('berita.index') }}" class="text-on-primary/85 hover:text-accent-container transition-colors">Berita & Pengumuman</a></li>
                </ul>
            </div>

            <div>
                <h2 class="font-serif font-semibold text-base text-accent-container mb-4">Wisata Edukasi</h2>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('paket-wisata.index') }}" class="text-on-primary/85 hover:text-accent-container transition-colors">Katalog Paket Wisata Edukasi</a></li>
                    <li><a href="{{ route('paket-wisata.index', ['category' => 'kuliner']) }}" class="text-on-primary/85 hover:text-accent-container transition-colors">Wisata Edukasi Kuliner</a></li>
                    <li><a href="{{ route('paket-wisata.index', ['category' => 'budaya-heritage']) }}" class="text-on-primary/85 hover:text-accent-container transition-colors">Wisata Budaya & Heritage</a></li>
                    <li><a href="{{ route('galeri-wisata.index') }}" class="text-on-primary/85 hover:text-accent-container transition-colors">Galeri Wisata Edukasi</a></li>
                </ul>
            </div>

            <div>
                <h2 class="font-serif font-semibold text-base text-accent-container mb-4">Sistem Informasi Terkait</h2>
                @if ($systemLinks->isNotEmpty())
                    <ul class="space-y-2.5 text-sm">
                        @foreach ($systemLinks as $link)
                            <li>
                                <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-on-primary/85 hover:text-accent-container transition-colors">
                                    <span>{{ $link->label }}</span>
                                    <svg class="w-3.5 h-3.5 opacity-75" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-on-primary/75">Tautan layanan akademik dikelola melalui panel administrator kampus.</p>
                @endif
            </div>
        </div>

        <div class="border-t border-white/15">
            <div class="max-w-[1240px] mx-auto px-4 lg:px-6 py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-on-primary/75">
                <p>&copy; {{ date('Y') }} {{ config('portal.institution_name') }}. Seluruh hak cipta dilindungi.</p>
                <p>Pendidikan Tinggi Vokasi Kepariwisataan Indonesia</p>
            </div>
        </div>
    </footer>
</body>
</html>
