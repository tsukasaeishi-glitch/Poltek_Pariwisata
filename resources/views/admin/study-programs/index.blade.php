<x-layouts.admin title="Program Studi">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface">Program Studi</h1>
            <p class="text-sm text-on-surface-variant">Kelola daftar program studi vokasi (`study_programs`).</p>
        </div>
        <a href="{{ route('admin.study-programs.create') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl bg-primary text-on-primary text-sm font-semibold">+ Tambah Program Studi</a>
    </div>

    <div class="bg-surface border border-outline rounded-2xl overflow-hidden shadow-[0_10px_30px_rgba(15,61,62,0.08)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-surface-subtle border-b border-outline text-xs uppercase text-on-surface-variant">
                    <tr>
                        <th class="px-5 py-3.5">Nama & Slug</th>
                        <th class="px-4 py-3.5">Jenjang</th>
                        <th class="px-4 py-3.5">Akreditasi</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($programs as $prodi)
                        <tr>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-on-surface">{{ $prodi->name }}</p>
                                <p class="text-xs text-on-surface-variant">/program-studi/{{ $prodi->slug }}</p>
                            </td>
                            <td class="px-4 py-3.5">{{ $prodi->degree_level }}</td>
                            <td class="px-4 py-3.5">{{ $prodi->accreditation }}</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.study-programs.edit', $prodi) }}" class="px-3 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-semibold">Edit</a>
                                <button type="button" @click="openDelete('{{ route('admin.study-programs.destroy', $prodi) }}', {{ Js::from($prodi->name) }})" class="ml-1 px-3 py-1.5 rounded-lg bg-error-container text-on-error-container text-xs font-semibold">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-10 text-center text-on-surface-variant">Belum ada program studi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($programs->hasPages())
            <div class="p-4 border-t border-outline">{{ $programs->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
