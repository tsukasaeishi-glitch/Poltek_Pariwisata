<x-layouts.admin :title="$isEdit ? 'Edit Pengguna' : 'Tambah Pengguna'">
    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-primary hover:underline">← Kembali ke Manajemen Pengguna</a>
        <h1 class="font-serif font-semibold text-2xl sm:text-[32px] text-on-surface mt-1">
            {{ $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna Baru' }}
        </h1>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.users.update', $targetUser) : route('admin.users.store') }}" class="max-w-xl bg-surface border border-outline rounded-2xl p-6 space-y-4 shadow-[0_10px_30px_rgba(15,61,62,0.06)]">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Nama Lengkap *</span>
            <input type="text" name="name" value="{{ old('name', $targetUser->name) }}" required class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
        </label>

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Alamat Email *</span>
            <input type="email" name="email" value="{{ old('email', $targetUser->email) }}" required class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
        </label>

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">Peran (Role) *</span>
            <select name="role" required class="w-full min-h-[44px] px-3 rounded-[10px] border border-outline-strong text-sm">
                @foreach ($roles as $k => $label)
                    <option value="{{ $k }}" @selected(old('role', $targetUser->role) === $k)>{{ $label }}</option>
                @endforeach
            </select>
        </label>

        <label class="block">
            <span class="block text-sm font-semibold text-on-surface mb-1">
                Kata Sandi {{ $isEdit ? '(Kosongkan jika tidak ingin mengubah)' : '*' }}
            </span>
            <input type="password" name="password" {{ $isEdit ? '' : 'required' }} minlength="8" class="w-full min-h-[44px] px-4 rounded-[10px] border border-outline-strong text-sm">
        </label>

        <div class="pt-4 border-t border-outline flex justify-end gap-3">
            <a href="{{ route('admin.users.index') }}" class="min-h-[44px] px-5 rounded-xl border border-outline-strong text-sm font-semibold flex items-center">Batal</a>
            <button type="submit" class="min-h-[44px] px-6 rounded-xl bg-primary text-on-primary text-sm font-semibold">Simpan Pengguna</button>
        </div>
    </form>
</x-layouts.admin>
