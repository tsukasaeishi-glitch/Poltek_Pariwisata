<x-layouts.admin title="Tautan Situs">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface">Tautan Situs & Kontak Edukasi</h1>
            <p class="text-sm text-on-surface-variant">Kelola tautan Sistem Informasi footer dan kontak reservasi wisata edukasi (`site_links`).</p>
        </div>
        <a href="{{ route('admin.site-links.create') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl bg-primary text-on-primary text-sm font-semibold">+ Tambah Tautan</a>
    </div>

    <div class="bg-surface border border-outline rounded-2xl overflow-hidden shadow-[0_10px_30px_rgba(15,61,62,0.08)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-surface-subtle border-b border-outline text-xs uppercase text-on-surface-variant">
                    <tr>
                        <th class="px-5 py-3.5">Label</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5">URL</th>
                        <th class="px-4 py-3.5">Urutan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($links as $l)
                        <tr>
                            <td class="px-5 py-3.5 font-semibold text-on-surface">{{ $l->label }}</td>
                            <td class="px-4 py-3.5">{{ $l->category }}</td>
                            <td class="px-4 py-3.5 text-xs text-primary truncate max-w-xs">{{ $l->url }}</td>
                            <td class="px-4 py-3.5 tabular-nums">{{ $l->sort_order }}</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.site-links.edit', $l) }}" class="px-3 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-semibold">Edit</a>
                                <button type="button" @click="openDelete('{{ route('admin.site-links.destroy', $l) }}', {{ Js::from($l->label) }})" class="ml-1 px-3 py-1.5 rounded-lg bg-error-container text-on-error-container text-xs font-semibold">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-10 text-center text-on-surface-variant">Belum ada tautan situs.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.admin>
