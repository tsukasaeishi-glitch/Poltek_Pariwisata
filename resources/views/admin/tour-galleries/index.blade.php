<x-layouts.admin title="Galeri Wisata">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface">Galeri Wisata Edukasi</h1>
            <p class="text-sm text-on-surface-variant">Kelola dokumentasi foto paket wisata edukasi maupun galeri umum (`tour_galleries`).</p>
        </div>
        <a href="{{ route('admin.tour-galleries.create') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl bg-accent text-on-accent hover:bg-accent-hover hover:text-white text-sm font-semibold">
            + Unggah Foto Galeri
        </a>
    </div>

    <form method="GET" action="{{ route('admin.tour-galleries.index') }}" class="bg-surface border border-outline rounded-2xl p-4 mb-6 flex flex-wrap gap-3">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul atau keterangan foto..." class="flex-1 min-w-[200px] min-h-[44px] px-4 rounded-[10px] bg-background border border-outline-strong text-sm">
        <select name="tour_package_id" class="min-h-[44px] px-3 rounded-[10px] bg-background border border-outline-strong text-sm">
            <option value="">Semua Paket</option>
            <option value="umum" @selected($packageId === 'umum')>Galeri Umum (Tanpa Paket)</option>
            @foreach ($packages as $pkg)
                <option value="{{ $pkg->id }}" @selected((string) $packageId === (string) $pkg->id)>{{ $pkg->title }}</option>
            @endforeach
        </select>
        <select name="status" class="min-h-[44px] px-3 rounded-[10px] bg-background border border-outline-strong text-sm">
            <option value="">Semua Status</option>
            <option value="published" @selected($status === 'published')>Publik</option>
            <option value="draft" @selected($status === 'draft')>Draf</option>
        </select>
        <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-primary text-on-primary text-sm font-semibold">Filter</button>
    </form>

    <div class="bg-surface border border-outline rounded-2xl overflow-hidden shadow-[0_10px_30px_rgba(15,61,62,0.08)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-surface-subtle border-b border-outline text-xs uppercase text-on-surface-variant">
                    <tr>
                        <th class="px-5 py-3.5">Foto</th>
                        <th class="px-4 py-3.5">Judul & Keterangan</th>
                        <th class="px-4 py-3.5">Paket Terkait</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($galleries as $item)
                        <tr class="hover:bg-background">
                            <td class="px-5 py-3.5">
                                <div class="w-16 h-12 rounded-lg overflow-hidden bg-primary-container border border-outline">
                                    @if ($item->image_url)
                                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3.5 max-w-sm">
                                <p class="font-semibold text-on-surface">{{ $item->title }}</p>
                                @if ($item->caption)
                                    <p class="text-xs text-on-surface-variant line-clamp-1">{{ $item->caption }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-on-surface-variant">{{ $item->tourPackage?->title ?? 'Galeri Umum' }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $item->is_published ? 'bg-success-container text-on-success-container' : 'bg-surface-subtle text-on-surface-variant' }}">
                                    {{ $item->is_published ? 'Publik' : 'Draf' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.tour-galleries.edit', $item) }}" class="px-3 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-semibold">Edit</a>
                                <button type="button" @click="openDelete('{{ route('admin.tour-galleries.destroy', $item) }}', {{ Js::from($item->title) }})" class="ml-1 px-3 py-1.5 rounded-lg bg-error-container text-on-error-container text-xs font-semibold">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-10 text-center text-on-surface-variant">Belum ada foto galeri wisata.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($galleries->hasPages())
            <div class="p-4 border-t border-outline">{{ $galleries->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
