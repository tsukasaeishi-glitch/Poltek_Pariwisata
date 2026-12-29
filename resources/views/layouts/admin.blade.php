@props([
    'title' => 'Dashboard',
])

@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin() ?? false;

    $contentMenu = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Berita & Pengumuman', 'route' => 'admin.posts.index', 'active' => request()->routeIs('admin.posts.*')],
        ['label' => 'Paket Wisata Edukasi', 'route' => 'admin.tour-packages.index', 'active' => request()->routeIs('admin.tour-packages.*')],
        ['label' => 'Galeri Wisata', 'route' => 'admin.tour-galleries.index', 'active' => request()->routeIs('admin.tour-galleries.*')],
    ];

    $masterMenu = [
        ['label' => 'Program Studi', 'route' => 'admin.study-programs.index', 'active' => request()->routeIs('admin.study-programs.*')],
        ['label' => 'Fasilitas Praktik', 'route' => 'admin.facilities.index', 'active' => request()->routeIs('admin.facilities.*')],
        ['label' => 'Hero Slider', 'route' => 'admin.hero-slides.index', 'active' => request()->routeIs('admin.hero-slides.*')],
        ['label' => 'Halaman Profil', 'route' => 'admin.pages.index', 'active' => request()->routeIs('admin.pages.*')],
        ['label' => 'Testimoni', 'route' => 'admin.testimonials.index', 'active' => request()->routeIs('admin.testimonials.*')],
        ['label' => 'Tautan Situs', 'route' => 'admin.site-links.index', 'active' => request()->routeIs('admin.site-links.*')],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} — Panel Admin {{ config('portal.short_name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="min-h-screen bg-background text-on-background font-sans antialiased overflow-x-hidden"
    x-data="{
        sidebarOpen: false,
        deleteModalOpen: false,
        deleteAction: '',
        deleteLabel: '',
        openDelete(url, label) {
            this.deleteAction = url;
            this.deleteLabel = label;
            this.deleteModalOpen = true;
        }
    }"
    @keydown.escape.window="sidebarOpen = false; deleteModalOpen = false"
>
    <div class="min-h-screen flex">
        {{-- Desktop Persistent Deep Teal Sidebar --}}
        <aside class="hidden lg:flex lg:w-[260px] lg:shrink-0 bg-primary text-on-primary flex-col justify-between">
            <div>
                <div class="h-[72px] px-5 border-b border-white/15 flex items-center gap-3">
                    <span class="w-10 h-10 rounded-full bg-primary-dark border-2 border-accent text-on-primary flex items-center justify-center font-serif font-bold text-sm shrink-0">PN</span>
                    <div class="min-w-0">
                        <p class="font-serif font-bold text-base leading-tight truncate">Panel Admin</p>
                        <p class="text-xs text-accent-container truncate">{{ config('portal.short_name') }}</p>
                    </div>
                </div>

                <nav aria-label="Menu Panel Admin" class="p-4 space-y-6">
                    <div>
                        <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-on-primary/60">Konten</p>
                        <div class="space-y-1">
                            @foreach ($contentMenu as $item)
                                <a
                                    href="{{ route($item['route']) }}"
                                    class="min-h-[44px] px-3 rounded-xl flex items-center text-sm font-medium transition-colors {{ $item['active'] ? 'bg-primary-hover text-white font-semibold border-l-4 border-accent' : 'text-on-primary/85 hover:bg-primary-hover/60' }}"
                                >
                                    {{ $item['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    @if ($isAdmin)
                        <div>
                            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-on-primary/60">Master Kampus</p>
                            <div class="space-y-1">
                                @foreach ($masterMenu as $item)
                                    <a
                                        href="{{ route($item['route']) }}"
                                        class="min-h-[44px] px-3 rounded-xl flex items-center text-sm font-medium transition-colors {{ $item['active'] ? 'bg-primary-hover text-white font-semibold border-l-4 border-accent' : 'text-on-primary/85 hover:bg-primary-hover/60' }}"
                                    >
                                        {{ $item['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-on-primary/60">Administrasi</p>
                            <a
                                href="{{ route('admin.users.index') }}"
                                class="min-h-[44px] px-3 rounded-xl flex items-center justify-between text-sm font-medium transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-primary-hover text-white font-semibold border-l-4 border-accent' : 'text-on-primary/85 hover:bg-primary-hover/60' }}"
                            >
                                <span>Manajemen Pengguna</span>
                                <span class="text-[10px] px-2 py-0.5 rounded-full bg-accent text-on-accent font-bold">Admin</span>
                            </a>
                        </div>
                    @endif
                </nav>
            </div>

            <div class="p-4 border-t border-white/15 text-xs text-on-primary/70">
                Masuk sebagai <strong class="text-white">{{ $user?->role_label }}</strong>
            </div>
        </aside>

        {{-- Mobile Sidebar Drawer --}}
        <div
            x-cloak
            x-show="sidebarOpen"
            class="lg:hidden fixed inset-0 z-50 bg-black/50"
            @click.self="sidebarOpen = false"
        >
            <aside class="w-72 max-w-[85vw] h-full bg-primary text-on-primary p-4 overflow-y-auto flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-4 mb-4 border-b border-white/15">
                        <span class="font-serif font-bold text-base">Panel Admin Poltekpar</span>
                        <button type="button" @click="sidebarOpen = false" aria-label="Tutup sidebar" class="w-11 h-11 rounded-xl border border-white/20 flex items-center justify-center">✕</button>
                    </div>
                    <div class="space-y-1">
                        @foreach ($contentMenu as $item)
                            <a href="{{ route($item['route']) }}" class="min-h-[44px] px-3 rounded-xl flex items-center text-sm {{ $item['active'] ? 'bg-primary-hover text-white font-semibold border-l-4 border-accent' : 'text-on-primary/85' }}">
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                        @if ($isAdmin)
                            <div class="pt-3 mt-3 border-t border-white/15 space-y-1">
                                @foreach ($masterMenu as $item)
                                    <a href="{{ route($item['route']) }}" class="min-h-[44px] px-3 rounded-xl flex items-center text-sm {{ $item['active'] ? 'bg-primary-hover text-white font-semibold border-l-4 border-accent' : 'text-on-primary/85' }}">
                                        {{ $item['label'] }}
                                    </a>
                                @endforeach
                                <a href="{{ route('admin.users.index') }}" class="min-h-[44px] px-3 rounded-xl flex items-center justify-between text-sm {{ request()->routeIs('admin.users.*') ? 'bg-primary-hover text-white font-semibold border-l-4 border-accent' : 'text-on-primary/85' }}">
                                    <span>Manajemen Pengguna</span>
                                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-accent text-on-accent font-bold">Admin</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </aside>
        </div>

        {{-- Main Workspace --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-[72px] bg-surface border-b border-outline px-4 lg:px-8 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        aria-label="Buka menu admin"
                        class="lg:hidden w-11 h-11 rounded-xl border border-outline flex items-center justify-center text-primary shrink-0"
                    >
                        ☰
                    </button>
                    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm text-on-surface-variant truncate">
                        <span>Admin</span>
                        <span aria-hidden="true">/</span>
                        <span class="font-semibold text-on-surface truncate">{{ $title }}</span>
                    </nav>
                </div>

                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 min-h-[40px] px-3.5 rounded-xl border border-outline bg-background hover:border-primary text-xs font-semibold text-primary transition-colors">
                        <span>Lihat Portal Publik ↗</span>
                    </a>

                    <div class="flex items-center gap-2 pl-2 sm:pl-3 border-l border-outline">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $isAdmin ? 'bg-primary-container text-primary' : 'bg-accent-container text-on-accent-container' }}">
                            {{ $user?->role_label }}
                        </span>
                        <span class="hidden md:inline text-sm font-semibold text-on-surface">{{ $user?->name }}</span>
                    </div>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="min-h-[40px] px-3.5 rounded-xl border border-outline-strong hover:bg-error-container hover:text-on-error-container hover:border-error text-xs font-semibold transition-colors">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @if (session('success'))
                    <div role="status" class="mb-6 bg-surface border border-success rounded-2xl p-4 shadow-[0_10px_30px_rgba(15,61,62,0.08)] flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="w-7 h-7 rounded-full bg-success-container text-success flex items-center justify-center font-bold text-sm shrink-0">✓</span>
                            <p class="text-sm font-semibold text-on-surface">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-6 bg-error-container border border-error/40 text-on-error-container rounded-2xl p-4">
                        <p class="font-semibold text-sm mb-1">Periksa kembali isian formulir berikut:</p>
                        <ul class="list-disc list-inside text-xs space-y-0.5">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    {{-- Reusable Delete Confirmation Modal --}}
    <div
        x-cloak
        x-show="deleteModalOpen"
        class="fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
        aria-label="Konfirmasi penghapusan data"
        @click.self="deleteModalOpen = false"
    >
        <div class="bg-surface border border-outline rounded-2xl p-6 max-w-md w-full shadow-[0_10px_30px_rgba(15,61,62,0.16)]">
            <h3 class="font-serif font-semibold text-xl text-on-surface">Konfirmasi Penghapusan</h3>
            <p class="mt-2 text-sm text-on-surface-variant leading-relaxed">
                Apakah Anda yakin ingin menghapus <strong class="text-on-surface" x-text="deleteLabel"></strong>? Berkas gambar terkait pada penyimpanan juga akan dihapus secara permanen.
            </p>
            <div class="mt-6 pt-4 border-t border-outline flex items-center justify-end gap-3">
                <button type="button" @click="deleteModalOpen = false" class="min-h-[44px] px-5 rounded-xl border border-outline-strong text-sm font-semibold text-on-surface">
                    Batal
                </button>
                <form method="POST" :action="deleteAction">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-error text-on-error hover:opacity-90 text-sm font-semibold">
                        Hapus Permanen
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
