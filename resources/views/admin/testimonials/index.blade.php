<x-layouts.admin title="Testimoni">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface">Testimoni Alumni & Mitra</h1>
            <p class="text-sm text-on-surface-variant">Kelola kutipan testimoni yang tampil di Beranda (`testimonials`).</p>
        </div>
        <a href="{{ route('admin.testimonials.create') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl bg-primary text-on-primary text-sm font-semibold">+ Tambah Testimoni</a>
    </div>

    <div class="bg-surface border border-outline rounded-2xl overflow-hidden shadow-[0_10px_30px_rgba(15,61,62,0.08)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-surface-subtle border-b border-outline text-xs uppercase text-on-surface-variant">
                    <tr>
                        <th class="px-5 py-3.5">Nama & Peran</th>
                        <th class="px-4 py-3.5">Kutipan</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($testimonials as $t)
                        <tr>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-on-surface">{{ $t->name }}</p>
                                <p class="text-xs text-on-surface-variant">{{ $t->role_title }}</p>
                            </td>
                            <td class="px-4 py-3.5 max-w-md text-on-surface-variant line-clamp-2">{{ $t->quote }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $t->is_active ? 'bg-success-container text-on-success-container' : 'bg-surface-subtle text-on-surface-variant' }}">
                                    {{ $t->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.testimonials.edit', $t) }}" class="px-3 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-semibold">Edit</a>
                                <button type="button" @click="openDelete('{{ route('admin.testimonials.destroy', $t) }}', {{ Js::from($t->name) }})" class="ml-1 px-3 py-1.5 rounded-lg bg-error-container text-on-error-container text-xs font-semibold">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-10 text-center text-on-surface-variant">Belum ada testimoni.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.admin>
