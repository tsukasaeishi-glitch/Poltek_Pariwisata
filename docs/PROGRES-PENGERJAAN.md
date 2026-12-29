# Progres Pengerjaan UAS — Poltekpar Nusantara (Project No. 15)

> **Mahasiswa:** Muhammad Samsul Arifin (`C030325149` / Kelas `TI-3E`)  
> **Proyek:** No. 15 — Portal Resmi Politeknik Pariwisata Nusantara (Modul Khusus: `tour_packages` & `tour_galleries`)  
> **Terakhir diperbarui:** 29 Desember 2026

## 1. Status Seluruh Tahap Otomatis (100% SELESAI)

| No | Tahap | Status | Catatan Bukti |
| --- | --- | --- | --- |
| 1 | PRD, `AGENTS.md`, `docs/prompt-desain.md` (Praktikum 1–2) | ✅ Selesai | Tersimpan di `AGENTS.md` dan `docs/` |
| 2 | Desain Stitch + 2× revisi + ekspor `design/` via MCP (Praktikum 3–6) | ✅ Selesai | 58 berkas (`DESIGN.md`, `components/`, 25 HTML + 25 PNG) di `design/` |
| 3 | Proyek Laravel 13 + konfigurasi Git bertahap (Praktikum 7) | ✅ Selesai | Branch `master`, tanpa `.env` atau kredensial rahasia |
| 4 | Dependensi frontend Vite tanpa CDN (Alpine.js, font lokal, S3 Flysystem) | ✅ Selesai | `npm run build` sukses (`manifest.json` + 24 aset font `.woff2` lokal) |
| 5 | Migration 10 tabel portabel (SQLite/MySQL/PostgreSQL), Model, Factory, Seeder | ✅ Selesai | Termasuk `users.role`, `tour_packages`, `tour_galleries`, `SlugService`, `ImageStorageService` |
| 6 | Auth login/logout + rate limit 5x/60d + pemisahan role `admin` & `editor` (`403`) | ✅ Selesai | `LoginController`, `EnsureUserHasRole`, Policies, tanpa registrasi publik |
| 7 | Frontend publik 13 rute (`1366 px` & `360 px`, 0 horizontal overflow) (Praktikum 8) | ✅ Selesai | Beranda 10 bagian, Profil, Prodi, Fasilitas, Berita, Katalog & Detail Paket Wisata, Galeri Lightbox |
| 8 | Panel Admin: Dashboard statistik nyata & CRUD 10 modul (Praktikum 9) | ✅ Selesai | Termasuk repeatable itinerary & fasilitas pada `tour_packages` |
| 9 | Automated Feature Tests (`php artisan test`) | ✅ Selesai | **10 passed (120 assertions)** termasuk test HTTP `403` untuk `editor` |
| 10 | Dokumentasi bukti prompt (`docs/prompt-frontend.md`, `docs/prompt-backend.md`) | ✅ Selesai | Tersimpan lengkap di `docs/` |
| 11 | Konfigurasi cloud deployment (`api/index.php`, `vercel.json`, `.env.example`, `Libraries.txt`) | ✅ Selesai | Siap untuk Supabase PostgreSQL + S3 Storage + Vercel |
| 12 | Tangkapan layar asli aplikasi & terminal (`docs/screenshots/`) | ✅ Selesai | 33 berkas PNG (1366 px, 360 px, CRUD admin, test 403, MCP, Git, Refleksi 1–5) |
| 13 | Pengisian dokumen laporan Word UAS (`Praktikum 1–9`, `Refleksi 1–5`, `Checklist`) | ✅ Selesai | Tersimpan di `Project_UAS/Laporan_UAS_WEB_MUHAMMAD_SAMSUL_ARIFIN_C030325149.docx` dan `poltekpar/docs/` |

---

## 2. Langkah Manual yang Hanya Bisa Dilakukan oleh Anda (Praktikum 10–12 & Pengumpulan)

Karena membutuhkan akun cloud pribadi Anda (Supabase, GitHub, Vercel, dan YouTube), selesaikan 5 langkah berikut secara berurutan:

### Langkah A — Buat Proyek Baru di Supabase (Praktikum 10 & 11)
> **Penting:** Buat proyek baru (mis. `poltekpar-nusantara-uas`) agar **tidak menimpa** proyek praktikum lama Anda.
1. Masuk ke dashboard Supabase, buat proyek baru, lalu simpan **Database Password** Anda.
2. Buka **Project Settings → Data API**, lalu **nonaktifkan (Disable) Data API** (karena akses data dilakukan langsung oleh Laravel Eloquent melalui koneksi PostgreSQL). Ambil screenshot untuk **Gambar 19** dan **Gambar 20**.
3. Buka menu **Connect → Transaction Pooler / Session Pooler (port 6543 atau 5432)**, salin detail host/user PostgreSQL ke `.env` lokal Anda sementara (`DB_CONNECTION=pgsql`, `DB_HOST=...`, `DB_PORT=6543`, `DB_DATABASE=postgres`, `DB_USERNAME=...`, `DB_PASSWORD=...`, `ADMIN_EMAIL=...`, `ADMIN_PASSWORD=...`), lalu jalankan di terminal folder `Project_UAS\poltekpar`:
   ```powershell
   php artisan migrate --seed
   ```
   Ambil screenshot Table Editor Supabase (**Gambar 21**) dan output terminal `migrate --seed` (**Gambar 22**).
4. Buka **Storage** di Supabase → buat bucket publik bernama `poltekpar-media` (aktifkan **Public bucket** + policy `SELECT` untuk publik). Buka **Project Settings → Storage → S3 Connection**, buat S3 Access Key, isi variabel `FILESYSTEM_DISK=s3` dan `AWS_*` di `.env`, uji unggah 1 gambar paket wisata dari panel admin, lalu ambil screenshot bucket & URL publik gambar (**Gambar 23**).

### Langkah B — Push Repositori ke GitHub (Praktikum 7 / Pengumpulan)
1. Buat repositori baru di GitHub (mis. `poltekpar-nusantara-uas`, **jangan** centang Add README).
2. Di terminal `D:\Kuliah\Semester 3\design web\project vibe coding\Project_UAS\poltekpar`, jalankan:
   ```powershell
   git remote add origin https://github.com/<USERNAME_ANDA>/poltekpar-nusantara-uas.git
   git branch -M main
   git push -u origin main
   ```
   *(Catatan: `.gitignore` sudah memastikan `.env` dan `database.sqlite` tidak ikut terunggah.)*

### Langkah C — Deploy ke Vercel (Praktikum 12)
1. Buka dashboard Vercel → **Add New Project** → pilih repositori GitHub `poltekpar-nusantara-uas`.
2. Masukkan seluruh **Environment Variables** produksi sebelum menekan Deploy (atau Redeploy setelah mengisi):
   - `APP_NAME="Politeknik Pariwisata Nusantara"`
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_KEY=` *(salin nilai `base64:...` dari `.env` lokal Anda)*
   - `APP_URL=https://<nama-proyek-anda>.vercel.app`
   - `ASSET_URL=https://<nama-proyek-anda>.vercel.app`
   - `DB_CONNECTION=pgsql` beserta `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_SSLMODE=require` dari Supabase
   - `FILESYSTEM_DISK=s3` beserta `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_ENDPOINT`, `AWS_URL`, `AWS_USE_PATH_STYLE_ENDPOINT=true`
   - `SESSION_DRIVER=cookie`, `CACHE_STORE=array`, `LOG_CHANNEL=stderr`
3. Setelah status deploy **Ready**, uji halaman publik dan login `/admin/login` di URL Vercel. Ambil screenshot untuk **Gambar 24**, **Gambar 25**, dan **Gambar 26**.

### Langkah D — Finalisasi Laporan Word ke PDF
1. Buka `D:\Kuliah\Semester 3\design web\project vibe coding\Project_UAS\Laporan_UAS_WEB_MUHAMMAD_SAMSUL_ARIFIN_C030325149.docx` di Microsoft Word.
2. Ganti 8 kotak kuning tersisa (**Gambar 19 s.d. Gambar 26** pada Praktikum 10–12) dengan screenshot Supabase & Vercel Anda (klik kanan kotak kuning → *Change Picture → This Device*), lalu ubah kolom Status nomor 20–27 pada tabel Checklist halaman terakhir dari `Belum` menjadi `Selesai`.
3. Simpan / ekspor sebagai PDF dengan nama resmi sesuai ketentuan soal:
   `Laporan_UAS_WEB_MUHAMMAD_SAMSUL_ARIFIN_C030325149.pdf`.

### Langkah E — Rekam Video Simulasi YouTube (5–8 Menit, Unlisted / Public)
Tunjukkan secara berurutan:
1. Halaman publik di URL produksi Vercel (`1366 px` & mode responsif `360 px`), terutama **Katalog & Detail Paket Wisata Edukasi** serta **Galeri Wisata Lightbox**.
2. Login sebagai **Admin** → tunjukkan Dashboard & praktik CRUD tambah/edit **Paket Wisata Edukasi** (beserta itinerary, fasilitas, unggah cover ke Supabase Storage) → tampil langsung di halaman publik.
3. Logout → login sebagai **Editor** → buktikan bisa membuka Paket Wisata/Berita, tetapi saat mengakses `/admin/users` langsung ditolak **HTTP 403**.
4. Tunjukkan singkat `docs/PRD.md`, `AGENTS.md`, `design/`, hasil `php artisan test` lulus, dan penjelasan singkat perbaikan error di bagian Refleksi.
