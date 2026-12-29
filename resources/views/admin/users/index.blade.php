<x-layouts.admin title="Manajemen Pengguna">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface">Manajemen Pengguna</h1>
                <span class="px-2.5 py-1 rounded-full bg-accent-container text-on-accent-container text-xs font-semibold">Khusus Admin</span>
            </div>
            <p class="text-sm text-on-surface-variant">Kelola akun pengelola portal (`admin` dan `editor`).</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl bg-primary text-on-primary hover:bg-primary-hover text-sm font-semibold">
            + Tambah Pengguna
        </a>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="bg-surface border border-outline rounded-2xl p-4 mb-6 flex flex-wrap gap-3">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau email pengguna..." class="flex-1 min-w-[200px] min-h-[44px] px-4 rounded-[10px] bg-background border border-outline-strong text-sm">
        <select name="role" class="min-h-[44px] px-3 rounded-[10px] bg-background border border-outline-strong text-sm">
            <option value="">Semua Role</option>
            <option value="admin" @selected($role === 'admin')>Admin</option>
            <option value="editor" @selected($role === 'editor')>Editor</option>
        </select>
        <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-primary text-on-primary text-sm font-semibold">Cari</button>
    </form>

    <div class="bg-surface border border-outline rounded-2xl overflow-hidden shadow-[0_10px_30px_rgba(15,61,62,0.08)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-surface-subtle border-b border-outline text-xs uppercase text-on-surface-variant">
                    <tr>
                        <th class="px-5 py-3.5">Nama</th>
                        <th class="px-4 py-3.5">Email</th>
                        <th class="px-4 py-3.5">Role</th>
                        <th class="px-4 py-3.5">Tanggal Dibuat</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @foreach ($users as $u)
                        @php
                            $cannotDelete = ($u->id === auth()->id()) || ($u->isAdmin() && $adminCount <= 1);
                        @endphp
                        <tr class="hover:bg-background">
                            <td class="px-5 py-3.5 font-semibold text-on-surface">{{ $u->name }}</td>
                            <td class="px-4 py-3.5 text-on-surface-variant">{{ $u->email }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $u->isAdmin() ? 'bg-primary text-on-primary' : 'bg-accent-container text-on-accent-container' }}">
                                    {{ $u->role_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-on-surface-variant">{{ \App\Support\FormatHelper::tanggal($u->created_at) }}</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.users.edit', $u) }}" class="px-3 py-1.5 rounded-lg bg-primary text-on-primary text-xs font-semibold">Edit</a>
                                @if ($cannotDelete)
                                    <button type="button" disabled title="Akun sendiri atau admin terakhir tidak dapat dihapus" class="ml-1 px-3 py-1.5 rounded-lg bg-surface-subtle text-on-surface-variant text-xs font-semibold opacity-60 cursor-not-allowed">Hapus</button>
                                @else
                                    <button type="button" @click="openDelete('{{ route('admin.users.destroy', $u) }}', {{ Js::from($u->name) }})" class="ml-1 px-3 py-1.5 rounded-lg bg-error-container text-on-error-container text-xs font-semibold">Hapus</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="p-4 border-t border-outline">{{ $users->links() }}</div>
        @endif
    </div>
</x-layouts.admin>
