<x-layouts.admin title="Berita & Pengumuman">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface">Berita & Pengumuman</h1>
            <p class="text-sm text-on-surface-variant">Kelola artikel kabar kampus serta pengumuman resmi (`posts`).</p>
        </div>
        <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl bg-primary text-on-primary hover:bg-primary-hover text-sm font-semibold">
            + Tambah Publikasi
        </a>
    </div>

    <form method="GET" action="{{ route('admin.posts.index') }}" class="bg-surface border border-outline rounded-2xl p-4 mb-6 flex flex-wrap gap-3">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul atau kategori..." class="flex-1 min-w-[200px] min-h-[44px] px-4 rounded-[10px] bg-background border border-outline-strong text-sm">
        <select name="type" class="min-h-[44px] px-3 rounded-[10px] bg-background border border-outline-strong text-sm">
            <option value="">Semua Tipe</option>
            <option value="news" @selected($type === 'news')>Berita</option>
            <option value="announcement" @selected($type === 'announcement')>Pengumuman</option>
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
                        <th class="px-5 py-3.5">Judul</th>
                        <th class="px-4 py-3.5">Tipe & Kategori</th>
                        <th class="px-4 py-3.5">Penulis</th>
                        <th class="px-4 py-3.5">Tanggal</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($posts as $post)
                        <tr class="hover:bg-background">
                            <td class="px-5 py-3.5 max-w-sm">
                                <p class="font-semibold text-on-surface line-clamp-1">{{ $post->title }}</p>
                                <p class="text-xs text-on-surface-variant truncate">/berita/{{ $post->slug }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $post->type === 'announcement' ? 'bg-accent-container text-on-accent-container' : 'bg-primary-container text-primary' }}">
                                    {{ $post->type_label }}
                                </span>
                                @if ($post->category)
                                    <span class="ml-1 text-xs text-on-surface-variant">{{ $post->category }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-on-surface-variant">{{ $post->author?->name ?? '-' }}</td>
                            <td class="px-4 py-3.5 text-on-surface-variant">{{ $post->formatted_date }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $post->is_published ? 'bg-success-container text-on-success-container' : 'bg-surface-subtle text-on-surface-variant' }}">
                                    {{ $post->is_published ? 'Publik' : 'Draf' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.posts.edit', $post) }}" class="px-3 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-semibold">Edit</a>
                                <button type="button" @click="openDelete('{{ route('admin.posts.destroy', $post) }}', {{ Js::from($post->title) }})" class="ml-1 px-3 py-1.5 rounded-lg bg-error-container text-on-error-container text-xs font-semibold">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-10 text-center text-on-surface-variant">Belum ada berita atau pengumuman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($posts->hasPages())
            <div class="p-4 border-t border-outline">{{ $posts->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
