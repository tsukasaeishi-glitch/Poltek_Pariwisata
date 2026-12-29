<x-layouts.admin title="Paket Wisata Edukasi">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface">Paket Wisata Edukasi</h1>
            <p class="text-sm text-on-surface-variant mt-0.5">Kelola katalog kunjungan belajar, itinerary, kuota, dan status publikasi (`tour_packages`).</p>
        </div>
        <a href="{{ route('admin.tour-packages.create') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl bg-accent text-on-accent hover:bg-accent-hover hover:text-white text-sm font-semibold transition-colors">
            + Tambah Paket Wisata
        </a>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.tour-packages.index') }}" class="bg-surface border border-outline rounded-2xl p-4 mb-6 flex flex-col sm:flex-row flex-wrap gap-3">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul paket, slug, atau destinasi..." class="flex-1 min-w-[200px] min-h-[44px] px-4 rounded-[10px] bg-background border border-outline-strong text-sm">
        <select name="category" class="min-h-[44px] px-3 rounded-[10px] bg-background border border-outline-strong text-sm">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $k => $v)
                <option value="{{ $k }}" @selected($category === $k)>{{ $v }}</option>
            @endforeach
        </select>
        <select name="status" class="min-h-[44px] px-3 rounded-[10px] bg-background border border-outline-strong text-sm">
            <option value="">Semua Status</option>
            <option value="published" @selected($status === 'published')>Publik</option>
            <option value="draft" @selected($status === 'draft')>Draf</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-primary text-on-primary text-sm font-semibold">Filter</button>
            <a href="{{ route('admin.tour-packages.index') }}" class="min-h-[44px] px-4 rounded-xl border border-outline-strong text-sm font-semibold flex items-center">Reset</a>
        </div>
    </form>

    <div class="bg-surface border border-outline rounded-2xl overflow-hidden shadow-[0_10px_30px_rgba(15,61,62,0.08)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-surface-subtle border-b border-outline text-xs uppercase tracking-wider text-on-surface-variant">
                    <tr>
                        <th class="px-5 py-3.5">Cover</th>
                        <th class="px-4 py-3.5">Judul & Slug</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5">Durasi</th>
                        <th class="px-4 py-3.5">Harga</th>
                        <th class="px-4 py-3.5">Kuota</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($packages as $pkg)
                        <tr class="hover:bg-background transition-colors">
                            <td class="px-5 py-3.5">
                                <div class="w-16 h-12 rounded-lg overflow-hidden bg-primary-container border border-outline">
                                    @if ($pkg->cover_url)
                                        <img src="{{ $pkg->cover_url }}" alt="{{ $pkg->title }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3.5 max-w-xs">
                                <div class="flex items-center gap-1.5">
                                    <span class="font-semibold text-on-surface line-clamp-1">{{ $pkg->title }}</span>
                                    @if ($pkg->is_featured)
                                        <span class="text-accent font-bold" title="Paket Unggulan">★</span>
                                    @endif
                                </div>
                                <p class="text-xs text-on-surface-variant truncate">/paket-wisata/{{ $pkg->slug }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-3 py-1 rounded-full bg-primary-container text-primary text-xs font-semibold">{{ $pkg->category_label }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-on-surface-variant">{{ $pkg->duration }}</td>
                            <td class="px-4 py-3.5 font-semibold tabular-nums">{{ $pkg->formatted_price }}</td>
                            <td class="px-4 py-3.5 tabular-nums">{{ $pkg->quota }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $pkg->is_published ? 'bg-success-container text-on-success-container' : 'bg-surface-subtle text-on-surface-variant border border-outline' }}">
                                    {{ $pkg->is_published ? 'Publik' : 'Draf' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    @if ($pkg->is_published)
                                        <a href="{{ route('paket-wisata.show', $pkg->slug) }}" target="_blank" class="px-2.5 py-1.5 rounded-lg border border-outline text-xs font-semibold hover:border-primary">Lihat</a>
                                    @endif
                                    <a href="{{ route('admin.tour-packages.edit', $pkg) }}" class="px-3 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-semibold">Edit</a>
                                    <button
                                        type="button"
                                        @click="openDelete('{{ route('admin.tour-packages.destroy', $pkg) }}', {{ Js::from($pkg->title) }})"
                                        class="px-3 py-1.5 rounded-lg bg-error-container text-on-error-container hover:bg-error hover:text-white text-xs font-semibold"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-on-surface-variant">
                                Belum ada data paket wisata edukasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($packages->hasPages())
            <div class="p-4 border-t border-outline">{{ $packages->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
