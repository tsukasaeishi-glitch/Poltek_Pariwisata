<x-layouts.admin title="Dashboard">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface">
                Selamat datang kembali, {{ auth()->user()->name }}
            </h1>
            <p class="mt-1 text-sm text-on-surface-variant">
                {{ \App\Support\FormatHelper::tanggal(now()) }} • Ringkasan pengelolaan Portal {{ config('portal.short_name') }} (Peran: <strong>{{ auth()->user()->role_label }}</strong>)
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.tour-packages.create') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl bg-accent text-on-accent hover:bg-accent-hover hover:text-white text-sm font-semibold transition-colors">
                + Tambah Paket Wisata
            </a>
            <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl bg-primary text-on-primary hover:bg-primary-hover text-sm font-semibold transition-colors">
                + Tambah Berita
            </a>
        </div>
    </div>

    {{-- Primary Metric Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="bg-surface border border-outline rounded-2xl p-5 shadow-[0_10px_30px_rgba(15,61,62,0.08)]">
            <p class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant">Berita & Pengumuman</p>
            <p class="mt-2 font-serif font-bold text-3xl text-primary tabular-nums">{{ $stats['posts_total'] }}</p>
            <p class="mt-1 text-xs text-on-surface-variant tabular-nums">{{ $stats['posts_published'] }} terbit • {{ $stats['posts_draft'] }} draf</p>
        </div>

        <div class="bg-surface border border-outline rounded-2xl p-5 shadow-[0_10px_30px_rgba(15,61,62,0.08)]">
            <p class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant">Paket Wisata Edukasi</p>
            <p class="mt-2 font-serif font-bold text-3xl text-primary tabular-nums">{{ $stats['packages_total'] }}</p>
            <p class="mt-1 text-xs text-on-surface-variant tabular-nums">{{ $stats['packages_published'] }} terbit • {{ $stats['packages_featured'] }} unggulan</p>
        </div>

        <div class="bg-surface border border-outline rounded-2xl p-5 shadow-[0_10px_30px_rgba(15,61,62,0.08)]">
            <p class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant">Foto Galeri Wisata</p>
            <p class="mt-2 font-serif font-bold text-3xl text-primary tabular-nums">{{ $stats['galleries_total'] }}</p>
            <p class="mt-1 text-xs text-on-surface-variant tabular-nums">{{ $stats['galleries_published'] }} foto terpublikasi</p>
        </div>

        @if ($isAdmin)
            <div class="bg-surface border border-outline rounded-2xl p-5 shadow-[0_10px_30px_rgba(15,61,62,0.08)]">
                <p class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant">Pengguna Sistem</p>
                <p class="mt-2 font-serif font-bold text-3xl text-primary tabular-nums">{{ $stats['users_admin'] + $stats['users_editor'] }}</p>
                <p class="mt-1 text-xs text-on-surface-variant tabular-nums">{{ $stats['users_admin'] }} admin • {{ $stats['users_editor'] }} editor</p>
            </div>
        @else
            <div class="bg-surface border border-outline rounded-2xl p-5 shadow-[0_10px_30px_rgba(15,61,62,0.08)]">
                <p class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant">Akses Modul Editor</p>
                <p class="mt-2 font-serif font-bold text-3xl text-primary">3 Modul</p>
                <p class="mt-1 text-xs text-on-surface-variant">Berita, Paket Wisata, & Galeri</p>
            </div>
        @endif
    </div>

    @if ($isAdmin)
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
            <a href="{{ route('admin.study-programs.index') }}" class="bg-surface border border-outline rounded-xl p-4 hover:border-primary">
                <p class="text-xs text-on-surface-variant">Program Studi</p>
                <p class="font-serif font-bold text-xl text-on-surface tabular-nums">{{ $stats['programs_total'] }}</p>
            </a>
            <a href="{{ route('admin.facilities.index') }}" class="bg-surface border border-outline rounded-xl p-4 hover:border-primary">
                <p class="text-xs text-on-surface-variant">Fasilitas</p>
                <p class="font-serif font-bold text-xl text-on-surface tabular-nums">{{ $stats['facilities_total'] }}</p>
            </a>
            <a href="{{ route('admin.hero-slides.index') }}" class="bg-surface border border-outline rounded-xl p-4 hover:border-primary">
                <p class="text-xs text-on-surface-variant">Hero Slider</p>
                <p class="font-serif font-bold text-xl text-on-surface tabular-nums">{{ $stats['hero_slides_total'] }}</p>
            </a>
            <a href="{{ route('admin.pages.index') }}" class="bg-surface border border-outline rounded-xl p-4 hover:border-primary">
                <p class="text-xs text-on-surface-variant">Halaman Profil</p>
                <p class="font-serif font-bold text-xl text-on-surface tabular-nums">{{ $stats['pages_total'] }}</p>
            </a>
            <a href="{{ route('admin.testimonials.index') }}" class="bg-surface border border-outline rounded-xl p-4 hover:border-primary">
                <p class="text-xs text-on-surface-variant">Testimoni</p>
                <p class="font-serif font-bold text-xl text-on-surface tabular-nums">{{ $stats['testimonials_total'] }}</p>
            </a>
            <a href="{{ route('admin.site-links.index') }}" class="bg-surface border border-outline rounded-xl p-4 hover:border-primary">
                <p class="text-xs text-on-surface-variant">Tautan Situs</p>
                <p class="font-serif font-bold text-xl text-on-surface tabular-nums">{{ $stats['site_links_total'] }}</p>
            </a>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Recent Tour Packages --}}
        <section class="lg:col-span-7 bg-surface border border-outline rounded-2xl overflow-hidden shadow-[0_10px_30px_rgba(15,61,62,0.08)]">
            <div class="p-5 border-b border-outline flex items-center justify-between">
                <h2 class="font-semibold text-base text-on-surface">Paket Wisata Edukasi Terbaru</h2>
                <a href="{{ route('admin.tour-packages.index') }}" class="text-xs font-semibold text-primary hover:underline">Kelola Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-surface-subtle border-b border-outline text-xs uppercase text-on-surface-variant">
                        <tr>
                            <th class="px-5 py-3">Judul Paket</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Harga</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline">
                        @forelse ($recentPackages as $pkg)
                            <tr class="hover:bg-background">
                                <td class="px-5 py-3.5 font-semibold text-on-surface">
                                    <a href="{{ route('admin.tour-packages.edit', $pkg) }}" class="hover:text-primary">{{ $pkg->title }}</a>
                                </td>
                                <td class="px-4 py-3.5 text-on-surface-variant">{{ $pkg->category_label }}</td>
                                <td class="px-4 py-3.5 tabular-nums">{{ $pkg->formatted_price }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $pkg->is_published ? 'bg-success-container text-on-success-container' : 'bg-surface-subtle text-on-surface-variant border border-outline' }}">
                                        {{ $pkg->is_published ? 'Publik' : 'Draf' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-6 text-center text-on-surface-variant">Belum ada paket wisata.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Recent News + Quick Actions --}}
        <section class="lg:col-span-5 flex flex-col gap-6">
            <div class="bg-surface border border-outline rounded-2xl p-5 shadow-[0_10px_30px_rgba(15,61,62,0.08)]">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-semibold text-base text-on-surface">Berita & Pengumuman Terbaru</h2>
                    <a href="{{ route('admin.posts.index') }}" class="text-xs font-semibold text-primary hover:underline">Kelola</a>
                </div>
                <div class="divide-y divide-outline">
                    @forelse ($recentPosts as $post)
                        <div class="py-3 first:pt-0 last:pb-0 flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <a href="{{ route('admin.posts.edit', $post) }}" class="font-semibold text-sm text-on-surface hover:text-primary line-clamp-1">
                                    {{ $post->title }}
                                </a>
                                <p class="text-xs text-on-surface-variant">{{ $post->type_label }} • {{ $post->formatted_date }}</p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold shrink-0 {{ $post->is_published ? 'bg-success-container text-on-success-container' : 'bg-surface-subtle text-on-surface-variant' }}">
                                {{ $post->is_published ? 'Publik' : 'Draf' }}
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-on-surface-variant">Belum ada publikasi berita.</p>
                    @endforelse
                </div>
            </div>

            @if ($isAdmin && $recentUsers->isNotEmpty())
                <div class="bg-surface border border-outline rounded-2xl p-5 shadow-[0_10px_30px_rgba(15,61,62,0.08)]">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="font-semibold text-base text-on-surface">Pengguna Terdaftar</h2>
                        <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-primary hover:underline">Manajemen</a>
                    </div>
                    <div class="divide-y divide-outline">
                        @foreach ($recentUsers as $u)
                            <div class="py-2.5 first:pt-0 last:pb-0 flex items-center justify-between gap-2 text-sm">
                                <div class="min-w-0">
                                    <p class="font-semibold text-on-surface truncate">{{ $u->name }}</p>
                                    <p class="text-xs text-on-surface-variant truncate">{{ $u->email }}</p>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $u->isAdmin() ? 'bg-primary-container text-primary' : 'bg-accent-container text-on-accent-container' }}">
                                    {{ $u->role_label }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>
    </div>
</x-layouts.admin>
