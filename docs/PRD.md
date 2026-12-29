# PRD — Portal Resmi Politeknik Pariwisata Nusantara

> **Product Requirements Document (PRD)**  
> **Project No. 15 — Politeknik Pariwisata Nusantara**

| Item | Keterangan |
| --- | --- |
| Nama Produk | Portal Resmi Politeknik Pariwisata Nusantara |
| Jenis Produk | Website institusi + sistem manajemen konten (CMS) |
| Teknologi | Laravel 13, Blade, Tailwind CSS, Alpine.js (via Vite) |
| Basis Data | MySQL & PostgreSQL (SQLite untuk pengujian) |
| Versi Dokumen | 1.0 |
| Tanggal | 29 Desember 2026 |
| Status | Disetujui untuk tahap implementasi |
| Dokumen Terkait | `AGENTS.md`, `docs/prompt-desain.md` |

---

## 1. Latar Belakang

**Politeknik Pariwisata Nusantara (Poltekpar Nusantara)** adalah perguruan tinggi vokasi yang bergerak di bidang pariwisata dan perhotelan. Sebagai institusi vokasi, Poltekpar Nusantara memiliki kebutuhan komunikasi yang berbeda dari perguruan tinggi umum:

- Publik (calon mahasiswa, orang tua, mitra industri, dan masyarakat) perlu mengenali identitas, sejarah, visi-misi, program studi, serta fasilitas praktik yang dimiliki.
- Program studi vokasi menonjolkan **praktik langsung**, sehingga fasilitas seperti **Edotel (hotel edukasi)** dan **Lab Kuliner** menjadi nilai jual utama yang harus tampil secara meyakinkan.
- Institusi memiliki produk unggulan berupa **Paket Wisata Edukasi** — perjalanan wisata terkurasi yang dikelola bersama program studi (Kuliner, Budaya & Heritage, Ekowisata, Perhotelan) dan didokumentasikan melalui galeri foto.
- Informasi resmi seperti **berita** dan **pengumuman** (jadwal, seleksi, kerja sama, agenda kampus) harus tersedia cepat, terpusat, dan dapat diperbarui tanpa bergantung pada pengembang.

Saat ini belum tersedia portal resmi yang terintegrasi. Akibatnya informasi tersebar, dokumentasi wisata edukasi tidak terarsip rapi, dan tim humas sulit memperbarui konten secara mandiri. Portal ini hadir sebagai **satu pintu informasi resmi**, sekaligus **media promosi wisata edukasi** dan **alat kerja tim humas** melalui area admin.

### 1.1 Tujuan Portal

| Kode | Tujuan | Indikator Keberhasilan |
| --- | --- | --- |
| T1 | Menyediakan profil institusi vokasi pariwisata & perhotelan yang kredibel | Halaman profil, program studi, dan fasilitas dapat diakses publik dan menampilkan data dari basis data |
| T2 | Mempromosikan Paket Wisata Edukasi secara terstruktur | Katalog `/paket-wisata` dapat difilter (kategori, durasi, harga, kuota), detail memuat itinerary, fasilitas, kontak, dan galeri terkait |
| T3 | Mendokumentasikan kegiatan wisata edukasi dalam galeri | Halaman `/galeri-wisata` menampilkan foto terpublikasi, dapat difilter per paket, dan memiliki pratinjau lightbox |
| T4 | Menyampaikan berita & pengumuman resmi secara cepat | Halaman daftar & detail berita/pengumuman dengan filter tipe, kategori, pencarian, dan paginasi |
| T5 | Memberi kemandirian tim humas mengelola konten | Admin/editor dapat login dan mengelola konten melalui CRUD; perubahan langsung tampil di halaman publik |
| T6 | Menjaga keamanan & pemisahan hak akses | Tanpa registrasi publik; login dibatasi rate limit; `editor` ditolak **HTTP 403** pada modul di luar kewenangannya |
| T7 | Portabel dan mudah di-deploy (lokal maupun cloud) | Skema & query kompatibel MySQL/PostgreSQL; media tersimpan lewat disk terkonfigurasi (`public`, `s3`/Supabase Storage) |

### 1.2 Sasaran Kualitas

- Tampilan responsif dan rapi pada lebar **360 px** (mobile) dan **1366 px** (desktop).
- Seluruh konten yang disimpan admin/editor melalui panel admin tampil pada halaman publik terkait.
- Minimal **5 feature test** lulus melalui `php artisan test`, termasuk pembuktian `editor` ditolak `403` pada manajemen pengguna.

---

## 2. Ruang Lingkup

### 2.1 Termasuk dalam Lingkup

1. Situs publik: Beranda, Profil Institusi, Program Studi, Fasilitas Praktik, Berita & Pengumuman, Paket Wisata Edukasi, Galeri Wisata Edukasi, footer informasi kampus.
2. Panel admin (`/admin`) dengan autentikasi login/logout, dashboard statistik, dan CRUD seluruh modul konten serta manajemen pengguna (khusus `admin`).
3. Dua role pengguna: `admin` dan `editor`.
4. Skema basis data 11 tabel (termasuk `users`) yang kompatibel MySQL & PostgreSQL.
5. Pengujian otomatis (feature test) untuk alur kritis.

### 2.2 Tidak Termasuk dalam Lingkup

- Registrasi akun publik / pendaftaran mahasiswa online.
- Keranjang belanja, pembayaran online, atau mesin pemesanan (booking engine) paket wisata. Pemesanan dilakukan melalui **kontak edukasi** (tautan/WhatsApp/email/telepon).
- Multi-bahasa (portal berbahasa Indonesia).
- Manajemen dokumen PMB, e-learning, atau sistem akademik.
- Notifikasi push/email massal, komentar publik, dan moderasi komentar.

### 2.3 Asumsi & Ketergantungan

- Ketersediaan gambar berkualitas untuk hero, paket wisata, galeri, dan fasilitas disiapkan oleh tim konten (dapat berupa placeholder saat pengembangan).
- Informasi kontak edukasi & tautan sistem informasi eksternal dikelola melalui `site_links` atau konfigurasi aplikasi (bukan hardcode di Blade).
- Lingkungan produksi mendukung `php artisan storage:link` (disk `public` lokal) atau kredensial bucket S3/Supabase Storage melalui variabel lingkungan.

---

## 3. Pengguna & Hak Akses

### 3.1 Definisi Role

| Role | Deskripsi | Cara Mendapatkan Akun |
| --- | --- | --- |
| `admin` | Pengelola penuh portal: seluruh modul konten + manajemen pengguna (`users`) | Dibuat melalui seeder/artisan command awal (kredensial dari `.env`) atau oleh admin lain |
| `editor` | Pengelola konten terbatas: Berita & Pengumuman, Paket Wisata Edukasi, Galeri Wisata | Dibuat oleh `admin` melalui menu Manajemen Pengguna |

> **Tidak ada registrasi publik.** Tidak boleh ada rute `register` yang dapat diakses tamu.

### 3.2 Matriks Hak Akses per Modul

| Modul / Aksi | Tamu (guest) | `editor` | `admin` |
| --- | --- | --- | --- |
| Halaman publik (semua modul terpublikasi) | ✅ Boleh | ✅ Boleh | ✅ Boleh |
| Login `/admin/login` | ✅ Boleh | — (sudah login → dashboard) | — (sudah login → dashboard) |
| Logout | ❌ Redirect ke login | ✅ Boleh | ✅ Boleh |
| Dashboard `/admin` | ❌ Redirect ke login | ✅ Ringkasan terbatas (modul yang boleh dikelola) | ✅ Ringkasan lengkap |
| Berita & Pengumuman (`posts`) — CRUD | ❌ | ✅ Boleh | ✅ Boleh |
| Paket Wisata Edukasi (`tour_packages`) — CRUD | ❌ | ✅ Boleh | ✅ Boleh |
| Galeri Wisata Edukasi (`tour_galleries`) — CRUD | ❌ | ✅ Boleh | ✅ Boleh |
| Hero Slider (`hero_slides`) — CRUD | ❌ | ⛔ **403** | ✅ Boleh |
| Halaman Profil: Sambutan & Visi-Misi (`pages`) | ❌ | ⛔ **403** | ✅ Boleh |
| Program Studi (`study_programs`) — CRUD | ❌ | ⛔ **403** | ✅ Boleh |
| Fasilitas (`facilities`) — CRUD | ❌ | ⛔ **403** | ✅ Boleh |
| Testimoni (`testimonials`) — CRUD | ❌ | ⛔ **403** | ✅ Boleh |
| Tautan Situs (`site_links`) — CRUD | ❌ | ⛔ **403** | ✅ Boleh |
| Manajemen Pengguna (`users`) — CRUD | ❌ | ⛔ **403** | ✅ Boleh |

### 3.3 Aturan Otorisasi (Wajib)

1. **Tamu** yang mengakses rute ber-middleware `auth` diarahkan ke `/admin/login` (HTTP 302).
2. **Editor** yang mengakses rute terlarang dengan metode GET/POST/PUT/PATCH/DELETE **wajib mendapatkan HTTP 403** (`abort(403)`), bukan 404, bukan redirect, dan bukan pesan sukses. Ini berlaku untuk seluruh aksi (index, create, store, show, edit, update, destroy) pada modul: `users`, `hero_slides`, `pages`, `study_programs`, `facilities`, `testimonials`, `site_links`.
3. Penegakan otorisasi menggunakan **Policy/Gate** per model dan/atau middleware role (mis. `EnsureUserHasRole`), bukan hanya menyembunyikan menu di tampilan. Menu yang tidak boleh diakses tidak ditampilkan bagi `editor`, tetapi perlindungan server tetap menjadi penentu.
4. Role disimpan pada kolom `users.role` bertipe string dengan nilai yang diizinkan `admin` atau `editor` (default `editor`). Nilai lain ditolak oleh validasi.
5. **Perlindungan akun admin:**
   - Admin tidak dapat menghapus akunnya sendiri yang sedang login.
   - Admin tidak dapat menurunkan role atau menghapus akun admin aktif terakhir (sistem menolak dengan pesan validasi).
   - Password pengguna selalu di-hash (cast `hashed` / `Hash::make`), tidak pernah disimpan atau ditampilkan sebagai teks biasa.
   - Saat membuat pengguna, password wajib; saat memperbarui, password opsional (kosong = tidak berubah).

### 3.4 Autentikasi & Pembatasan Percobaan Login

- Form login: `email` + `password` + opsi `remember`.
- Login memakai `Auth::attempt()` dengan regenerasi session (`session()->regenerate()`).
- **Rate limit:** maksimal **5 percobaan gagal per kombinasi email + IP dalam 60 detik**. Percobaan ke-6 sebelum jendela berakhir ditolak dengan pesan *"Terlalu banyak percobaan login. Silakan coba lagi dalam N detik."* (HTTP 429 atau redirect kembali dengan error validasi + header `Retry-After`). Implementasi: `RateLimiter` / middleware `throttle` pada `POST /admin/login`. Penghitung di-reset setelah login berhasil.
- Logout: `POST /admin/logout`, invalidasi session dan regenerasi token CSRF.
- Semua form admin wajib menyertakan `@csrf`.

## 4. Peta Rute & Navigasi

### 4.1 Rute Publik

| Method | URI | Name | Keterangan |
| --- | --- | --- | --- |
| GET | `/` | `home` | Beranda |
| GET | `/profil` | `profil.index` | Profil institusi: sejarah, sambutan direktur, visi-misi |
| GET | `/profil/{slug}` | `profil.show` | Halaman profil (`sambutan` atau `visi-misi`); slug lain → 404 |
| GET | `/program-studi` | `program-studi.index` | Daftar program studi |
| GET | `/program-studi/{slug}` | `program-studi.show` | Detail program studi |
| GET | `/fasilitas` | `fasilitas.index` | Daftar fasilitas praktik (Edotel, Lab Kuliner, dll.) |
| GET | `/fasilitas/{slug}` | `fasilitas.show` | Detail fasilitas |
| GET | `/berita` | `berita.index` | Daftar berita & pengumuman (`q`, `type`, `category`, `page`) |
| GET | `/pengumuman` | `pengumuman.index` | Daftar khusus pengumuman (alias filter `type=announcement`) |
| GET | `/berita/{slug}` | `berita.show` | Detail berita/pengumuman |
| GET | `/paket-wisata` | `paket-wisata.index` | Katalog Paket Wisata Edukasi |
| GET | `/paket-wisata/{slug}` | `paket-wisata.show` | Detail Paket Wisata Edukasi |
| GET | `/galeri-wisata` | `galeri-wisata.index` | Galeri Wisata Edukasi |

Semua rute publik hanya menampilkan data dengan `is_published = true` (dan `is_active = true` untuk hero/testimoni, serta `published_at <= now()` atau `null` untuk berita).

### 4.2 Rute Admin (prefix `/admin`, name prefix `admin.`)

| Method | URI | Name | Middleware | Modul |
| --- | --- | --- | --- | --- |
| GET | `/admin/login` | `admin.login` | `guest` | Form login |
| POST | `/admin/login` | `admin.login.store` | `guest`, rate limit 5/menit | Proses login |
| POST | `/admin/logout` | `admin.logout` | `auth` | Logout |
| GET | `/admin` | `admin.dashboard` | `auth` | Dashboard |
| — | `/admin/posts` (resource) | `admin.posts.*` | `auth`, Policy | Berita & Pengumuman (admin, editor) |
| — | `/admin/tour-packages` (resource) | `admin.tour-packages.*` | `auth`, Policy | Paket Wisata Edukasi (admin, editor) |
| — | `/admin/tour-galleries` (resource) | `admin.tour-galleries.*` | `auth`, Policy | Galeri Wisata (admin, editor) |
| — | `/admin/hero-slides` (resource) | `admin.hero-slides.*` | `auth`, role:admin | Hero Slider |
| GET/PUT | `/admin/pages`, `/admin/pages/{page}/edit` | `admin.pages.*` | `auth`, role:admin | Halaman Profil (Sambutan & Visi-Misi) |
| — | `/admin/study-programs` (resource) | `admin.study-programs.*` | `auth`, role:admin | Program Studi |
| — | `/admin/facilities` (resource) | `admin.facilities.*` | `auth`, role:admin | Fasilitas |
| — | `/admin/testimonials` (resource) | `admin.testimonials.*` | `auth`, role:admin | Testimoni |
| — | `/admin/site-links` (resource) | `admin.site-links.*` | `auth`, role:admin | Tautan Situs |
| — | `/admin/users` (resource) | `admin.users.*` | `auth`, role:admin | Manajemen Pengguna (khusus admin) |

Catatan:
- Rute `admin.pages` disediakan sebagai halaman tunggal (`index`, `edit`, `update`) untuk dua slug baku. Bila ingin resource penuh, `store`/`destroy` tetap harus menolak slug baku dan hanya mengizinkan nilai slug `sambutan`/`visi-misi`.
- Tidak ada rute registrasi publik (`/register`) dalam daftar rute.
- Semua aksi `store`, `update`, `destroy`, dan `logout` hanya menerima metode POST/PUT/PATCH/DELETE dengan CSRF.

### 4.3 Navigasi Publik

- **Navbar:** Beranda · Profil · Program Studi · Fasilitas · Berita · Pengumuman · Paket Wisata Edukasi · Galeri Wisata · tombol **Login Admin** (tautan ke `/admin/login`; jika sudah login diarahkan ke dashboard).
- **Footer:** identitas kampus (nama, alamat, telepon, email, jam layanan), tautan cepat, kategori "Sistem Informasi Terkait" dari `site_links`, media sosial, hak cipta.

---

## 5. Fitur Publik Wajib

### 5.1 Beranda (`/`)

| No | Bagian | Sumber Data | Perilaku |
| --- | --- | --- | --- |
| 1 | **Hero slider** | `hero_slides` aktif, urut `sort_order` | Carousel gambar penuh dengan judul, subjudul, tombol CTA (`cta_text`, `cta_url`); slide otomatis & navigasi manual; hanya slide `is_active` |
| 2 | **Sambutan direktur** | `pages` slug `sambutan` | Foto, judul, ringkasan sambutan, tautan "Baca selengkapnya" ke `/profil/sambutan`; identitas direktur dapat disimpan di `subtitle`/konten |
| 3 | **Highlight paket wisata edukasi** | `tour_packages` terbit, `is_featured` diutamakan, maks. 3–6 kartu | Kartu berisi cover, kategori, judul, destinasi, durasi, harga, sisa kuota, tautan detail |
| 4 | **Berita terbaru** | `posts` terbit, urut `published_at` desc, maks. 3 | Kartu berisi thumbnail, kategori, judul, tanggal, ringkasan |
| 5 | **Pengumuman** | `posts` tipe `announcement` terbit, maks. 4–5 | Daftar ringkas dengan tanggal & tautan detail |
| 6 | **Program studi** | `study_programs` | Grid kartu (nama, jenjang, akreditasi, ringkasan) menuju detail |
| 7 | **Fasilitas unggulan** | `facilities` | Kartu/gambar Edotel, Lab Kuliner, dan fasilitas lain menuju detail |
| 8 | **Galeri wisata** | `tour_galleries` terbit, maks. 6–8 | Mosaik/grid foto dengan efek hover, tautan ke `/galeri-wisata` |
| 9 | **Testimoni** | `testimonials` aktif | Slider/daftar kutipan (nama, peran, kutipan, avatar) |
| 10 | **Footer** | `site_links`, info kampus | Informasi kampus & tautan sistem informasi eksternal |

**Kriteria terima:** seluruh bagian tampil rapi di 360 px & 1366 px; data yang tidak terbit/aktif tidak muncul; setiap tautan mengarah ke halaman yang benar.

### 5.2 Profil Institusi (`/profil`, `/profil/{slug}`)

- Halaman `/profil` memuat tiga bagian: **Sejarah Singkat**, **Visi & Misi**, dan ringkasan **Sambutan Direktur**.
- Halaman `/profil/sambutan` dan `/profil/visi-misi` menampilkan `title`, `subtitle`, `content`, dan `image` dari `pages` dengan slug masing-masing. Jika konten belum tersedia, tampilkan state kosong yang sopan (bukan error).
- **Keputusan implementasi:** karena slug `pages` dibatasi pada `sambutan` dan `visi-misi`, narasi **sejarah** ditempatkan sebagai bagian terstruktur di dalam konten halaman `visi-misi` (blok "Sejarah Singkat" sebelum Visi & Misi) atau sebagai bagian terkendali di halaman `/profil`; tidak menambah slug baru di luar ketentuan PRD. Dengan demikian sejarah & visi-misi tetap dapat diperbarui admin melalui modul Halaman Profil.

### 5.3 Program Studi (`/program-studi`, `/program-studi/{slug}`)

- **Daftar:** kartu/grid program studi: gambar, nama, jenjang (`degree_level`), akreditasi (`accreditation`), ringkasan; pencarian opsional via `q`; paginasi bila data banyak.
- **Detail (slug unik):** nama, jenjang, akreditasi, deskripsi lengkap, prospek karier (`career_prospects`), gambar; tautan ke paket wisata edukasi terkait (opsional) dan CTA informasi penerimaan.
- Slug dibuat otomatis & unik dari nama.

### 5.4 Fasilitas Praktik / Edotel & Lab Kuliner (`/fasilitas`, `/fasilitas/{slug}`)

- **Daftar:** kartu fasilitas berisi gambar, nama, lokasi, kapasitas; label khusus untuk Edotel dan Lab Kuliner.
- **Detail (slug unik):** nama, lokasi, kapasitas, deskripsi lengkap, gambar, galeri singkat (opsional).
- Contoh data awal: Edotel Nusantara, Lab Kuliner Nusantara, Lab Housekeeping, Lab Front Office, Lab Simulasi Travel.

### 5.5 Berita & Pengumuman (`/berita`, `/pengumuman`, `/berita/{slug}`)

- **Daftar:**
  - Pencarian kata kunci `q` pada judul, ringkasan, dan isi.
  - Filter `type` (`news` | `announcement`), filter `category` (nilai dari kategori terpakai), keduanya dapat digabung dengan `q`.
  - Urut `published_at` terbaru; hanya `is_published = true` dan `published_at <= now()` (atau `null`).
  - **Paginasi** (mis. 9 per halaman) dengan `withQueryString()` agar filter terjaga.
  - State kosong dengan tombol reset filter.
- **Detail (slug unik):**
  - Menampilkan badge tipe (Berita/Pengumuman), kategori, judul, penulis (`author_id`), tanggal terbit, thumbnail, isi.
  - Berita/pengumuman tidak terbit → 404.
  - Daftar berita terkait (maks. 3) dan pengumuman terbaru di sidebar.
- Halaman `/pengumuman` adalah tampilan daftar dengan filter tipe `announcement` aktif.

### 5.6 MODUL KHUSUS WAJIB — Paket Wisata Edukasi & Galeri

#### 5.6.1 Katalog Paket Wisata Edukasi (`/paket-wisata`)

- Hanya menampilkan `tour_packages` dengan `is_published = true`.
- **Pencarian** `q`: judul, destinasi, ringkasan (case-insensitive, portabel).
- **Filter kategori wisata** `category` (nilai baku): `kuliner` (Kuliner), `budaya-heritage` (Budaya & Heritage), `ekowisata` (Ekowisata), `perhotelan` (Perhotelan). Ditampilkan sebagai chip/tab.
- **Filter durasi** `duration`: mencocokkan nilai durasi baku (mis. `1 Hari`, `2 Hari 1 Malam`, `3 Hari 2 Malam`).
- **Filter harga** `price_min` dan `price_max` (Rupiah, desimal): `price >= price_min` dan `price <= price_max`. Validasi input non-negatif; nilai tidak valid diabaikan dengan aman.
- **Filter kuota** `quota_min`: menampilkan paket dengan `quota >= quota_min` (mis. "Kuota minimal 10"). Opsi cepat dapat disediakan (mis. semua, ≥ 10, ≥ 20).
- Semua filter dapat dikombinasikan dan dipertahankan saat berpindah halaman; tombol **Reset filter**.
- Urutan default: `is_featured` desc, lalu `created_at` desc (opsional `sort`: terbaru/termurah/termahal).
- **Paginasi** (mis. 9 paket per halaman) + `withQueryString()`.
- Kartu paket: cover, badge kategori, badge "Unggulan" bila `is_featured`, judul, destinasi, durasi, harga (format `Rp`), kuota tersedia, tombol "Lihat Detail".
- State kosong: ilustrasi/teks "Paket wisata edukasi tidak ditemukan" + tombol reset.

#### 5.6.2 Detail Paket Wisata Edukasi (`/paket-wisata/{slug}`)

- Route model binding berdasarkan `slug`; paket tidak terbit → 404.
- Konten wajib:
  - Breadcrumb, cover image, judul, kategori, destinasi, durasi, harga, kuota, status unggulan, ringkasan (`summary`) dan deskripsi (`description`).
  - **Itinerary** terstruktur per hari (dari `itinerary`, array `{day, title, description}`) dalam bentuk timeline.
  - **Fasilitas edukasi** (`facilities_included`, daftar item) sebagai checklist, mis. tiket masuk, pemandu edukasi, modul belajar, makan siang, transportasi, sertifikat.
  - **Informasi pemesanan / kontak edukasi:** kartu kontak (WhatsApp, email, telepon) yang diambil dari `site_links` kategori `Kontak Edukasi` atau config aplikasi; tombol CTA pemesanan (mis. tautan WhatsApp dengan teks paket) — **tanpa** payment gateway. Jika kontak belum diatur, tampilkan pesan arahan menghubungi kantor.
  - **Galeri terkait:** foto `tour_galleries` dengan `tour_package_id = id` paket dan `is_published = true`; jika kosong tampilkan fallback cover/empty state.
  - Paket lain yang terkait (kategori sama, maks. 3) — opsional.
- Metadata SEO: `<title>` dan meta description dari judul & ringkasan.

#### 5.6.3 Galeri Wisata Edukasi (`/galeri-wisata`)

- Menampilkan `tour_galleries` dengan `is_published = true`, urut terbaru.
- **Filter paket wisata:** dropdown/chip "Semua Paket" + daftar paket (`tour_package_id`); query `paket={slug}` atau `tour_package_id`. Foto dengan `tour_package_id = null` termasuk kategori "Umum" dan muncul saat filter "Semua".
- **Pratinjau lightbox:** klik foto membuka overlay gelap dengan gambar resolusi penuh, judul, caption, nama paket, tombol sebelumnya/berikutnya (dalam kelompok foto yang sedang terfilter), tutup dengan tombol X/Esc/klik latar. Implementasi dengan Alpine.js.
- Grid responsif (2 kolom di 360 px, 3–4 kolom di desktop), lazy loading gambar.
- Paginasi (mis. 12 foto per halaman) dengan `withQueryString()`, atau tombol "Muat lebih banyak" yang tetap menjaga filter.
- State kosong: "Belum ada foto galeri untuk paket ini."
- Foto yang tidak terbit tidak pernah tampil.

---

## 6. Fitur Admin Wajib

Area admin berada di prefix `/admin`, menggunakan layout terpisah (sidebar + topbar) dengan gaya yang selaras dengan situs publik (Deep Teal/Navy + aksen Warm Gold).

### 6.1 Autentikasi

- **Login** (`GET /admin/login`, `POST /admin/login`): email + password + "Ingat saya"; validasi email format & password wajib; error kredensial berbahasa Indonesia; rate limit 5 percobaan gagal/menit per email+IP (lihat 3.4); tidak ada tautan/registrasi publik; tampilan menyebutkan "Akun dikelola oleh administrator".
- **Logout** (`POST /admin/logout`): invalidasi session, redirect ke halaman login dengan pesan sukses.
- Setelah login berhasil, pengguna diarahkan ke `/admin` (dashboard). Bila sudah login lalu membuka `/admin/login`, diarahkan ke dashboard.

### 6.2 Dashboard (`/admin`)

- **Kartu statistik** (angka nyata dari basis data):
  - Berita & Pengumuman: total, jumlah terbit, jumlah draf.
  - Paket Wisata Edukasi: total, terbit, unggulan, total galeri terkait.
  - Galeri Wisata: total, terbit.
  - Program Studi, Fasilitas, Testimoni, Hero Slide, Tautan Situs: total.
  - Manajemen Pengguna (hanya `admin`): total pengguna per role.
- **Daftar terbaru:** 5 berita terakhir, 5 paket wisata terakhir (dengan status), 5 pengguna terbaru (khusus admin).
- **Aksi cepat:** tombol "Tambah Berita", "Tambah Paket Wisata", "Tambah Galeri" (sesuai hak akses).
- **Untuk `editor`:** hanya statistik & daftar modul yang boleh dikelola (posts, tour packages, tour galleries); kartu/tautan modul lain (termasuk pengguna) tidak ditampilkan dan rutenya tetap 403 bila diakses langsung.

### 6.3 Daftar Modul CRUD

| No | Modul | Tabel | Controller | Akses | Gambar (val. 2 MB) | Catatan |
| --- | --- | --- | --- | --- | --- | --- |
| 1 | Hero Slider | `hero_slides` | `Admin\HeroSlideController` | admin | `image` wajib | `sort_order` angka; `is_active` toggle; `cta_text`/`cta_url` opsional |
| 2 | Halaman Profil (Sambutan & Visi-Misi) | `pages` | `Admin\PageController` | admin | `image` opsional | Hanya slug `sambutan` & `visi-misi`; keduanya di-seed; slug tidak dapat diubah/dihapus; dapat membuat halaman hanya jika slug baku belum ada |
| 3 | Berita & Pengumuman | `posts` | `Admin\PostController` | admin, editor | `thumbnail` opsional | `type` (`news`/`announcement`), `category`, `is_published`, `published_at`; `author_id` otomatis dari pengguna login; slug unik otomatis dari judul |
| 4 | Program Studi | `study_programs` | `Admin\StudyProgramController` | admin | `image` opsional | Slug unik otomatis dari nama; `career_prospects` daftar item |
| 5 | Fasilitas | `facilities` | `Admin\FacilityController` | admin | `image` opsional | Slug unik otomatis dari nama |
| 6 | Paket Wisata Edukasi | `tour_packages` | `Admin\TourPackageController` | admin, editor | `cover_image` wajib saat membuat, opsional saat update | Slug unik otomatis; itinerary & fasilitas berupa repeatable field; kategori baku 4 nilai; filter daftar: `q`, `category`, status |
| 7 | Galeri Wisata Edukasi | `tour_galleries` | `Admin\TourGalleryController` | admin, editor | `image_path` wajib | Relasi opsional ke `tour_packages`; filter daftar paket & status |
| 8 | Testimoni | `testimonials` | `Admin\TestimonialController` | admin | `avatar` opsional | `is_active` toggle |
| 9 | Tautan Situs | `site_links` | `Admin\SiteLinkController` | admin | — | `label`, `url` (URL valid), `category`, `sort_order` |
| 10 | Manajemen Pengguna | `users` | `Admin\UserController` | **admin saja** | — | CRUD pengguna: nama, email unik, role (`admin`/`editor`), password (wajib saat create, opsional saat update); tanpa registrasi publik |

### 6.4 Ketentuan CRUD

- Semua daftar admin mendukung **pencarian** (`q`) dan/atau filter relevan serta **paginasi** (`withQueryString()`), urut terbaru/kustom.
- Semua form create/edit memuat komponen seragam: input teks, textarea, select, toggle, unggah gambar dengan pratinjau, pesan error validasi inline (bahasa Indonesia), tombol Simpan & Batal, dan konfirmasi sebelum menghapus (modal Alpine.js).
- **Notifikasi** setelah simpan/update/hapus berupa flash message sukses yang tampil di halaman.
- **Validasi** seluruh field wajib, panjang maksimum, email unik (kecuali diri sendiri saat update), URL valid, angka non-negatif (harga, kuota, sort_order), serta aturan gambar (JPG/JPEG/PNG/WEBP, maks 2 MB).
- **Slug** dihasilkan otomatis dari judul/nama dan dijamin unik; admin tidak perlu mengisi slug manual (boleh ditampilkan read-only).
- **Itinerary** paket wisata: daftar baris yang dapat ditambah/dihapus (minimal 1 baris saat menyimpan) berisi `day` (integer ≥ 1), `title`, `description`; disimpan sebagai JSON array.
- **Fasilitas edukasi**: daftar item teks yang dapat ditambah/dihapus (minimal 1 item); disimpan sebagai JSON array.
- **Galeri:** form mendukung pilih paket wisata (opsional, "Umum / tanpa paket"), judul, caption, gambar, toggle publikasi. Daftar galeri menampilkan thumbnail, judul, nama paket (atau "Umum"), status, aksi.
- **Hapus data:** konfirmasi modal → DELETE → file gambar terkait dihapus dari disk (lihat 8.3). Menghapus `tour_packages` tidak menghapus baris galeri, hanya mengosongkan relasi.
- **Hak akses di UI:** sidebar admin menampilkan menu sesuai role; namun server tetap menjadi penentu (403).
- **Manajemen Pengguna (admin):** tabel pengguna dengan kolom nama, email, role (badge), tanggal dibuat, aksi; form tambah/edit dengan pilihan role; aturan perlindungan admin (3.3 poin 5); tombol hapus dinonaktifkan untuk akun sendiri dan admin terakhir.

---

## 7. Skema Data

### 7.1 Prinsip Umum

- Semua tabel menggunakan primary key `id` (`bigIncrements`) dan `timestamps` (`created_at`, `updated_at`).
- Semua tabel kompatibel **MySQL 8+ / MariaDB** dan **PostgreSQL 13+**; pengujian dapat memakai SQLite. Tidak memakai tipe `enum` basis data, `SET`, `UNSIGNED` di raw SQL, atau fungsi vendor.
- Kolom enum-like berupa `string` dengan validasi aplikasi (`Rule::in`).
- Kolom uang `decimal(12, 2)`; boolean `boolean()`; konten panjang `longText`; struktur terstruktur `json` (cast `array` di Eloquent).
- Path gambar disimpan sebagai `string` nullable berisi path relatif pada disk `config('filesystems.default')`.
- Semua nama tabel dan kolom wajib mengikuti daftar di bawah (khususnya `tour_packages` dan `tour_galleries`).

### 7.2 `users`

Tabel bawaan Laravel ditambah kolom `role` pada migrasi terpisah (additive).

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| id | bigint PK | auto increment |
| name | string(255) | wajib |
| email | string(255) | wajib, **unique** |
| email_verified_at | timestamp nullable | bawaan Laravel |
| password | string(255) | wajib, di-hash (cast `hashed`) |
| role | string(20) | wajib, default `editor`, nilai: `admin` \| `editor`, index |
| remember_token | string(100) nullable | bawaan Laravel |
| created_at, updated_at | timestamp | |

Relasi: `posts()` hasMany (`author_id`). Tidak ada registrasi publik.

### 7.3 `tour_packages` (WAJIB)

| Kolom | Tipe | Aturan / Index |
| --- | --- | --- |
| id | bigint PK | |
| title | string(255) | wajib |
| slug | string(255) | wajib, **unique** (otomatis dari title) |
| category | string(30) | wajib, nilai: `kuliner` \| `budaya-heritage` \| `ekowisata` \| `perhotelan`; index `[category, is_published]` |
| destination | string(255) | wajib |
| duration | string(50) | wajib, label baku mis. `1 Hari`, `2 Hari 1 Malam`; index |
| price | decimal(12, 2) | wajib, ≥ 0; index |
| quota | unsignedInteger | wajib, ≥ 0; index |
| summary | text | wajib, ringkasan maks. 500 karakter |
| description | longText | wajib |
| itinerary | json | array `[{ "day": 1, "title": "...", "description": "..." }]`; minimal 1 item |
| facilities_included | json | array string, mis. `["Tiket masuk", "Pemandu edukasi"]`; minimal 1 item |
| cover_image | string(255) nullable | path disk; wajib di form create |
| is_featured | boolean | default `false`; index |
| is_published | boolean | default `false`; index |
| created_at, updated_at | timestamp | |

Relasi: `galleries()` hasMany `tour_galleries` (`tour_package_id`, `nullOnDelete`).

### 7.4 `tour_galleries`

| Kolom | Tipe | Aturan / Index |
| --- | --- | --- |
| id | bigint PK | |
| tour_package_id | bigint nullable FK → `tour_packages.id` | `nullOnDelete`; **opsional** (null = galeri umum); index `[tour_package_id, is_published]` |
| title | string(255) | wajib |
| caption | string(500) nullable | keterangan foto (tampil di lightbox) |
| image_path | string(255) | wajib, path disk |
| is_published | boolean | default `true`; index |
| created_at, updated_at | timestamp | |

Relasi: `tourPackage()` belongsTo `tour_packages` (nullable).

### 7.5 `posts` (Berita & Pengumuman)

| Kolom | Tipe | Aturan / Index |
| --- | --- | --- |
| id | bigint PK | |
| type | string(20) | wajib, nilai: `news` \| `announcement`; index `[type, is_published, published_at]` |
| category | string(50) nullable | mis. Akademik, Kemahasiswaan, Kerja Sama, Prestasi, Umum; index |
| title | string(255) | wajib |
| slug | string(255) | wajib, **unique** (otomatis dari title) |
| excerpt | text nullable | ringkasan maks. 500 karakter |
| content | longText | wajib |
| thumbnail | string(255) nullable | path disk |
| is_published | boolean | default `false`; index |
| published_at | timestamp nullable | tanggal terbit; diisi otomatis saat pertama kali diterbitkan bila kosong |
| author_id | bigint FK → `users.id` | `restrictOnDelete`/`nullOnDelete` sesuai kebijakan (lihat 8.4); index |
| created_at, updated_at | timestamp | |

Relasi: `author()` belongsTo `User`.

### 7.6 `pages` (Halaman Profil)

| Kolom | Tipe | Aturan / Index |
| --- | --- | --- |
| id | bigint PK | |
| slug | string(100) | wajib, **unique**; hanya `sambutan` \| `visi-misi` |
| title | string(255) | wajib |
| subtitle | string(255) nullable | |
| content | longText | wajib |
| image | string(255) nullable | path disk |
| created_at, updated_at | timestamp | |

Data awal wajib di-seed: `sambutan` (Sambutan Direktur) dan `visi-misi` (Visi & Misi). Konten `content` dapat berupa HTML tepercaya dari admin (ditampilkan dengan hati-hati) atau teks terstruktur; minimal mendukung paragraf.

### 7.7 `study_programs`

| Kolom | Tipe | Aturan / Index |
| --- | --- | --- |
| id | bigint PK | |
| name | string(255) | wajib |
| slug | string(255) | wajib, **unique** (otomatis dari name) |
| degree_level | string(30) | wajib, mis. `D3`, `D4`, `Sarjana Terapan` |
| accreditation | string(30) | wajib, mis. `Baik Sekali`, `Unggul`, `A` |
| summary | text nullable | ringkasan maks. 500 karakter |
| description | longText | wajib |
| career_prospects | json nullable | array string, mis. `["Front Office Supervisor", ...]` |
| image | string(255) nullable | path disk |
| created_at, updated_at | timestamp | |

Relasi (opsional): `tourPackages()` belongsToMany tidak wajib; bila tidak dibuat, tidak ada tabel pivot tambahan.

### 7.8 `facilities`

| Kolom | Tipe | Aturan / Index |
| --- | --- | --- |
| id | bigint PK | |
| name | string(255) | wajib |
| slug | string(255) | wajib, **unique** (otomatis dari name) |
| location | string(255) | wajib |
| capacity | unsignedInteger nullable | kapasitas orang |
| description | longText | wajib |
| image | string(255) nullable | path disk |
| created_at, updated_at | timestamp | |

### 7.9 `hero_slides`

| Kolom | Tipe | Aturan / Index |
| --- | --- | --- |
| id | bigint PK | |
| title | string(255) | wajib |
| subtitle | text nullable | |
| image | string(255) | wajib |
| cta_text | string(100) nullable | |
| cta_url | string(255) nullable | URL internal/eksternal valid |
| sort_order | unsignedInteger | default `0`; index `[is_active, sort_order]` |
| is_active | boolean | default `true` |
| created_at, updated_at | timestamp | |

### 7.10 `testimonials`

| Kolom | Tipe | Aturan / Index |
| --- | --- | --- |
| id | bigint PK | |
| name | string(255) | wajib |
| role_title | string(255) nullable | jabatan/peran, mis. "Alumni D4 Manajemen Perhotelan" |
| quote | text | wajib |
| avatar | string(255) nullable | path disk |
| is_active | boolean | default `true`; index |
| created_at, updated_at | timestamp | |

### 7.11 `site_links`

| Kolom | Tipe | Aturan / Index |
| --- | --- | --- |
| id | bigint PK | |
| label | string(255) | wajib |
| url | string(500) | wajib, URL valid (http/https) |
| category | string(50) | wajib, mis. `Sistem Informasi`, `Tautan Cepat`, `Kontak Edukasi`; index |
| sort_order | unsignedInteger | default `0`; index |
| created_at, updated_at | timestamp | |

Contoh isi: SIAKAD, E-Learning, Perpustakaan, Portal Alumni (kategori `Sistem Informasi`); kontak edukasi WhatsApp/email/telepon (kategori `Kontak Edukasi`) dipakai halaman detail paket wisata. Tautan eksternal dibuka dengan `target="_blank" rel="noopener noreferrer"`.

---

## 8. Aturan Bisnis

### 8.1 Publikasi & Visibilitas

- Konten dengan `is_published = false` tidak pernah tampil di halaman publik, daftar, maupun pencarian; akses langsung ke detail via slug mengembalikan **404**.
- Berita/pengumuman dianggap terbit bila `is_published = true` **dan** (`published_at` null atau `published_at <= now()`).
- Saat `is_published` diubah menjadi `true` dan `published_at` kosong, isi otomatis dengan waktu sekarang. Saat diubah menjadi draf, `published_at` dipertahankan.
- Hero slide & testimoni hanya tampil bila `is_active = true`.
- Galeri hanya tampil bila `is_published = true`; jika paket terkait tidak terbit, foto galeri berelasi tetap boleh tampil di halaman galeri (filter paket menampilkan nama paket), namun tautan ke detail paket tidak diaktifkan.
- Halaman profil `sambutan` & `visi-misi` selalu tersedia setelah seeder dijalankan.

### 8.2 Slug

- Sumber slug: `title` (posts, tour_packages, pages) atau `name` (study_programs, facilities).
- Algoritma: `Str::slug()` → bila kosong gunakan fallback `konten`/`item`; bila sudah ada, tambahkan `-2`, `-3`, dst. hingga unik. Panjang maksimum 255; potong basis sebelum sufiks bila perlu.
- Slug tidak diubah otomatis saat judul diedit (menjaga URL stabil), kecuali admin secara eksplisit memilih untuk membuat ulang (opsional, tidak wajib).
- `pages.slug` bersifat tetap (`sambutan`, `visi-misi`) dan tidak melalui generator.

### 8.3 Media & Unggahan

- Field gambar: hero `image`; pages `image`; posts `thumbnail`; study_programs `image`; facilities `image`; tour_packages `cover_image`; tour_galleries `image_path`; testimonials `avatar`.
- Validasi: file gambar, `mimes:jpg,jpeg,png,webp`, ukuran **maksimal 2 MB (2048 KB)**. Pesan validasi berbahasa Indonesia.
- Penyimpanan memakai `Storage::disk(config('filesystems.default'))`. Direktori terorganisasi, mis. `hero/{uuid}.jpg`, `posts/{uuid}.jpg`, `packages/{uuid}.jpg`, `galleries/{uuid}.jpg`, `facilities/{uuid}.jpg`, `programs/{uuid}.jpg`, `testimonials/{uuid}.jpg`, `pages/{uuid}.jpg`.
- Yang disimpan di basis data hanya **path relatif** (mis. `packages/abc.jpg`), bukan URL penuh.
- **Update:** jika ada file baru, simpan file baru, perbarui kolom, lalu hapus file lama (hanya jika path lama tidak kosong dan berbeda dari path baru). Jika tidak ada file baru, path lama dipertahankan.
- **Delete:** hapus file dari disk sebelum/sesudah record dihapus (gunakan transaksi/observer/service; kegagalan menghapus file tidak boleh menyebabkan data setengah terhapus — catat log).
- **Disk `public` lokal:** `.env` `FILESYSTEM_DISK=public`, jalankan `php artisan storage:link`; URL via `Storage::disk('public')->url($path)` → `/storage/...`.
- **Disk `s3` (Supabase Storage):** `.env` `FILESYSTEM_DISK=s3` dengan `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_ENDPOINT`, `AWS_USE_PATH_STYLE_ENDPOINT=true` (sesuai dokumentasi Supabase S3). Bucket diatur public-read untuk gambar; URL via `Storage::disk('s3')->url($path)`.
- Tidak ada kredensial storage di kode; hanya di `.env`. `.env.example` mencantumkan nama variabel tanpa nilai rahasia.
- Thumbnail/pratinjau di panel admin memakai helper URL yang sama.

### 8.4 Relasi & Penghapusan

| Aksi | Dampak |
| --- | --- |
| Hapus `tour_packages` | `cover_image` dihapus dari disk; baris `tour_galleries` terkait **tetap ada** dengan `tour_package_id = null` (galeri umum); file foto galeri tidak dihapus |
| Hapus `tour_galleries` | `image_path` dihapus dari disk |
| Hapus `posts` | `thumbnail` dihapus dari disk |
| Hapus `users` | Ditolak untuk akun sendiri & admin terakhir. Jika pengguna masih memiliki `posts`, transaksi memindahkan `author_id` ke admin yang melakukan penghapusan (atau ditolak dengan pesan jelas) sebelum penghapusan |
| Hapus `hero_slides`, `study_programs`, `facilities`, `testimonials` | File gambar terkait dihapus dari disk |
| Hapus `site_links` | Hapus baris |
| Hapus `pages` | Slug baku tidak dapat dihapus; bila resource penuh diimplementasikan, hanya halaman non-baku yang boleh dihapus |

### 8.5 Format Tampilan

- Harga: format Rupiah tanpa desimal bila bulat, mis. `Rp 1.250.000` (menggunakan number_format / helper).
- Tanggal: format Indonesia, mis. `29 Desember 2026` (Carbon `translatedFormat` dengan locale `id`).
- Label kategori paket: `kuliner` → **Kuliner**, `budaya-heritage` → **Budaya & Heritage**, `ekowisata` → **Ekowisata**, `perhotelan` → **Perhotelan**.
- Label tipe berita: `news` → **Berita**, `announcement` → **Pengumuman**.
- Pesan validasi & flash message menggunakan bahasa Indonesia.

### 8.6 Keamanan Aplikasi

- CSRF aktif untuk seluruh form non-GET.
- Semua input admin divalidasi pada Form Request (server-side); validasi HTML5 hanya pelengkap.
- Otorisasi ditegakkan di server (Policy/middleware): tamu → redirect login; editor pada modul terlarang → **403**.
- Rate limit login (5 percobaan gagal / 60 detik / email+IP) + regeneration session.
- Password di-hash (bcrypt/argon sesuai konfigurasi Laravel), tidak pernah di-log.
- Mass assignment dilindungi `$fillable` eksplisit; route model binding berdasarkan `slug` untuk konten publik.
- Output Blade di-escape; konten HTML dari panel admin hanya berasal dari pengguna tepercaya.
- Tidak ada registrasi publik, tidak ada endpoint debug/phpinfo, `APP_DEBUG=false` di produksi.
- Unggahan hanya tipe gambar yang diizinkan; nama file diacak (UUID); tidak memercayai nama file asli.

---

## 9. Kebutuhan Non-Fungsional & Media

### 9.1 Stack & Arsitektur

- **Laravel 13** (PHP ≥ 8.3), pola MVC, Blade templating.
- **Tailwind CSS** (v4) dan **Alpine.js** dibundel melalui **Vite** (`@vite`), **tanpa CDN** (tidak ada `<script>`/`<link>` eksternal ke CDN; font self-hosted atau font stack sistem).
- Alpine.js wajib ditambahkan sebagai dependency npm dan diinisialisasi di `resources/js/app.js` (dipakai untuk menu mobile, lightbox galeri, dropdown, modal konfirmasi hapus, repeatable form itinerary).
- Struktur kode: controller publik & admin terpisah, Form Request, Policy, service untuk storage & slug, view terkomponen (`layouts`, `components`, halaman publik & admin).
- Konfigurasi lingkungan melalui `.env` + `config/`; tidak ada kredensial hardcode di repositori.

### 9.2 Validasi & Keamanan (ringkasan teknis)

- Form Request untuk semua aksi create/update (termasuk aturan `unique` yang mengabaikan record saat update, `Rule::in` untuk enum-like, validasi array itinerary/fasilitas).
- CSRF token di semua form; `@method` untuk PUT/PATCH/DELETE.
- Password cast `hashed`.
- Rate limiting login via `RateLimiter`/middleware throttle.
- Paginasi Laravel (`paginate()`) dengan `withQueryString()` di semua daftar publik & admin.
- Slug unik otomatis + unique index basis data.

### 9.3 Media & Storage

- Semua gambar melalui `Storage` disk `config('filesystems.default')` — kompatibel disk `public` lokal dan `s3` Supabase Storage.
- Format yang diterima: **JPG, JPEG, PNG, WEBP**; ukuran maksimal **2 MB**.
- Hapus file lama otomatis saat update/hapus.
- Direktori penyimpanan terpisah per modul; nama file UUID.
- Gambar publik ditampilkan dengan `loading="lazy"` (kecuali hero/LCP), `alt` deskriptif, dan rasio konsisten agar layout tidak bergeser (aspect-ratio/object-fit).
- Seeder/demo tidak menyertakan file gambar biner besar; gunakan placeholder lokal di `public/` atau biarkan kosong dengan state kosong yang rapi.

### 9.4 Responsif & Aksesibilitas

- Target lebar uji: **360 px** dan **1366 px**; layout fluid di antaranya. Tidak ada horizontal overflow.
- Navigasi mobile dapat diakses (hamburger → panel/drawer), target sentuh minimal 44×44 px.
- Kontras teks memenuhi WCAG AA (hati-hati teks emas di atas teal; gunakan untuk aksen/badge dan teks gelap di atas latar terang).
- Gambar memiliki `alt`; form memiliki `<label>`; tombol/ikon memiliki `aria-label`; fokus keyboard terlihat.
- Lightbox dapat ditutup dengan Esc; modal konfirmasi dapat difokuskan.

### 9.5 Performa & SEO

- Eager loading relasi (`with('author')`, `with('tourPackage')`) untuk menghindari N+1.
- Paginasi di semua daftar; query filter terindeks.
- Aset dioptimalkan via Vite build; gambar publik memakai lazy loading.
- Judul halaman & meta description dinamis per halaman; heading hierarkis (`h1` sekali per halaman).
- URL bersih berbasis slug; halaman 404 kustom yang ramah.

### 9.6 Portabilitas Basis Data

- Tanpa raw SQL khusus MySQL (lihat `AGENTS.md`); seluruh query melalui Eloquent/Query Builder.
- Pencarian case-insensitive memakai `whereLike(..., caseSensitive: false)` atau setara yang didukung Laravel untuk MySQL, PostgreSQL, dan SQLite.
- Filter tanggal memakai `whereDate`/`whereBetween`; agregasi statistik memakai `count()`/`groupBy` Eloquent.
- Migrasi tidak memakai `enum()` basis data; nilai dibatasi di aplikasi.
- Test dijalankan pada SQLite in-memory (default `phpunit.xml`) dan kode harus lolos tanpa perubahan.

### 9.7 Maintainability

- Kode mengikuti standar Laravel + Laravel Pint.
- Komponen Blade UI reusable (tombol, badge, input, card, empty-state, pagination) agar tampilan konsisten.
- Semua teks UI berbahasa Indonesia.
- Dokumentasi aturan pengembangan di `AGENTS.md` dipatuhi.

---

## 10. Kriteria Selesai (Definition of Done)

Proyek dinyatakan selesai apabila seluruh poin berikut terpenuhi:

### 10.1 Fungsional

- [ ] Semua halaman publik wajib tersedia dan menampilkan data dari basis data: Beranda (10 bagian), Profil, Program Studi (daftar & detail slug unik), Fasilitas (daftar & detail slug unik), Berita & Pengumuman (daftar dengan filter tipe/kategori, pencarian, paginasi; detail slug unik).
- [ ] Modul **Paket Wisata Edukasi**: katalog `/paket-wisata` dengan pencarian, filter kategori (Kuliner, Budaya & Heritage, Ekowisata, Perhotelan), durasi, harga, kuota, dan paginasi; detail `/paket-wisata/{slug}` dengan itinerary, fasilitas edukasi, info pemesanan/kontak edukasi, dan foto galeri terkait.
- [ ] Halaman `/galeri-wisata` dengan filter paket wisata dan pratinjau lightbox.
- [ ] Footer memuat informasi kampus & tautan sistem informasi terkait.
- [ ] Login admin tanpa registrasi publik + rate limit percobaan login; logout berfungsi.
- [ ] Dashboard admin menampilkan ringkasan statistik nyata.
- [ ] CRUD lengkap berfungsi untuk: Hero Slider, Halaman Profil (Sambutan & Visi-Misi), Berita & Pengumuman, Program Studi, Fasilitas, Paket Wisata Edukasi (`tour_packages`), Galeri Wisata Edukasi (`tour_galleries`), Testimoni, Tautan Situs, dan Manajemen Pengguna (`users`, khusus admin).
- [ ] `admin` memiliki akses penuh; `editor` hanya dapat mengelola Berita/Pengumuman, Paket Wisata Edukasi, dan Galeri Wisata; `editor` ditolak **HTTP 403** pada Manajemen Pengguna dan modul master lainnya.
- [ ] Konten yang disimpan admin/editor langsung tampil di halaman publik sesuai aturan publikasi.

### 10.2 Non-Fungsional & Kualitas

- [ ] Tampilan responsif & rapi pada lebar **360 px** dan **1366 px** (tanpa horizontal scroll, navigasi mobile berfungsi).
- [ ] Laravel 13, Blade, Tailwind CSS & Alpine.js melalui Vite; **tanpa CDN**.
- [ ] Validasi server memakai Form Request; CSRF aktif; password di-hash; paginasi; slug unik otomatis.
- [ ] Unggahan gambar memakai `Storage` dengan `config('filesystems.default')`, format JPG/JPEG/PNG/WEBP maks **2 MB**, file lama otomatis terhapus saat update/hapus.
- [ ] Skema dan query portabel MySQL & PostgreSQL (tanpa raw SQL khusus MySQL).
- [ ] Tidak ada kredensial hardcode; `.env.example` lengkap tanpa rahasia.
- [ ] **Minimal 5 feature test lulus** (`php artisan test`), termasuk pembuktian `editor` ditolak `403` pada manajemen pengguna. Target keseluruhan: seluruh test di bagian 11 lulus.
- [ ] `npm run build` sukses tanpa error.

---

## 11. Rencana Pengujian

Pengujian utama berupa **feature test** Laravel (`tests/Feature`) menggunakan `RefreshDatabase`, `Storage::fake()`, factory, dan `actingAs()`. Nama test dapat disesuaikan, tetapi skenario dan ekspektasinya wajib tercakup.

### 11.1 Test Wajib (Prioritas P0 — minimal 5 lulus)

| # | Skenario | Langkah Kunci | Ekspektasi |
| --- | --- | --- | --- |
| 1 | **Halaman publik menampilkan konten terbit** | Seed/buat 1 paket terbit, 1 paket draf, 1 berita terbit, 1 berita draf, 1 program studi; akses `/`, `/paket-wisata`, `/berita` | Status 200; konten terbit tampil; konten draf tidak tampil; akses `/paket-wisata/{slug-draf}` → 404 |
| 2 | **Tamu diarahkan ke login** | GET `/admin`, `/admin/users`, `/admin/tour-packages` tanpa login | Redirect ke `/admin/login` (302) |
| 3 | **Editor ditolak 403 pada manajemen pengguna & modul master** | `actingAs(editor)`; akses `/admin/users` (index/create/store/edit/update/destroy) dan `/admin/hero-slides`, `/admin/pages`, `/admin/study-programs`, `/admin/facilities`, `/admin/testimonials`, `/admin/site-links` | **403** untuk semua; `editor` tetap boleh mengakses `/admin/posts`, `/admin/tour-packages`, `/admin/tour-galleries` (200) |
| 4 | **Admin mengelola pengguna; password di-hash** | `actingAs(admin)`; POST `/admin/users` dengan nama, email, role `editor`, password; lalu cek DB & `Hash::check` | User tersimpan dengan role `editor`; password tidak sama dengan plaintext dan lolos `Hash::check`; halaman index 200 |
| 5 | **CRUD Paket Wisata Edukasi tampil di publik** | `Storage::fake`; `actingAs(admin/editor)`; POST `/admin/tour-packages` dengan data lengkap + cover image valid; lalu GET `/paket-wisata` dan `/paket-wisata/{slug}` | Redirect + data tersimpan (slug otomatis unik, itinerary/fasilitas tersimpan sebagai array, file ada di disk); halaman publik 200 menampilkan judul, itinerary, fasilitas |
| 6 | **Rate limit login** | Lakukan 5 percobaan POST `/admin/login` dengan password salah untuk email sama; percobaan ke-6 | Percobaan ke-6 ditolak dengan pesan rate limit (HTTP 429 atau redirect dengan error + `Retry-After`); tidak terautentikasi |

### 11.2 Test Tambahan yang Direkomendasikan (P1)

| # | Skenario | Ekspektasi |
| --- | --- | --- |
| 7 | Validasi unggah gambar (format salah `.exe`/`.pdf`, ukuran > 2048 KB, format valid JPG/PNG/WEBP) | Format salah & terlalu besar ditolak dengan error validasi; format valid diterima dan tersimpan di disk konfigurasi |
| 8 | File lama dihapus saat update & hapus | `Storage::fake`; update cover paket → file lama hilang, file baru ada; hapus paket → cover terhapus; galeri terkait tetap ada dengan `tour_package_id = null` |
| 9 | Slug unik otomatis | Dua berita berjudul sama → slug kedua berakhiran `-2`; tiga → `-3` |
| 10 | Filter katalog paket wisata | Query `category=ekowisata&duration=...&price_min=...&price_max=...&quota_min=...&q=...` hanya mengembalikan paket terbit yang cocok; paginasi 9 per halaman; parameter tetap di tautan halaman |
| 11 | Filter galeri & lightbox data | `/galeri-wisata?paket={slug}` hanya menampilkan galeri terbit milik paket tersebut + galeri umum pada filter "Semua"; caption & judul tersedia untuk lightbox |
| 12 | Filter & pencarian berita/pengumuman | `type=announcement`, `category`, `q`, paginasi bekerja; `/pengumuman` hanya menampilkan pengumuman |
| 13 | `admin` dapat mengakses semua modul master | Index seluruh resource admin mengembalikan 200 untuk `admin` |
| 14 | Perlindungan admin terakhir & self-delete | Admin tidak dapat menghapus dirinya sendiri / admin terakhir (redirect dengan error validasi, data tetap ada) |
| 15 | Logout | POST `/admin/logout` mengakhiri sesi; akses `/admin` kembali redirect ke login |
| 16 | Halaman profil, program studi, fasilitas detail | Data seeder tampil; slug tidak ada → 404; `pages` slug `sambutan` & `visi-misi` dapat diakses |

### 11.3 Pengujian Manual (QA)

- Cek tampilan pada viewport 360 px dan 1366 px untuk semua halaman publik dan admin (Chrome DevTools/device toolbar).
- Uji lightbox galeri (buka, next/prev, Esc, klik overlay), menu mobile, dropdown, modal hapus.
- Uji alur nyata: login admin → tambah paket + upload cover → tambah galeri terkait → cek tampil di publik → edit → hapus → cek file terhapus dari storage.
- Uji login editor → pastikan menu master tidak tampil dan URL langsung menghasilkan 403.
- Uji dengan `FILESYSTEM_DISK=public` (lokal) dan, bila tersedia, `FILESYSTEM_DISK=s3` (Supabase) untuk memastikan kompatibilitas penyimpanan.
- Cek build produksi: `npm run build`, `php artisan test`, `php artisan route:list` (tidak ada rute register).

---

## 12. Risiko & Mitigasi

| Risiko | Dampak | Mitigasi |
| --- | --- | --- |
| Query/fungsi khusus MySQL lolos ke kode | Gagal di PostgreSQL | Code review + aturan `AGENTS.md` + test di SQLite; hindari `DB::raw` |
| Berkas gambar tidak tampil di hosting/Supabase | Konten rusak | Gunakan helper URL sadar disk; dokumentasikan `storage:link` / bucket public-read di README; uji kedua disk |
| Editor mengakses modul terlarang via URL langsung | Kebocoran kontrol konten | Policy/middleware di server + feature test 403 untuk semua modul |
| Gambar terlalu besar memperlambat halaman | UX buruk | Validasi 2 MB, lazy loading, rasio gambar konsisten, kompresi aset sebelum unggah |
| Upload tanpa `enctype` / CSRF lupa | Form gagal | Komponen form standar dengan `enctype="multipart/form-data"` + `@csrf` |
| Konten draf tampil di publik | Informasi belum siap tersebar | Query scope `published()` terpusat di model + test |
| Rate limit login mengganggu admin sah | Tidak bisa login sementara | Jendela 60 detik & reset saat sukses; pesan jelas dengan sisa waktu |
| Data contoh/seed tidak realistis | Demo kurang meyakinkan | Seeder berisi konten wisata edukasi & fasilitas yang realistis (tanpa gambar biner besar) |

---

## 13. Tahapan Implementasi (Indikatif)

| Tahap | Fokus | Keluaran |
| --- | --- | --- |
| 0 | Perencanaan (dokumen ini) | `docs/PRD.md`, `AGENTS.md`, `docs/prompt-desain.md` |
| 1 | Fondasi: migrasi, model, seeder, role & auth, layout publik/admin, komponen UI, Vite + Alpine | Login/logout, rate limit, dashboard awal, skema lengkap |
| 2 | Modul publik inti | Beranda, Profil, Program Studi, Fasilitas, Berita & Pengumuman |
| 3 | Modul wajib Paket Wisata Edukasi & Galeri | Katalog, detail, galeri + lightbox |
| 4 | CRUD admin lengkap per modul + manajemen pengguna + penyimpanan media | Semua modul PRD berfungsi, upload & hapus file otomatis |
| 5 | Pengujian, QA responsif, penyempurnaan visual | ≥ 5 feature test lulus, tampilan 360/1366 rapi, build sukses |

---

## 14. Riwayat Dokumen

| Versi | Tanggal | Perubahan |
| --- | --- | --- |
| 1.0 | 29 Desember 2026 | Dokumen awal: ruang lingkup, role & hak akses, fitur publik & admin, skema data, aturan bisnis, NFR, kriteria selesai, rencana pengujian |





