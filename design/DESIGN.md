# Design System — Portal Politeknik Pariwisata Nusantara

- **Proyek Stitch:** `poltekpar-nusantara` (`projects/4308686128986777914`)
- **Design System Stitch:** `Portal Poltekpar Nusantara — Modern Hospitality Academic` (`assets/canvas_node_node_9410484500435162249`)
- **Arah Visual:** *Modern Hospitality Academic* — memadukan ketelitian institusi pendidikan vokasi dengan kehangatan dan keanggunan industri perhotelan serta pariwisata Indonesia.
- **Proporsi Warna:** 60% netral Ivory & Putih (`#F8F5EF` / `#FFFFFF`), 30% Deep Teal/Navy (`#0F3D3E`), dan 10% Warm Gold (`#D4A017`) sebagai aksen terukur.
- **Mode Tampilan:** Tema terang (*light mode*) yang lapang untuk seluruh halaman publik maupun panel admin.

---

## 1. Inventaris Berkas Ekspor (`design/`)

Seluruh layar hasil ekspor dari proyek Stitch `poltekpar-nusantara` tersedia dalam format HTML dan tangkapan layar PNG, ditambah thumbnail proyek (`design/project-thumbnail.jpg`) serta komponen kanonik (`design/components/`).

### 1.1 Layar Publik (14 Frame — Desktop & Mobile)

| Layar | HTML | Tangkapan Layar | Ukuran Kanvas |
| :--- | :--- | :--- | :--- |
| Beranda (Desktop) | `design/publik-beranda-1366.html` | `design/publik-beranda-1366.png` | `1366 x 5505` |
| Beranda (Mobile) | `design/publik-beranda-360.html` | `design/publik-beranda-360.png` | `390 x 2579` |
| Katalog Paket Wisata (Desktop) | `design/publik-katalog-paket-wisata-1366.html` | `design/publik-katalog-paket-wisata-1366.png` | `1366 x 1707` |
| Katalog Paket Wisata (Mobile) | `design/publik-katalog-paket-wisata-360.html` | `design/publik-katalog-paket-wisata-360.png` | `390 x 922` |
| Detail Paket Wisata (Desktop) | `design/publik-detail-paket-wisata-1366.html` | `design/publik-detail-paket-wisata-1366.png` | `1366 x 2236` |
| Detail Paket Wisata (Mobile) | `design/publik-detail-paket-wisata-360.html` | `design/publik-detail-paket-wisata-360.png` | `390 x 1110` |
| Galeri Wisata + Lightbox (Desktop) | `design/publik-galeri-wisata-lightbox-1366.html` | `design/publik-galeri-wisata-lightbox-1366.png` | `1366 x 1024` |
| Galeri Wisata + Lightbox (Mobile) | `design/publik-galeri-wisata-lightbox-360.html` | `design/publik-galeri-wisata-lightbox-360.png` | `390 x 1364` |
| Profil Institusi (Desktop) | `design/publik-profil-institusi-1366.html` | `design/publik-profil-institusi-1366.png` | `1366 x 1184` |
| Profil Institusi (Mobile) | `design/publik-profil-institusi-360.html` | `design/publik-profil-institusi-360.png` | `390 x 1362` |
| Daftar Berita & Pengumuman (Desktop) | `design/publik-daftar-berita-pengumuman-1366.html` | `design/publik-daftar-berita-pengumuman-1366.png` | `1280 x 1230` |
| Daftar Berita & Pengumuman (Mobile) | `design/publik-daftar-berita-pengumuman-360.html` | `design/publik-daftar-berita-pengumuman-360.png` | `390 x 1525` |
| Detail Berita & Pengumuman (Desktop) | `design/publik-detail-berita-pengumuman-1366.html` | `design/publik-detail-berita-pengumuman-1366.png` | `1280 x 1554` |
| Detail Berita & Pengumuman (Mobile) | `design/publik-detail-berita-pengumuman-360.html` | `design/publik-detail-berita-pengumuman-360.png` | `390 x 1056` |

### 1.2 Layar Admin (11 Frame — Desktop & Mobile)

| Layar | HTML | Tangkapan Layar | Ukuran Kanvas |
| :--- | :--- | :--- | :--- |
| Login Admin (Desktop) | `design/admin-login-1366.html` | `design/admin-login-1366.png` | `1366 x 1024` |
| Login Admin (Mobile) | `design/admin-login-360.html` | `design/admin-login-360.png` | `390 x 884` |
| Dashboard Admin (Desktop) | `design/admin-dashboard-1366.html` | `design/admin-dashboard-1366.png` | `1366 x 1024` |
| Dashboard Admin (Mobile) | `design/admin-dashboard-360.html` | `design/admin-dashboard-360.png` | `390 x 884` |
| CRUD Paket Wisata — Daftar (Desktop) | `design/admin-crud-paket-daftar-1366.html` | `design/admin-crud-paket-daftar-1366.png` | `1366 x 1024` |
| CRUD Paket Wisata — Daftar (Mobile) | `design/admin-crud-paket-daftar-360.html` | `design/admin-crud-paket-daftar-360.png` | `390 x 884` |
| Form Tambah/Edit Paket Wisata (Desktop) | `design/admin-form-paket-wisata-1366.html` | `design/admin-form-paket-wisata-1366.png` | `1366 x 1306` |
| Form Tambah/Edit Paket Wisata (Mobile) | `design/admin-form-paket-wisata-360.html` | `design/admin-form-paket-wisata-360.png` | `390 x 1170` |
| CRUD Berita & Pengumuman (Desktop) | `design/admin-crud-berita-pengumuman-1366.html` | `design/admin-crud-berita-pengumuman-1366.png` | `1366 x 1024` |
| CRUD Galeri Wisata (Desktop) | `design/admin-crud-galeri-wisata-1366.html` | `design/admin-crud-galeri-wisata-1366.png` | `1366 x 1024` |
| Manajemen Pengguna — Khusus Admin (Desktop) | `design/admin-manajemen-pengguna-1366.html` | `design/admin-manajemen-pengguna-1366.png` | `1366 x 1024` |

### 1.3 Komponen Kanonik (`design/components/`)

- `design/components/badge.html` — `badge-numeric`, `badge-status-public`, `badge-status-draft`, `badge-featured`, `badge-category`, `badge-type-berita`, `badge-type-pengumuman`, `badge-dot`
- `design/components/button.html` — `button-primary`, `button-accent`, `button-outline`, `button-destructive`, `button-primary-disabled`, `button-primary-loading`, `button-icon`, `button-with-icon`
- `design/components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- `design/components/input-field.html` — `input-field-text`, `input-field-error`, `input-field-icon`, `input-field-disabled`, `input-select`, `chip-filter-group`
- `design/components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
- `design/components/overlay-nav.html` — `toast-success`, `breadcrumb-standard`, `pagination-standard`, `modal-delete`

---

## 2. Warna (Color Tokens)

Palet warna menggunakan **Deep Teal/Navy** sebagai warna utama institusi, **Warm Gold** sebagai aksen kehormatan dan sorotan, serta latar **Ivory** yang hangat untuk keterbacaan jangka panjang.

- **Aturan Penggunaan Emas (`#D4A017`):** Hanya untuk aksen, tombol CTA sekunder/publik, badge `"Unggulan"`, ikon kecil, fokus ring, dan garis pemisah tipis. Jangan gunakan blok besar berwarna emas atau teks paragraf berwarna emas di atas latar teal.

| Token | Hex | Peran & Penggunaan |
| :--- | :--- | :--- |
| `primary` | `#0F3D3E` | Warna utama: navbar/footer publik, sidebar admin, tombol utama admin, chip aktif |
| `on-primary` | `#FFFFFF` | Teks dan ikon di atas `primary` |
| `primary-dark` | `#0A2B2C` | Overlay gradien foto hero dan banner header |
| `primary-hover` | `#1C5A5B` | State hover tombol primer & latar item menu aktif di sidebar admin |
| `primary-container` | `#E6F0EF` | Tint lembut teal untuk badge kategori, badge tipe `Berita`, latar ikon metrik |
| `on-primary-container` | `#0F3D3E` | Teks di atas `primary-container` |
| `accent` | `#D4A017` | Aksen Warm Gold: CTA publik, garis menu aktif, fokus ring (`ring-accent`), ikon bintang |
| `on-accent` | `#172121` | Teks gelap kontras tinggi di atas tombol `accent` |
| `accent-hover` | `#A67C0F` | State hover tombol `accent` atau aksen teks emas di latar terang |
| `accent-container` | `#F3E3B5` | Tint lembut emas untuk badge `Unggulan` dan badge tipe `Pengumuman` |
| `on-accent-container` | `#172121` | Teks di atas `accent-container` |
| `background` | `#F8F5EF` | Latar halaman utama (Ivory hangat) pada publik maupun workspace admin |
| `on-background` | `#172121` | Teks utama di atas `background` |
| `surface` | `#FFFFFF` | Permukaan kartu, tabel, topbar admin, input form, dan modal |
| `on-surface` | `#172121` | Teks judul & isi utama di atas `surface` |
| `surface-subtle` | `#F3EFE6` | Header tabel (`thead`), badge `Draf`, dan input `disabled` |
| `on-surface-variant` | `#5B6B6A` | Teks sekunder, meta tanggal/durasi, hint form, breadcrumb non-aktif |
| `outline` | `#E4DFD3` | Border kartu, pemisah tabel (`divide-outline`), garis pembatas halus |
| `outline-strong` | `#C7C0B0` | Border default field input, select, checkbox, dan tombol batal |
| `success` | `#2E7D5B` | Indikator sukses, toast berhasil, ikon checklist fasilitas |
| `on-success` | `#FFFFFF` | Teks di atas `success` |
| `success-container` | `#E3F2EB` | Latar badge status `Publik` |
| `on-success-container` | `#1D523B` | Teks badge status `Publik` |
| `warning` | `#A26B1C` | Ikon & teks peringatan (mis. rate limit / kuota terbatas) |
| `warning-container` | `#FEF3C7` | Latar banner peringatan |
| `on-warning-container` | `#784E10` | Teks banner peringatan |
| `error` | `#B42318` | Border input invalid, pesan validasi error, tombol destruktif (`Hapus`) |
| `on-error` | `#FFFFFF` | Teks tombol destruktif & badge numerik error |
| `error-container` | `#FEE4E2` | Latar banner error login & hover tombol ikon hapus |
| `on-error-container` | `#7A160E` | Teks di atas `error-container` |
| `info` | `#2563EB` | Informasi sistem & tautan bantu |
| `on-info` | `#FFFFFF` | Teks di atas `info` |
| `info-container` | `#EFF6FF` | Latar informasi |
| `on-info-container` | `#1E40AF` | Teks di atas `info-container` |

---

## 3. Tipografi (Typography Scale)

Memadukan serif editorial (**Playfair Display**) untuk judul dan angka statistik utama dengan sans-serif humanis (**Plus Jakarta Sans**) untuk navigasi, formulir, tabel, dan teks isi.

> **Catatan Implementasi Laravel + Vite:** Jangan gunakan CDN. Bundel font secara lokal (atau sediakan fallback serif/sans sistem yang setara di `@theme` `resources/css/app.css`). Gunakan `tabular-nums` untuk seluruh nominal harga (`Rp 1.250.000`), kuota peserta, nomor paginasi, dan angka metrik dashboard.

| Token | Font Family | Ukuran | Line Height | Weight | Letter Spacing | Penggunaan |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `display-lg` | `Playfair Display`, serif | `56px` | `64px` | `700` | `-0.5px` | Headline utama Hero Beranda (Desktop) |
| `display-lg-mobile` | `Playfair Display`, serif | `32px` | `40px` | `700` | `-0.25px` | Headline utama Hero Beranda (Mobile `360px`) |
| `headline-lg` | `Playfair Display`, serif | `40px` | `48px` | `700` | `-0.25px` | Judul halaman (`H1`) pada banner/detail publik (Desktop) |
| `headline-lg-mobile` | `Playfair Display`, serif | `28px` | `36px` | `700` | `0px` | Judul halaman (`H1`) pada mobile |
| `headline-md` | `Playfair Display`, serif | `32px` | `40px` | `600` | `0px` | Judul section (`H2`), judul halaman admin, angka kartu statistik |
| `headline-sm` | `Playfair Display`, serif | `24px` | `32px` | `600` | `0px` | Subjudul besar, nominal harga paket (`Rp 1.250.000`) |
| `title-md` | `Plus Jakarta Sans`, sans-serif | `18px` | `26px` | `600` | `0px` | Judul kartu paket/berita/prodi, judul panel form & modal |
| `body-lg` | `Plus Jakarta Sans`, sans-serif | `16px` | `26px` | `400` | `0px` | Paragraf isi artikel & deskripsi paket (lebar baca maks. `720px`) |
| `body-md` | `Plus Jakarta Sans`, sans-serif | `14px` | `22px` | `400` | `0px` | Ringkasan kartu, sel tabel, nilai input, teks bantuan/error form |
| `label-lg` | `Plus Jakarta Sans`, sans-serif | `14px` | `20px` | `600` | `0.1px` | Teks tombol CTA, label field form, item navigasi utama |
| `label-sm` | `Plus Jakarta Sans`, sans-serif | `12px` | `16px` | `600` | `0.5px` | Eyebrow section (`uppercase tracking-wider`), teks badge, header kolom tabel |

---

## 4. Tata Letak & Jarak (Layout & Spacing)

- **Container Publik:** Maksimal `1240px` (`max-w-[1240px] mx-auto`), grid 12 kolom dengan gutter `24px` di desktop dan `16px` di mobile (`360px`–`390px`).
- **Layout Admin:** Sidebar kiri tetap `260px` berlatar `primary` (`#0F3D3E`) di desktop (menjadi drawer di mobile), topbar putih setinggi `72px` dengan `border-b border-outline`, dan area konten `flex-1` berlatar `background` (`#F8F5EF`).
- **Target Sentuh & Responsivitas:** Seluruh elemen interaktif (tombol, input, select, chip, paginasi, item menu) wajib memiliki tinggi minimal `44px` (`min-h-[44px]`). Pada lebar `360px`, tidak boleh terjadi horizontal overflow; tabel admin bertransformasi menjadi kartu atau dibungkus kontainer responsif yang rapi.

### Skala Jarak (8px Rhythm)

| Token | Nilai | Penggunaan Umum |
| :--- | :--- | :--- |
| `xs` | `4px` | Jarak internal badge, jarak label ke input (`gap-xs`) |
| `sm` | `8px` | Jarak ikon ke teks tombol (`gap-sm`), padding vertikal tombol kecil |
| `md` | `16px` | Gutter mobile (`px-md`), jarak antar field form (`gap-md`) |
| `lg` | `24px` | Gutter grid desktop (`gap-lg`), padding internal kartu (`p-lg`) |
| `xl` | `32px` | Padding area utama admin (`p-xl`), jarak antar kolom form (`gap-xl`) |
| `2xl` | `48px` | Padding kiri input berikon (`pl-2xl`), spasi blok besar |
| `3xl` | `64px` | Pemisah vertikal blok hero/footer |
| `section-desktop` | `88px` | Padding vertikal antar-section halaman publik di desktop (`py-[88px]`) |
| `section-mobile` | `56px` | Padding vertikal antar-section halaman publik di mobile (`py-[56px]`) |

---

## 5. Bentuk, Bayangan, & Transisi (Shapes, Elevation & Motion)

### 5.1 Border Radius

| Token | Nilai | Komponen |
| :--- | :--- | :--- |
| `rounded-sm` | `8px` | Thumbnail tabel (`64x48`), kotak ikon kecil |
| `rounded-input` | `10px` | Input teks, select, textarea, kotak pencarian |
| `rounded` (`DEFAULT`) | `12px` | Semua varian tombol, item navigasi sidebar, tombol paginasi |
| `rounded-lg` | `16px` | Semua kartu publik/admin, tabel wrapper, dropzone media, modal, foto galeri |
| `rounded-full` | `9999px` | Badge status/kategori/tipe, chip filter, avatar bulat, tombol ikon bulat |

### 5.2 Bayangan & Overlay

- **Shadow Kartu & Tabel:** `0 10px 30px rgba(15, 61, 62, 0.08)` dipadukan dengan `border border-outline` (`#E4DFD3`).
- **Shadow Modal Dialog:** `0 10px 30px rgba(15, 61, 62, 0.16)` dengan backdrop gelap `bg-black/50` (atau `bg-black/85` untuk lightbox galeri).
- **Overlay Foto Hero:** Gradien dari `#0A2B2C` (`primary-dark`, opacity `75%`–`85%`) agar teks putih dan eyebrow emas memenuhi kontras WCAG AA.

### 5.3 Transisi & Mikro-interaksi

- **`state-change`:** `150ms ease-out` untuk perubahan warna hover/focus tombol, link, baris tabel, dan chip filter.
- **`surface-enter`:** `250ms cubic-bezier(0.2, 0, 0, 1)` untuk membuka mobile drawer, bottom sheet filter, modal, dan lightbox galeri.
- **`surface-exit`:** `180ms cubic-bezier(0.3, 0, 1, 1)` untuk menutup overlay.
- **Hover Gambar Kartu/Galeri:** `transition-transform duration-300 group-hover:scale-[1.03]` di dalam kontainer `overflow-hidden`. Hormati `prefers-reduced-motion`.

---

## 6. Spesifikasi Komponen Kunci

1. **Navbar Publik:** Sticky di bagian atas, menampilkan monogram bulat `"PN"` (`bg-primary border-2 border-accent text-on-primary`) + wordmark `"Politeknik Pariwisata Nusantara"`, tautan menu (`Beranda`, `Profil`, `Program Studi`, `Fasilitas`, `Berita`, `Paket Wisata Edukasi`, `Galeri Wisata`) dengan penanda aktif garis bawah `accent`, tombol outline `"Login Admin"`, serta hamburger menu + drawer kanan di mobile `360px` (Alpine.js).
2. **Footer Publik:** Latar `primary` (`#0F3D3E`), teks putih/terang, 4 kolom (Identitas & Kontak Kampus, Tautan Cepat, Paket Wisata Edukasi & Galeri, Sistem Informasi Terkait dari `site_links`), garis batas bawah tipis, dan hak cipta.
3. **Kartu Paket Wisata Edukasi (`tour_packages`):**
   - Wadah `bg-surface border border-outline rounded-lg overflow-hidden shadow-[0_10px_30px_rgba(15,61,62,0.08)]`.
   - Gambar sampul rasio `aspect-[16/10]`, dilengkapi badge kategori (`bg-primary-container text-on-primary-container`) dan—bila `is_featured` aktif—badge `Unggulan` (`bg-accent-container text-on-accent-container` dengan ikon bintang).
   - Isi kartu (`p-lg`): judul `title-md` maks. 2 baris, meta destinasi & durasi (`body-md text-on-surface-variant`), nominal harga `headline-sm text-primary tabular-nums` (`Rp 1.250.000`), informasi kuota, serta tombol `"Lihat Detail"`.
4. **Katalog & Detail Paket Wisata (`/paket-wisata` & `/paket-wisata/{slug}`):**
   - Katalog memiliki search bar, chip filter kategori (`Semua`, `Kuliner`, `Budaya & Heritage`, `Ekowisata`, `Perhotelan`), filter durasi/harga/kuota (sidebar/bar di desktop, bottom sheet Alpine.js di mobile), paginasi, serta *empty state* dengan tombol `"Reset Filter"`.
   - Detail menampilkan hero cover, layout 2 kolom (`8 + 4` di desktop): kolom kiri untuk Deskripsi, Timeline Itinerary per hari (nomor hari beraksen emas), Checklist Fasilitas Edukasi, dan Grid Galeri Terkait; sidebar kanan sticky untuk kartu harga, kuota, tombol kontak edukasi (WhatsApp/Email), serta sticky bottom CTA di mobile.
5. **Galeri Wisata & Lightbox (`/galeri-wisata`):**
   - Filter chip per paket wisata, grid foto responsif (`4` kolom desktop, `2` kolom mobile) beradius `16px` dengan hover caption, serta modal lightbox Alpine.js (`bg-black/85`, navigasi panah kiri/kanan, indikator `"3 / 12"`, badge nama paket, judul, caption, dan tombol tutup `ESC`/`X`).
6. **Formulir, Badge, & Tabel Admin:**
   - Input valid memakai `border-outline-strong focus:border-primary focus:ring-2 focus:ring-accent`; input error memakai `border-error` dengan pesan `text-error` di bawahnya.
   - Badge status konsisten: `Publik` (`bg-success-container text-on-success-container`), `Draf` (`bg-surface-subtle text-on-surface-variant border border-outline`), `Unggulan` (`bg-accent-container text-on-accent-container`), `Berita` (`primary-container`), `Pengumuman` (`accent-container`).
   - Menu sidebar aktif di Admin memakai `bg-primary-hover` (`#1C5A5B`) dengan aksen garis vertikal `accent` (`#D4A017`) di sisi kiri; menu **Manajemen Pengguna** menampilkan penanda khusus Admin.
