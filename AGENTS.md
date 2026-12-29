# AGENTS.md — Aturan Pengembangan Proyek

**Proyek:** Portal Resmi Politeknik Pariwisata Nusantara (Project No. 15)  
**Stack:** Laravel 13 · PHP ≥ 8.3 · Blade · Tailwind CSS · Alpine.js (via Vite) · MySQL & PostgreSQL

Aturan di file ini berlaku untuk **semua agen AI dan kontributor manusia** yang mengerjakan repositori ini. Baca file ini dan `docs/PRD.md` sebelum mengubah kode apa pun.

---

## 1. Sumber Kebenaran

1. **`docs/PRD.md` adalah sumber kebenaran** untuk kebutuhan, rute, fitur, hak akses, skema data, dan kriteria selesai. Jika instruksi pengguna bertentangan dengan PRD, tanyakan klarifikasi sebelum menebak.
2. **`AGENTS.md` adalah sumber kebenaran** untuk cara kerja teknis (coding rules, testing, struktur).
3. **`docs/prompt-desain.md`** adalah acuan visual (gaya *modern hospitality academic*, Deep Teal/Navy `#0F3D3E` & Warm Gold `#D4A017`).
4. Jangan memperluas lingkup (scope creep) tanpa persetujuan pengguna. Fitur di luar lingkup PRD tidak dibuat.

---

## 2. Perintah Penting

| Kebutuhan | Perintah |
| --- | --- |
| Instalasi awal | `composer install` • `npm install` • `cp .env.example .env` • `php artisan key:generate` |
| Build aset | `npm run build` (produksi) / `npm run dev` (pengembangan) |
| Migrasi + seeder | `php artisan migrate --seed` (atau `php artisan migrate:fresh --seed` di lingkungan lokal) |
| Menjalankan aplikasi | `php artisan serve` |
| Menjalankan test | `php artisan test` (atau `composer test`) |
| Format kode PHP | `vendor/bin/pint` |
| Tautan storage lokal | `php artisan storage:link` |

> Jalankan `npm run build` dan `php artisan test` sebelum menyatakan sebuah pekerjaan selesai.

---

## 3. Aturan Wajib (HARD RULES)

### 3.1 Basis Data — Portabel MySQL & PostgreSQL

- **Dilarang** memakai raw SQL yang spesifik MySQL, termasuk namun tidak terbatas pada:
  - `DATE_FORMAT(...)`, `STR_TO_DATE(...)`, `FIND_IN_SET(...)`, `GROUP_CONCAT(... SEPARATOR ...)`
  - `ON DUPLICATE KEY UPDATE`, `INSERT IGNORE`, `REPLACE INTO`
  - `LIMIT x, y`, backtick identifier, `ENGINE=InnoDB`, `AUTO_INCREMENT` di raw SQL
  - Fungsi khusus MySQL lain seperti `IF()` di dalam raw SQL, `JSON_EXTRACT` bergaya MySQL, atau `REGEXP` bergaya MySQL.
- **Wajib memakai Eloquent ORM / Query Builder Laravel** untuk seluruh akses data. Contoh:
  - Pencarian teks case-insensitive: `whereLike('title', "%{$q}%", caseSensitive: false)` (bukan `LIKE` mentah dengan `LOWER()`).
  - Filter tanggal: `whereDate()`, `whereBetween()`, `whereMonth()` milik Eloquent (bukan `DATE_FORMAT`).
  - Agregasi/statistik: `count()`, `withCount()`, `selectRaw('COUNT(*) as total')` hanya jika ekspresi SQL-nya ANSI dan tidak spesifik vendor.
- Jika `DB::raw()` benar-benar diperlukan, ekspresinya harus **ANSI SQL** yang berjalan di MySQL, PostgreSQL, dan SQLite, dan diberi komentar alasan. Utamakan menghindarinya.
- **Migrasi** hanya memakai `Schema::create` / `Schema::table` dengan tipe Blueprint standar Laravel. Kolom enum-like (mis. `role`, `type`, `category`) memakai `string()` + validasi aplikasi (bukan `enum()` basis data). Jangan menulis `DB::statement('ALTER TABLE ...')` dengan sintaks vendor.
- Perubahan skema setelah migrasi awal dibuat sebagai **migrasi baru** (additive), jangan mengedit migrasi yang sudah pernah dijalankan/dibagikan.
- Nama tabel **wajib**: `tour_packages` dan `tour_galleries` (lihat skema PRD). Jangan mengganti nama tabel/kolom wajib.
- Semua kolom uang memakai `decimal(12, 2)`, boolean memakai `boolean()`, dan JSON memakai `json()` dengan cast `array` di model (didukung MySQL, PostgreSQL, SQLite).

### 3.2 Eloquent, Validasi & Otorisasi

- **Eloquent wajib** untuk relasi dan query. Definisikan relasi (`belongsTo`, `hasMany`), `casts()`, dan `$fillable`/atribut `Fillable` di model. Hindari query di dalam Blade.
- **Form Request wajib** untuk semua request yang menyimpan/memperbarui data (validasi, `authorize()`). Jangan memvalidasi di controller dengan `$request->validate()` untuk aksi CRUD.
- **Policy/Gate wajib** untuk otorisasi modul admin. Gunakan Policy per model (mis. `PostPolicy`, `TourPackagePolicy`, `UserPolicy`) atau middleware role, dan pastikan:
  - `admin` boleh semua modul.
  - `editor` hanya boleh `posts`, `tour_packages`, `tour_galleries`.
  - `editor` yang mengakses modul lain (termasuk `users`) **mendapat HTTP 403** — bukan 404, bukan redirect.
  - Tamu diarahkan ke halaman login.
- **CSRF** aktif pada semua form POST/PUT/PATCH/DELETE (`@csrf`, `@method`).
- Gunakan `authorize()` di Form Request/controller dan route middleware (`auth`, role). Perlindungan tidak boleh hanya menyembunyikan menu di UI.
- Password selalu melalui cast `hashed`/`Hash::make()`, tidak pernah di-log atau dikembalikan ke view.
- Gunakan named route (`route('...')`) di Blade dan redirect, bukan URL hardcode.

### 3.3 Penyimpanan Media (Upload Gambar)

- Semua unggahan gambar wajib memakai `Storage` dengan disk **`config('filesystems.default')`** (atau helper terpusat yang membacanya). **Dilarang hardcode** `Storage::disk('public')`, `'s3'`, path absolut, atau `move()` langsung ke `public/`.
- Aturan validasi gambar (Form Request): `image`, `mimes:jpg,jpeg,png,webp`, `max:2048` (KB = 2 MB). Wajib di semua field gambar: hero, thumbnail berita, gambar halaman, gambar program studi, gambar fasilitas, cover paket wisata, foto galeri, avatar testimoni.
- Buat nama file unik (mis. `Str::uuid()`), simpan dengan `putFileAs()`, dan simpan **path relatif** di basis data (bukan URL penuh).
- **Hapus file lama otomatis** saat update (jika gambar diganti) dan saat model dihapus. Bungkus dalam service/observer terpusat (mis. `App\Services\ImageStorageService`) dan jangan menghapus jika path kosong atau sama.
- Tampilkan gambar melalui helper yang sadar disk (mis. `Storage::disk(config('filesystems.default'))->url($path)` atau accessor model), sehingga kompatibel dengan disk `public` lokal (butuh `php artisan storage:link`) dan `s3` (Supabase Storage, butuh bucket public-read).
- Untuk `tour_packages`, penghapusan paket menghapus `cover_image`; galeri terkait tidak dihapus, `tour_package_id` menjadi `null` (galeri tetap tampil sebagai galeri umum).
- Di test, gunakan `Storage::fake(...)` dan verifikasi file tersimpan/terhapus.

### 3.4 Rahasia, Kredensial & Lingkungan

- **Dilarang hardcode** kredensial, API key, password, token, atau URL layanan rahasia di kode, Blade, seeder, factory, test, maupun dokumentasi.
- Semua konfigurasi sensitif melalui `.env` dan dibaca lewat `config()`; jangan memanggil `env()` di luar folder `config/`.
- Jangan commit `.env` atau file berisi rahasia. Perbarui `.env.example` tanpa nilai rahasia.
- Akun admin awal dibuat via seeder/artisan command yang membaca `ADMIN_EMAIL` dan `ADMIN_PASSWORD` dari environment; jika kosong, command harus gagal dengan pesan jelas, bukan memakai password default yang ditulis di kode.
- Di test, buat user dengan `User::factory()` dan password seperti `Hash::make('password')`/`'password' => 'password'` pada factory (nilai uji, bukan kredensial produksi).

### 3.5 Frontend & Aset

- **Laravel 13 + Blade + Tailwind CSS + Alpine.js**, dibundel melalui **Vite**. **Dilarang memakai CDN** (script/style/font eksternal). Alpine.js dipasang sebagai dependency npm (`npm install alpinejs`) dan didaftarkan di `resources/js/app.js`.
- Jangan menambah link `<script src="https://...">` atau `<link href="https://...">` ke CDN di layout. Font (jika dipakai) dibundel lokal melalui Vite/`public/` atau gunakan font stack sistem.
- Gunakan `@vite(['resources/css/app.css', 'resources/js/app.js'])` di layout.
- Tailwind v4: konfigurasi token warna melalui `@theme` di CSS. Palet utama: Deep Teal/Navy `#0F3D3E`, Warm Gold `#D4A017` (lihat `docs/prompt-desain.md`).
- Gunakan warna/ukuran/spacing dari token desain; hindari inline style acak. Interaksi ringan (dropdown, lightbox galeri, menu mobile, konfirmasi hapus) memakai Alpine.js.
- Semua teks UI berbahasa Indonesia yang baik dan konsisten. Tanggal ditampilkan dalam format Indonesia (mis. `29 Desember 2026`).
- Escape output dengan `{{ }}`. Jika menampilkan HTML dari editor (konten halaman/berita), pastikan sumber tepercaya (hanya admin/editor) dan bersihkan/sanitasi sesuai kebutuhan; jangan memakai `{!! !!}` untuk input publik.
- Tampilan wajib responsif dan rapi pada **360 px** dan **1366 px**. Tidak boleh ada horizontal scroll yang tidak disengaja.

### 3.6 Slug Unik

- Semua slug (`tour_packages.slug`, `tour_galleries` tidak perlu slug, `posts.slug`, `pages.slug`, `study_programs.slug`, `facilities.slug`, `users` tidak perlu slug) dibuat **otomatis dan unik** dari judul/nama menggunakan service terpusat (mis. `App\Services\SlugService`), dengan sufiks `-2`, `-3`, dst. bila bentrok, serta constraint `unique` di basis data.
- Untuk `pages`, slug dibatasi hanya `sambutan` dan `visi-misi`, di-seed, dan tidak boleh diubah/dihapus.
- Tangani pelanggaran unique (race condition) dengan menangkap `QueryException`/`UniqueConstraintViolationException` dan mencoba ulang atau mengembalikan error validasi yang ramah.

### 3.7 Pengujian (WAJIB)

- Setiap fitur baru wajib disertai **feature test** di `tests/Feature/`. Minimal proyek: **5 feature test lulus** melalui `php artisan test`, termasuk:
  1. `editor` ditolak **403** saat mengakses manajemen pengguna (dan modul master lain).
  2. `admin` dapat mengelola pengguna (password ter-hash).
  3. CRUD utama (mis. paket wisata edukasi) menyimpan data dan tampil di halaman publik.
  4. Rate limit login bekerja.
  5. Validasi gambar (format & ukuran maks 2 MB) dan penghapusan file lama.
- Gunakan `RefreshDatabase`, `Storage::fake()`, factory, dan `actingAs()`. Jangan bergantung pada data seeder produksi.
- Jangan menonaktifkan, menghapus, atau melewati test yang gagal untuk membuat build hijau; perbaiki kodenya.
- Jalankan `php artisan test` (dan `npm run build`) sebelum melaporkan pekerjaan selesai; sertakan ringkasan hasilnya.

### 3.8 Keamanan & Kualitas Umum

- Tanpa registrasi publik: jangan mendaftarkan rute `register` atau membuat controller pendaftaran.
- Lindungi mass assignment (`$fillable` eksplisit), gunakan route model binding dengan slug, dan jaga agar konten `is_published = false` tidak tampil di publik.
- Jangan menampilkan pesan error internal/stack trace ke pengguna; gunakan pesan validasi berbahasa Indonesia.
- Ikuti konvensi Laravel: Controller tipis, logika bisnis di Form Request/Service/Policy/Model; gunakan penamaan `Admin\NamaController` dan `Public\NamaController` (atau struktur setara yang konsisten).
- Jaga kualitas kode dengan `vendor/bin/pint`; hilangkan import yang tidak terpakai.
- Jangan menyentuh file di luar lingkup tugas. Jangan menghapus atau menimpa pekerjaan orang lain tanpa memeriksa `git status`/diff terlebih dahulu.

---

## 4. Peta Struktur yang Diharapkan

```
app/
  Http/
    Controllers/
      Admin/        (DashboardController, PostController, TourPackageController, TourGalleryController, UserController, ...)
      Public/       (HomeController, ProfileController, StudyProgramController, FacilityController, PostController, TourPackageController, TourGalleryController)
      Auth/         (LoginController)
    Middleware/     (EnsureUserHasRole)
    Requests/
      Admin/        (StoreTourPackageRequest, UpdateTourPackageRequest, StoreUserRequest, ...)
  Models/           (User, TourPackage, TourGallery, Post, Page, StudyProgram, Facility, HeroSlide, Testimonial, SiteLink)
  Policies/         (PostPolicy, TourPackagePolicy, TourGalleryPolicy, UserPolicy, ...)
  Services/         (ImageStorageService, SlugService)
database/
  migrations/       (users + role, tour_packages, tour_galleries, posts, pages, study_programs, facilities, hero_slides, testimonials, site_links)
  factories/  seeders/
resources/
  views/
    layouts/        (public.blade.php, admin.blade.php)
    components/     (UI: tombol, badge, input, card, pagination, empty-state, modal)
    public/         (home, profile, study-programs, facilities, posts, tour-packages, tour-galleries)
    admin/          (auth/login, dashboard, posts, tour-packages, tour-galleries, users, ...)
  css/app.css  js/app.js
routes/
  web.php           (rute publik + admin)
tests/
  Feature/          (minimal 5 test lulus)
```

---

## 5. Alur Kerja Standar untuk Setiap Fitur

1. **Baca** `docs/PRD.md` bagian terkait dan periksa kode yang ada.
2. **Rencanakan** perubahan minimal: migrasi (bila perlu), model, Form Request, Policy, service, controller, rute, view, test.
3. **Implementasi** sesuai hard rules di atas.
4. **Tulis/perbarui feature test** untuk alur utama dan kasus otorisasi.
5. **Verifikasi lokal:** `php artisan test` dan `npm run build` harus hijau; cek tampilan 360 px dan 1366 px.
6. **Laporkan** file yang diubah, perilaku baru, dan hasil test.

---

## 6. Definisi Selesai (Definition of Done)

- [ ] Perilaku sesuai `docs/PRD.md` dan tidak menambah fitur di luar lingkup.
- [ ] Tidak ada raw SQL khusus MySQL; semua akses data via Eloquent/Query Builder.
- [ ] Validasi di Form Request, otorisasi via Policy/middleware, CSRF aktif, password ter-hash.
- [ ] Tidak ada kredensial hardcode; `.env.example` diperbarui bila ada variabel baru.
- [ ] Upload gambar memakai disk `config('filesystems.default')`, validasi JPG/JPEG/PNG/WEBP maks 2 MB, file lama terhapus.
- [ ] Tanpa CDN; aset melalui Vite; Alpine.js terdaftar.
- [ ] `editor` mendapat 403 pada manajemen pengguna & modul master.
- [ ] `php artisan test` lulus (minimal 5 feature test, termasuk 403 editor) dan `npm run build` sukses.
- [ ] Tampilan rapi di lebar 360 px dan 1366 px.

---

## 7. Larangan Cepat (Quick Don'ts)

| ❌ Jangan | ✅ Lakukan |
| --- | --- |
| `DB::raw('DATE_FORMAT(created_at, "%Y-%m")')` | `->selectRaw(...)` ANSI atau agregasi di PHP/Eloquent `whereBetween` |
| `Storage::disk('public')->put(...)` | `Storage::disk(config('filesystems.default'))->putFileAs(...)` |
| `password` dibiarkan plaintext / `md5()` | cast `hashed` / `Hash::make()` |
| `Route::resource('users', ...)` tanpa proteksi | Policy + middleware role, `editor` → 403 |
| `<script src="https://cdn...">` | `npm install` + import di `resources/js/app.js` |
| `$request->validate()` di controller CRUD | Form Request class |
| Mengedit migrasi lama | Buat migrasi baru |
| `php artisan test` dilewati | Wajib dijalankan dan hijau sebelum selesai |
