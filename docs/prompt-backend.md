# Prompt Backend — Portal Resmi Politeknik Pariwisata Nusantara (Project No. 15)

> **Tugas 9 (Backend, Autentikasi, Role, Modul Khusus `tour_packages`, & Feature Test)**  
> **Acuan:** `AGENTS.md`, `docs/PRD.md`, dan `design/DESIGN.md`

## Prompt yang Digunakan

```text
Baca kembali `AGENTS.md` dan `docs/PRD.md`. Bangun Backend Lengkap (Tugas 9) yang portabel di SQLite, MySQL, dan PostgreSQL (Supabase):

1. Simpan teks instruksi prompt backend ini ke dalam `docs/prompt-backend.md` sebagai bukti prompt UAS.
2. Migration, Model Eloquent, Relasi, Factory & Seeder:
   - Tambahkan kolom `role` (`admin` | `editor`, default `editor`) pada `users` melalui migrasi additive.
   - Buat migrasi portabel (tanpa `enum()` DB dan tanpa raw SQL vendor) untuk tabel wajib `tour_packages`, `tour_galleries`, `posts`, `pages`, `study_programs`, `facilities`, `hero_slides`, `testimonials`, dan `site_links`.
   - Buat Model Eloquent lengkap dengan `$fillable`, `casts()`, scope `published()`, relasi (`TourPackage` hasMany `TourGallery` dengan `nullOnDelete`, `Post` belongsTo `User`), `SlugService` (otomatis unik dengan sufiks `-2`, `-3`), dan `ImageStorageService` berbasis `Storage::disk(config('filesystems.default'))` yang otomatis menghapus gambar lama saat update/delete.
   - Buat Factory dan `DatabaseSeeder` bertema Politeknik Pariwisata Nusantara yang membaca akun admin awal dari `config('portal.admin_email')` / `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env`.
3. Autentikasi, Rate Limit, Middleware Role & Policy:
   - Implementasikan `GET /admin/login`, `POST /admin/login` (dengan `RateLimiter` maksimal 5 percobaan gagal per 60 detik per email+IP), dan `POST /admin/logout`. Tanpa rute registrasi publik.
   - Tegakkan otorisasi 2 role (`admin` dan `editor`) menggunakan Middleware `EnsureUserHasRole` dan Policy per model:
     * `admin`: akses penuh ke seluruh 10 modul CRUD termasuk Manajemen Pengguna (`/admin/users`), dengan proteksi tidak bisa menghapus diri sendiri atau admin terakhir.
     * `editor`: hanya dapat mengelola `posts`, `tour_packages`, dan `tour_galleries`; seluruh akses ke `/admin/users` dan modul master lainnya wajib mengembalikan **HTTP 403 Forbidden**.
4. Dashboard & CRUD Admin Lengkap:
   - Bangun layout `layouts/admin.blade.php` (sidebar Deep Teal `#0F3D3E` + topbar putih + workspace Ivory `#F8F5EF` sesuai `design/`), Dashboard statistik nyata sesuai role, serta 10 modul CRUD dengan validasi `FormRequest` berbahasa Indonesia, pencarian case-insensitive portabel (`whereLike`), paginasi `withQueryString()`, repeatable field Alpine.js untuk `itinerary` dan `facilities_included` pada `tour_packages`, dan unggah gambar maks 2 MB (`jpg,jpeg,png,webp`).
5. Hubungkan seluruh halaman publik ke basis data Eloquent dan tulis minimal 8 Feature Test di `tests/Feature/` (mencakup halaman publik & filter modul khusus, redirect tamu, `editor` ditolak `403` pada manajemen pengguna & modul master, `admin` CRUD pengguna dengan password ter-hash, CRUD `tour_packages` + upload gambar `Storage::fake()` + penghapusan file lama, slug unik otomatis, dan rate limit login).
6. Jalankan `php artisan migrate:fresh --seed`, `npm run build`, dan `php artisan test` hingga lulus 100%.
```

## Ringkasan Hasil Eksekusi

- Seluruh 10 tabel basis data (termasuk `users` + `role`, `tour_packages`, dan `tour_galleries`), 10 Model Eloquent, Factory, Seeder, `SlugService`, `ImageStorageService`, Policy/Middleware Role, serta 10 modul CRUD Admin berhasil diimplementasikan sesuai `docs/PRD.md`.
- Seluruh pengujian otomatis (`php artisan test`) lulus dengan lebih dari 5 feature test termasuk pembuktian HTTP `403` untuk role `editor` pada Manajemen Pengguna dan modul master.
