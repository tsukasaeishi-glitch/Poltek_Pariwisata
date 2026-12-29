<x-layouts.admin title="Fasilitas Praktik">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface">Fasilitas Praktik</h1>
            <p class="text-sm text-on-surface-variant">Kelola Edotel, Lab Kuliner, dan sarana praktik kampus (`facilities`).</p>
        </div>
        <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl bg-primary text-on-primary text-sm font-semibold">+ Tambah Fasilitas</a>
    </div>

    <div class="bg-surface border border-outline rounded-2xl overflow-hidden shadow-[0_10px_30px_rgba(15,61,62,0.08)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-surface-subtle border-b border-outline text-xs uppercase text-on-surface-variant">
                    <tr>
                        <th class="px-5 py-3.5">Nama Fasilitas</th>
                        <th class="px-4 py-3.5">Lokasi</th>
                        <th class="px-4 py-3.5">Kapasitas</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($facilities as $f)
                        <tr>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-on-surface">{{ $f->name }}</p>
                                <p class="text-xs text-on-surface-variant">/fasilitas/{{ $f->slug }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-on-surface-variant">{{ $f->location }}</td>
                            <td class="px-4 py-3.5 tabular-nums">{{ $f->capacity ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.facilities.edit', $f) }}" class="px-3 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-semibold">Edit</a>
                                <button type="button" @click="openDelete('{{ route('admin.facilities.destroy', $f) }}', {{ Js::from($f->name) }})" class="ml-1 px-3 py-1.5 rounded-lg bg-error-container text-on-error-container text-xs font-semibold">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-10 text-center text-on-surface-variant">Belum ada fasilitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($facilities->hasPages())
            <div class="p-4 border-t border-outline">{{ $facilities->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
