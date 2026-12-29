<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Panel Admin — {{ config('portal.institution_name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background text-on-background font-sans antialiased">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        {{-- Left Brand Panel --}}
        <section class="lg:col-span-7 bg-primary-dark text-on-primary relative overflow-hidden p-8 sm:p-12 lg:p-16 flex flex-col justify-between">
            <img src="{{ asset('images/demo/hero-edotel.jpg') }}" alt="Edotel Politeknik Pariwisata Nusantara" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-br from-primary-dark/95 via-primary-dark/85 to-primary/70"></div>
            <div class="relative z-10 flex items-center gap-3">
                <span class="w-11 h-11 rounded-full bg-primary-dark border-2 border-accent text-on-primary flex items-center justify-center font-serif font-bold text-base">PN</span>
                <div>
                    <p class="font-serif font-bold text-lg leading-tight">{{ config('portal.institution_name') }}</p>
                    <p class="text-xs text-accent-container">Sistem Manajemen Konten Resmi</p>
                </div>
            </div>

            <div class="relative z-10 my-10 lg:my-0 max-w-xl">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-accent-container mb-3">Panel Pengelola Portal</p>
                <h1 class="font-serif font-bold text-3xl sm:text-5xl leading-tight">
                    Portal Manajemen Konten & Wisata Edukasi
                </h1>
                <p class="mt-4 text-sm sm:text-base text-on-primary/80 leading-relaxed">
                    Kelola informasi akademik, berita, pengumuman, katalog Paket Wisata Edukasi, serta galeri kegiatan Politeknik Pariwisata Nusantara secara terpusat.
                </p>
            </div>

            <p class="relative z-10 text-xs text-on-primary/70">
                &copy; {{ date('Y') }} {{ config('portal.institution_name') }}
            </p>
        </section>

        {{-- Right Login Form --}}
        <section class="lg:col-span-5 flex items-center justify-center p-6 sm:p-10">
            <div class="w-full max-w-md bg-surface border border-outline rounded-2xl p-6 sm:p-8 shadow-[0_10px_30px_rgba(15,61,62,0.08)]" x-data="{ showPassword: false }">
                <div class="mb-6">
                    <h2 class="font-serif font-semibold text-2xl text-on-surface">Masuk ke Panel Admin</h2>
                    <p class="mt-1 text-sm text-on-surface-variant">Gunakan akun resmi yang diberikan oleh administrator.</p>
                </div>

                @if (session('success'))
                    <div role="status" class="mb-5 p-3.5 rounded-xl bg-success-container text-on-success-container text-xs font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-5 p-3.5 rounded-xl bg-error-container border border-error/40 text-on-error-container text-xs font-semibold">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-4">
                    @csrf

                    <label class="block">
                        <span class="block text-sm font-semibold text-on-surface mb-1.5">Email Institusi</span>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="admin@poltekpar-nusantara.ac.id"
                            class="w-full min-h-[44px] px-4 rounded-[10px] bg-surface border {{ $errors->has('email') ? 'border-error' : 'border-outline-strong' }} text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-accent focus:outline-none"
                        >
                    </label>

                    <label class="block">
                        <span class="block text-sm font-semibold text-on-surface mb-1.5">Kata Sandi</span>
                        <div class="relative">
                            <input
                                :type="showPassword ? 'text' : 'password'"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                                class="w-full min-h-[44px] pl-4 pr-16 rounded-[10px] bg-surface border {{ $errors->has('password') ? 'border-error' : 'border-outline-strong' }} text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-accent focus:outline-none"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute right-2 top-1/2 -translate-y-1/2 min-h-[36px] px-2.5 text-xs font-semibold text-primary hover:underline"
                                x-text="showPassword ? 'Sembunyi' : 'Tampil'"
                            ></button>
                        </div>
                    </label>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 min-h-[44px] cursor-pointer">
                            <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded border-outline-strong text-primary focus:ring-accent">
                            <span class="text-sm text-on-surface-variant">Ingat saya</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="w-full min-h-[48px] px-6 rounded-xl bg-primary text-on-primary hover:bg-primary-hover font-semibold text-sm transition-colors"
                    >
                        Masuk ke Dashboard
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-outline text-center space-y-2">
                    <p class="text-xs text-on-surface-variant">Tidak ada pendaftaran publik. Akun dikelola oleh administrator.</p>
                    <a href="{{ route('home') }}" class="inline-flex items-center justify-center min-h-[40px] text-xs font-semibold text-primary hover:underline">
                        ← Kembali ke Portal Publik
                    </a>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
