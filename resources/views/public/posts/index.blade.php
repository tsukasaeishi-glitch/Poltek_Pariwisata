<x-layouts.public :title="$isAnnouncementPage ? 'Pengumuman Resmi' : 'Berita & Pengumuman'">
    <section class="bg-primary text-on-primary py-12 lg:py-16 border-b border-accent/40">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-on-primary/75 mb-3">
                <a href="{{ route('home') }}" class="hover:text-accent-container">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-accent-container font-semibold">{{ $isAnnouncementPage ? 'Pengumuman' : 'Berita & Pengumuman' }}</span>
            </nav>
            <h1 class="font-serif font-bold text-3xl sm:text-[40px] sm:leading-[48px]">
                {{ $isAnnouncementPage ? 'Pengumuman Resmi Kampus' : 'Berita & Pengumuman' }}
            </h1>
            <p class="mt-2.5 text-sm sm:text-base text-on-primary/85 max-w-2xl">
                Informasi kegiatan akademik, kemitraan industri perhotelan, prestasi mahasiswa, serta pengumuman resmi Politeknik Pariwisata Nusantara.
            </p>
        </div>
    </section>

    <section class="py-10 lg:py-14">
        <div class="max-w-[1240px] mx-auto px-4 lg:px-6">
            <form method="GET" action="{{ $isAnnouncementPage ? route('pengumuman.index') : route('berita.index') }}" class="bg-surface border border-outline rounded-2xl p-4 sm:p-5 mb-8 shadow-[0_10px_30px_rgba(15,61,62,0.05)]">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                    <div class="sm:col-span-5">
                        <input
                            type="search"
                            name="q"
                            value="{{ $q }}"
                            placeholder="Cari judul atau isi berita/pengumuman..."
                            aria-label="Cari berita atau pengumuman"
                            class="w-full min-h-[44px] px-4 rounded-[10px] bg-background border border-outline-strong text-sm focus:border-primary focus:ring-2 focus:ring-accent focus:outline-none"
                        >
                    </div>
                    @if (! $isAnnouncementPage)
                        <div class="sm:col-span-3">
                            <select name="type" aria-label="Tipe publikasi" class="w-full min-h-[44px] px-3 rounded-[10px] bg-background border border-outline-strong text-sm focus:border-primary focus:ring-2 focus:ring-accent focus:outline-none">
                                <option value="">Semua Tipe</option>
                                <option value="news" @selected($type === 'news')>Berita</option>
                                <option value="announcement" @selected($type === 'announcement')>Pengumuman</option>
                            </select>
                        </div>
                    @endif
                    <div class="{{ $isAnnouncementPage ? 'sm:col-span-5' : 'sm:col-span-2' }}">
                        <select name="category" aria-label="Kategori" class="w-full min-h-[44px] px-3 rounded-[10px] bg-background border border-outline-strong text-sm focus:border-primary focus:ring-2 focus:ring-accent focus:outline-none">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2 flex gap-2">
                        <button type="submit" class="flex-1 min-h-[44px] px-4 rounded-xl bg-primary text-on-primary hover:bg-primary-hover text-sm font-semibold">
                            Terapkan
                        </button>
                    </div>
                </div>
            </form>

            @if ($posts->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($posts as $post)
                        <x-post-card :post="$post" />
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $posts->links() }}
                </div>
            @else
                <x-empty-state
                    title="Publikasi tidak ditemukan"
                    message="Belum ada berita atau pengumuman yang sesuai dengan kata kunci maupun filter yang dipilih."
                    :resetUrl="$isAnnouncementPage ? route('pengumuman.index') : route('berita.index')"
                />
            @endif
        </div>
    </section>
</x-layouts.public>
