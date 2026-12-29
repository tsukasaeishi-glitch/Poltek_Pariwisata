<x-layouts.admin title="Hero Slider">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface">Hero Slider Beranda</h1>
            <p class="text-sm text-on-surface-variant">Kelola slide banner utama di bagian atas halaman Beranda (`hero_slides`).</p>
        </div>
        <a href="{{ route('admin.hero-slides.create') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl bg-primary text-on-primary text-sm font-semibold">+ Tambah Slide</a>
    </div>

    <div class="bg-surface border border-outline rounded-2xl overflow-hidden shadow-[0_10px_30px_rgba(15,61,62,0.08)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-surface-subtle border-b border-outline text-xs uppercase text-on-surface-variant">
                    <tr>
                        <th class="px-5 py-3.5">Gambar</th>
                        <th class="px-4 py-3.5">Judul & Tombol</th>
                        <th class="px-4 py-3.5">Urutan</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($slides as $slide)
                        <tr>
                            <td class="px-5 py-3.5">
                                <div class="w-20 h-12 rounded-lg overflow-hidden bg-primary-container border border-outline">
                                    @if ($slide->image_url)
                                        <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3.5 max-w-md">
                                <p class="font-semibold text-on-surface line-clamp-1">{{ $slide->title }}</p>
                                @if ($slide->cta_text)
                                    <p class="text-xs text-on-surface-variant">CTA: {{ $slide->cta_text }} ({{ $slide->cta_url }})</p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 tabular-nums">{{ $slide->sort_order }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $slide->is_active ? 'bg-success-container text-on-success-container' : 'bg-surface-subtle text-on-surface-variant' }}">
                                    {{ $slide->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="px-3 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-semibold">Edit</a>
                                <button type="button" @click="openDelete('{{ route('admin.hero-slides.destroy', $slide) }}', {{ Js::from($slide->title) }})" class="ml-1 px-3 py-1.5 rounded-lg bg-error-container text-on-error-container text-xs font-semibold">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-10 text-center text-on-surface-variant">Belum ada slide hero.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($slides->hasPages())
            <div class="p-4 border-t border-outline">{{ $slides->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
