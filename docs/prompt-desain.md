# Panduan Prompt Desain — Google Stitch

> **Proyek:** Portal Resmi Politeknik Pariwisata Nusantara (Project No. 15)  
> **Acuan kebutuhan:** `docs/PRD.md`  
> **Gaya visual:** *Modern Hospitality Academic* — bersih, elegan, hangat, terpercaya  
> **Warna utama:** Deep Teal/Navy `#0F3D3E` & Warm Gold `#D4A017`

Dokumen ini berisi **satu Prompt Utama** dan **dua Prompt Revisi** yang siap disalin-tempel ke Google Stitch. Urutannya: Prompt Utama → tinjau hasil → Prompt Revisi 1 → tinjau hasil → Prompt Revisi 2. Dengan demikian syarat minimal **2× revisi desain** di Google Stitch terpenuhi dan terdokumentasi.

---

## 1. Cara Pakai

1. Buka Google Stitch (mode Web/Desktop), buat proyek baru bernama **"Portal Politeknik Pariwisata Nusantara"**.
2. Salin seluruh isi **Prompt Utama** (bagian 3) ke kotak prompt, jalankan, dan tunggu semua layar dibuat.
3. Ekspor/simpan tangkapan layar hasil pertama (bukti iterasi 0).
4. Salin **Prompt Revisi 1** (bagian 4) ke proyek yang sama, jalankan. Simpan tangkapan layar hasil revisi 1.
5. Salin **Prompt Revisi 2** (bagian 5) ke proyek yang sama, jalankan. Simpan tangkapan layar hasil final.
6. Periksa hasil akhir dengan **Checklist Verifikasi** (bagian 6). Jika Stitch membatasi jumlah layar per generasi, jalankan prompt per kelompok layar (mis. publik dulu, lalu admin) dengan tetap menyebut design system yang sama.

> **Catatan implementasi:** Google Stitch hanya menghasilkan rancangan UI. Saat diimplementasikan ke Laravel + Blade + Tailwind v4 + Alpine.js via Vite, **tidak boleh ada CDN** — font dan aset wajib dibundel lokal. Nama font di prompt bersifat arah gaya; implementasi memakai font self-hosted atau font stack sistem yang setara.

---

## 2. Ringkasan Design System (Acuan Prompt)

| Token | Nilai |
| --- | --- |
| **Primary / Deep Teal-Navy** | `#0F3D3E` (utama), `#0A2B2C` (gelap/hero overlay), `#1C5A5B` (hover/sekunder), `#E6F0EF` (tint lembut) |
| **Accent / Warm Gold** | `#D4A017` (aksen utama), `#A67C0F` (hover/teks di latar terang), `#F3E3B5` (tint badge) |
| **Netral** | Latar `#F8F5EF` (ivory), kartu `#FFFFFF`, teks utama `#172121`, teks sekunder `#5B6B6A`, border `#E4DFD3` |
| **Status** | Sukses `#2E7D5B`, Peringatan `#B7791F`, Bahaya `#B42318`, Info `#2563EB` |
| **Tipografi** | Judul: serif elegan (nuansa *Playfair Display / Cormorant Garamond*), teks: sans humanis (nuansa *Plus Jakarta Sans / Inter*). Skala desktop: display 56/64, H1 40/48, H2 32/40, H3 24/32, body 16/26, small 14/22. Mobile: display 36/44, H1 30/38, H2 24/32 |
| **Layout** | Container maks. 1240 px, gutter 24 px desktop / 16 px mobile, grid 12 kolom, ritme spasi kelipatan 8 px |
| **Bentuk & bayangan** | Radius kartu 16 px, tombol 12 px, input 10 px, chip/badge pill; bayangan lembut `0 10px 30px rgba(15,61,62,0.08)`; garis emas tipis sebagai aksen pemisah |
| **Proporsi warna** | 60% netral ivory/putih, 30% Deep Teal, 10% Warm Gold (aksen, CTA, badge, garis) |
| **Gambar** | Fotografi hangat & natural: mahasiswa vokasi berseragam praktik, dapur kuliner, lobi Edotel, *food plating*, destinasi budaya/alam Indonesia, suasana kampus. Hindari foto kantor generik |

**Prinsip desain:** lapang (generous whitespace), hierarki jelas, elegan tanpa berlebihan, aksen emas dipakai hemat, kontras teks minimal WCAG AA, konsisten di seluruh layar publik dan admin.

---

## 3. Prompt Utama (Google Stitch)

Salin seluruh isi kotak berikut ke Google Stitch:

```text
Kamu adalah senior UI/UX designer spesialis portal institusi pendidikan dan hospitality. Rancang desain high-fidelity untuk "Portal Resmi Politeknik Pariwisata Nusantara" (Poltekpar Nusantara), perguruan tinggi vokasi bidang pariwisata dan perhotelan. Buat satu design system yang konsisten lalu terapkan ke seluruh layar publik dan admin.

A. ARAH VISUAL — "MODERN HOSPITALITY ACADEMIC"
- Kesan: bersih, elegan, hangat, terpercaya, premium namun tetap ramah dan mudah dipakai. Perpaduan ketelitian akademik dan keramahan industri perhotelan.
- Palet warna (patuhi persis):
  * Primary Deep Teal/Navy #0F3D3E (navbar, hero overlay, footer, sidebar admin), gelap #0A2B2C, hover #1C5A5B, tint #E6F0EF.
  * Accent Warm Gold #D4A017 (tombol aksen kedua, badge "Unggulan", ikon kecil, garis pemisah, underline judul), hover #A67C0F, tint #F3E3B5.
  * Netral: latar halaman ivory #F8F5EF, kartu putih #FFFFFF, teks utama #172121, teks sekunder #5B6B6A, border #E4DFD3.
  * Status: sukses #2E7D5B, peringatan #B7791F, bahaya #B42318, info #2563EB.
- Proporsi 60% netral ivory/putih, 30% deep teal, 10% warm gold. Emas hanya sebagai aksen — jangan blok besar berwarna emas dan jangan teks emas di atas teal untuk paragraf (kontras rendah).
- Tipografi: judul memakai serif elegan (nuansa Playfair Display/Cormorant Garamond) dengan tracking rapi; teks isi memakai sans-serif humanis (nuansa Plus Jakarta Sans/Inter). Hierarki tegas: display 56/64, H1 40/48, H2 32/40, H3 24/32, body 16/26, small 14/22 di desktop; perkecil proporsional di mobile.
- Layout: container maksimal 1240px, gutter 24px desktop dan 16px mobile, grid 12 kolom, ritme spasi kelipatan 8px. Sudut kartu 16px, tombol 12px, input 10px, chip/badge pill. Bayangan lembut 0 10px 30px rgba(15,61,62,0.08).
- Fotografi: hangat, natural light, autentik vokasi pariwisata — mahasiswa berseragam praktik, dapur kuliner, lobi Edotel, food plating, destinasi budaya & alam Indonesia. Hero memakai overlay gradien deep teal agar teks putih terbaca.
- Ikon: outline tipis 1.5–2px, konsisten. Jangan memakai emoji sebagai ikon utama.
- Bahasa seluruh teks UI: Indonesia. Format tanggal "29 Desember 2026", harga "Rp 1.250.000".

B. NAVIGASI & KOMPONEN GLOBAL
- Navbar publik (sticky, latar putih/transparan di atas hero): logo monogram "PN" dalam lingkaran/ornamen emas + wordmark "Politeknik Pariwisata Nusantara"; menu: Beranda, Profil, Program Studi, Fasilitas, Berita, Pengumuman, Paket Wisata Edukasi, Galeri Wisata; tombol outline "Login Admin" di kanan; versi mobile memakai tombol hamburger yang membuka drawer dari kanan.
- Footer publik (latar deep teal #0F3D3E, teks putih/abu muda): 4 kolom — (1) logo, tagline, alamat kampus, telepon, email; (2) Tautan Cepat (Profil, Program Studi, Fasilitas, Berita); (3) Paket Wisata Edukasi & Galeri; (4) Sistem Informasi Terkait (SIAKAD, E-Learning, Perpustakaan, Portal Alumni) + ikon media sosial. Baris bawah: hak cipta "© 2026 Politeknik Pariwisata Nusantara".
- Komponen yang harus konsisten: tombol primer (teal, teks putih), tombol aksen (emas, teks gelap), tombol outline, tombol ghost, tombol bahaya; input dengan label, state default/fokus (ring emas/teal)/error (border merah + pesan); select; textarea; toggle switch; kartu; badge status (Publik hijau, Draf abu, Unggulan emas, kategori paket); chip filter; breadcrumb; paginasi; modal konfirmasi; toast notifikasi; empty state ilustratif; tabel admin; tab; accordion (untuk FAQ/mobile).

C. LAYAR PUBLIK — DESKTOP 1366px DAN MOBILE 360px

1) BERANDA (/)
- Hero slider layar penuh (tinggi ± 88vh) dengan foto kampus/wisata edukasi, overlay gradien deep teal, badge emas kecil "Politeknik Pariwisata Nusantara", headline serif besar putih (contoh: "Mendidik Profesional Pariwisata & Perhotelan Berstandar Dunia"), subjudul 1–2 baris, dua tombol: "Jelajahi Paket Wisata Edukasi" (emas) dan "Profil Kampus" (outline putih). Indikator slide (dot/garis) dan panah kiri-kanan, minimal 3 slide.
- Section "Sambutan Direktur": foto potret direktur dalam bingkai arsitektural dengan aksen garis emas, kutipan sambutan singkat, nama & jabatan, tautan "Baca selengkapnya".
- Section "Paket Wisata Edukasi Unggulan": judul section dengan eyebrow emas "WISATA EDUKASI", 3 kartu paket: foto cover, badge kategori, badge "Unggulan" (emas), judul, destinasi, durasi, harga, kuota tersisa, tombol "Lihat Detail". Tombol "Lihat Semua Paket".
- Section "Berita Terbaru" (3 kartu: gambar, kategori, tanggal, judul, ringkasan, tautan) dan "Pengumuman" (panel daftar 4 item dengan tanggal dan badge, latar kartu putih di atas ivory).
- Section "Program Studi": grid 4–6 kartu dengan ikon/gambar, nama, jenjang (D3/D4), akreditasi, ringkasan singkat.
- Section "Fasilitas Praktik Unggulan": dua kartu besar bersebelahan — "Edotel Nusantara" dan "Lab Kuliner Nusantara" dengan foto, lokasi, kapasitas, deskripsi singkat.
- Section "Galeri Wisata Edukasi": mosaik 6–8 foto dengan efek hover zoom + overlay judul, tautan "Buka Galeri".
- Section "Testimoni": kartu kutipan dengan tanda kutip emas, avatar bulat, nama, peran (alumni/mitra), navigasi slider.
- CTA band sebelum footer: latar teal dengan pola garis emas halus, "Rencanakan Kunjungan Edukasi Anda", tombol emas "Hubungi Kami".
- Mobile 360px: semua section menumpuk satu kolom, hero lebih pendek (± 70vh), menu hamburger, kartu horizontal-scroll hanya bila perlu, tidak ada horizontal overflow.

2) KATALOG PAKET WISATA EDUKASI (/paket-wisata)
- Header halaman: banner teal pendek dengan breadcrumb "Beranda / Paket Wisata Edukasi", judul serif "Paket Wisata Edukasi", subjudul singkat.
- Bar pencarian besar (ikon kaca pembesar) + tombol "Cari".
- Filter kategori sebagai chip: Semua, Kuliner, Budaya & Heritage, Ekowisata, Perhotelan (chip aktif berwarna teal).
- Panel filter: Durasi (select: Semua Durasi, 1 Hari, 2 Hari 1 Malam, 3 Hari 2 Malam), Harga (input min–max Rupiah), Kuota minimal (select: Semua, ≥ 10, ≥ 20), tombol "Terapkan Filter" dan "Reset". Di desktop filter berada di sidebar kiri sticky atau bar horizontal rapi; di mobile menjadi bottom sheet/drawer with tombol "Filter".
- Hasil: teks "Menampilkan 1–9 dari 24 paket", grid 3 kolom (desktop) / 1 kolom (mobile) kartu paket konsisten seperti di beranda.
- Paginasi bernomor di bawah. Tampilkan juga state kosong: ilustrasi garis, teks "Paket wisata edukasi tidak ditemukan", tombol "Reset Filter".

3) DETAIL PAKET WISATA EDUKASI (/paket-wisata/{slug})
- Breadcrumb, hero cover lebar dengan overlay teal, di atasnya badge kategori + judul serif putih + meta ringkas (destinasi, durasi).
- Kartu ringkasan mengambang (desktop: 2 kolom konten 8 + sidebar 4): konten kiri berisi tab/section: Deskripsi, Itinerary (timeline vertikal per hari: nomor hari dalam lingkaran emas, judul, uraian), Fasilitas Edukasi (checklist ikon centang hijau/emas), Galeri Terkait (grid 4–6 foto dengan pratinjau lightbox).
- Sidebar kanan (sticky): kartu harga — harga besar "Rp 1.250.000 / peserta", kuota tersisa dengan progress bar, info singkat destinasi & durasi, tombol emas "Pesan via WhatsApp" dan tombol outline "Email Edukasi", daftar kontak edukasi (telepon, email, jam layanan), catatan kecil "Pemesanan dilakukan melalui kontak edukasi resmi".
- Di bawah: section "Paket Edukasi Lainnya" (3 kartu).
- Mobile 360px: sidebar harga menjadi kartu di atas konten atau sticky bottom bar dengan tombol "Pesan Sekarang".

4) GALERI WISATA EDUKASI (/galeri-wisata)
- Header teal pendek + breadcrumb + judul "Galeri Wisata Edukasi".
- Bar filter: chip "Semua Paket" + chip nama paket (maks. 4–6) atau dropdown; tampilan chip horizontal scroll di mobile.
- Grid foto masonry/responsif (4 kolom desktop, 2 kolom mobile), sudut 16px, hover overlay gelap dengan judul + caption + ikon perbesar.
- Lightbox: overlay hitam 85%, gambar besar di tengah dengan sudut membulat, judul & caption di bawah, nama paket sebagai badge, tombol tutup (X) kanan atas, panah sebelumnya/berikutnya, indikator "3 / 12".
- State kosong: "Belum ada foto untuk paket ini".

5) DAFTAR BERITA & PENGUMUMAN (/berita dan /pengumuman)
- Header teal pendek: judul "Berita & Pengumuman", breadcrumb.
- Baris kontrol: search input "Cari berita atau pengumuman...", tab filter tipe (Semua, Berita, Pengumuman), dropdown kategori (Semua Kategori, Akademik, Kemahasiswaan, Kerja Sama, Prestasi), tombol "Terapkan".
- Artikel unggulan (1 kartu besar horizontal: gambar kiri, badge tipe + kategori, judul besar, ringkasan, tanggal, penulis) diikuti grid 3 kolom kartu artikel (gambar, badge tipe berwarna: Berita teal, Pengumuman emas, tanggal, judul, ringkasan, "Baca selengkapnya").
- Paginasi bernomor. State kosong dengan tombol reset.

6) DETAIL BERITA (/berita/{slug})
- Breadcrumb, badge tipe + kategori, judul serif besar, baris meta (avatar penulis, nama, tanggal "29 Desember 2026", estimasi baca).
- Gambar utama lebar dengan caption opsional, lalu isi artikel tipografi nyaman (lebar baca ± 720px, paragraf 16–18px, line-height 1.7) dengan subjudul, daftar, dan kutipan blok bergaris emas.
- Sidebar kanan (desktop): kartu "Pengumuman Terbaru" (4 item) dan kartu CTA "Butuh informasi?" dengan tombol kontak.
- Bagian bawah: "Berita Terkait" (3 kartu) + tombol kembali ke daftar berita.

D. LAYAR ADMIN — DESKTOP 1366px DAN MOBILE 360px

7) LOGIN ADMIN (/admin/login)
- Layout split-screen: sisi kiri (55%) panel deep teal dengan foto kampus/edotel ber-overlay, logo "PN", headline serif putih "Portal Manajemen Konten", subteks "Kelola informasi, paket wisata edukasi, dan galeri Poltekpar Nusantara", kutipan/tagline kecil. Sisi kanan (45%) latar ivory dengan kartu putih di tengah: judul "Masuk ke Panel Admin", subjudul "Gunakan akun yang diberikan oleh administrator", field Email, field Password dengan ikon mata (tampil/sembunyi), checkbox "Ingat saya", tautan kecil "Lupa kata sandi? Hubungi administrator", tombol teal penuh "Masuk". Tampilkan contoh state error validasi (border merah + pesan "Email atau kata sandi tidak sesuai") dan banner peringatan rate limit (latar tint merah/amber: "Terlalu banyak percobaan login. Coba lagi dalam 60 detik."). Catatan kaki: "Tidak ada pendaftaran publik. Akun dikelola oleh admin." Mobile 360px: panel kiri menjadi header ringkas, form menumpuk.

8) DASHBOARD ADMIN (/admin/dashboard)
- Sidebar kiri deep teal lebar 260px (collapsible di mobile menjadi drawer): logo + "Panel Admin"; grup menu "Konten": Dashboard, Berita & Pengumuman, Paket Wisata Edukasi, Galeri Wisata, Program Studi, Fasilitas, Hero Slider, Halaman Profil, Testimoni, Tautan Situs; grup "Administrasi": Manajemen Pengguna (tampilkan ikon gembok/khusus Admin). Item aktif memiliki latar #1C5A5B dan garis emas di kiri.
- Topbar putih: breadcrumb "Admin / Dashboard", kotak pencarian, ikon notifikasi, avatar + nama "Admin Poltekpar" dengan dropdown (Profil, Keluar).
- Konten: sapaan "Selamat datang kembali, Admin" + tanggal hari ini; baris 4 kartu statistik (Total Berita, Paket Wisata Edukasi, Foto Galeri, Program Studi) dengan ikon dalam lingkaran tint, angka besar serif, label, dan tren kecil; chart batang/garis "Publikasi per Bulan" (6 bulan) dalam kartu; dua panel: "Paket Wisata Terbaru" (tabel mini: judul, kategori, harga, status badge, aksi) dan "Berita Terbaru" (judul, tipe, tanggal, status); panel "Aksi Cepat" (tombol Tambah Berita, Tambah Paket Wisata, Unggah Foto Galeri). Tampilkan juga varian dashboard untuk role Editor: kartu statistik hanya Berita, Paket Wisata, Galeri; menu grup "Administrasi" dan menu master tidak tampil.

9) CRUD KELOLA PAKET WISATA EDUKASI — DAFTAR (/admin/tour-packages)
- Halaman daftar dalam layout admin (sidebar + topbar). Header: judul "Paket Wisata Edukasi" + breadcrumb, tombol emas "+ Tambah Paket".
- Baris filter: input cari paket, dropdown Kategori (Semua, Kuliner, Budaya & Heritage, Ekowisata, Perhotelan), dropdown Status (Semua, Publik, Draf), tombol "Filter", "Reset".
- Tabel dalam kartu putih: kolom Cover (thumbnail 64×48 membulat), Judul + slug kecil di bawahnya, Kategori (badge), Destinasi, Durasi, Harga, Kuota, Unggulan (ikon bintang emas / abu), Status (badge Publik hijau / Draf abu), Aksi (ikon mata, pensil, tempat sampah dengan tooltip). Baris pertama tampilkan hover state; satu baris berstatus Draf.
- Footer tabel: "Menampilkan 1–9 dari 24 paket" + paginasi.
- Modal konfirmasi hapus: "Hapus paket wisata ini? Tindakan ini juga menghapus gambar cover. Data galeri terkait tidak dihapus." dengan tombol Batal (outline) dan Hapus (merah).
- Toast sukses contoh: "Paket wisata berhasil disimpan."
- State kosong tabel: ilustrasi + "Belum ada paket wisata" + tombol tambah.

10) FORM TAMBAH / EDIT PAKET WISATA EDUKASI (/admin/tour-packages/create dan /edit)
- Header dengan tombol kembali "Paket Wisata Edukasi", judul "Tambah Paket Wisata" / "Edit Paket Wisata".
- Layout 2 kolom (8 + 4) dalam kartu-kartu section:
  * Kartu "Informasi Dasar": Judul, Kategori (select 4 opsi), Destinasi, Durasi (select: 1 Hari, 2 Hari 1 Malam, 3 Hari 2 Malam), Harga (prefix Rp, input angka), Kuota (input angka), Ringkasan (textarea dengan penghitung karakter).
  * Kartu "Deskripsi": textarea besar (rich text sederhana).
  * Kartu "Itinerary": repeatable rows — nomor Hari (input kecil), Judul kegiatan, Deskripsi; tombol "+ Tambah Hari" dan ikon hapus di tiap baris; tampilkan 3 baris contoh.
  * Kartu "Fasilitas Edukasi": repeatable input checklist item (contoh: Tiket masuk, Pemandu edukasi, Modul belajar, Makan siang, Transportasi, Sertifikat) dengan tombol "+ Tambah Fasilitas".
  * Sidebar kanan: kartu "Media" — dropzone unggah cover dengan pratinjau gambar, teks "JPG, JPEG, PNG, atau WEBP, maks. 2 MB"; kartu "Publikasi" — toggle "Unggulan" dan toggle "Publikasikan", info slug otomatis (read-only); tombol "Simpan Paket" (teal penuh) dan "Batal" (outline).
- Tampilkan state error validasi pada 2–3 field (mis. Judul wajib diisi, Harga harus berupa angka, Cover maksimal 2 MB dengan border merah dan pesan di bawah field).
- Mobile 360px: semua kartu menumpuk satu kolom; tombol Simpan menjadi sticky bottom bar.

11) MANAJEMEN PENGGUNA (/admin/users — khusus Admin)
- Layout admin, header "Manajemen Pengguna" + tombol "+ Tambah Pengguna", pencarian, tabel: Nama, Email, Role (badge: Admin teal tua, Editor abu/emas muda), Tanggal Dibuat, Aksi. Tampilkan modal tambah/edit: Nama, Email, Role (radio/select Admin atau Editor), Password dengan catatan "Kosongkan jika tidak ingin mengubah password" saat edit, tombol Simpan. Sertakan badge kecil "Khusus Admin" di judul halaman.

E. KONTEN CONTOH YANG HARUS DIPAKAI (jangan lorem ipsum)
- Nama institusi: Politeknik Pariwisata Nusantara. Lokasi contoh: "Jl. Pariwisata No. 15, Kota Nusantara". Email: info@poltekpar-nusantara.ac.id. Telepon: (021) 555-0115.
- Program studi: D3 Perhotelan, D4 Manajemen Perhotelan, D3 Seni Kuliner, D4 Manajemen Destinasi Pariwisata, D3 Usaha Perjalanan Wisata.
- Fasilitas: Edotel Nusantara, Lab Kuliner Nusantara, Lab Housekeeping, Lab Front Office, Lab Simulasi Travel.
- Paket wisata edukasi:
  1) "Jelajah Kuliner Nusantara" — Kuliner, 1 Hari, Rp 350.000, kuota 30, destinasi "Kawasan Kuliner Kota Nusantara", unggulan.
  2) "Menelusuri Warisan Budaya Kota Tua" — Budaya & Heritage, 2 Hari 1 Malam, Rp 1.250.000, kuota 24, unggulan.
  3) "Eksplorasi Ekowisata Mangrove Pesisir" — Ekowisata, 2 Hari 1 Malam, Rp 985.000, kuota 20.
  4) "Hotel Immersion: Front Office & Housekeeping di Edotel" — Perhotelan, 3 Hari 2 Malam, Rp 1.750.000, kuota 16.
- Berita: "Politeknik Pariwisata Nusantara Raih Akreditasi Unggul untuk Program Studi D4 Manajemen Perhotelan", "Kerja Sama dengan Hotel Bintang Lima untuk Program Magang Mahasiswa", "Mahasiswa Seni Kuliner Raih Juara Nasional Lomba Food Plating".
- Pengumuman: "Jadwal Pendaftaran Mahasiswa Baru Gelombang II", "Pelaksanaan Ujian Tengah Semester Ganjil", "Pembukaan Pendaftaran Paket Wisata Edukasi Semester Genap".
- Testimoni: alumni yang kini bekerja sebagai supervisor front office, peserta wisata edukasi (guru pendamping), mitra industri.

F. BATASAN
- Jangan memakai gaya SaaS generik, gradasi ungu/biru neon, atau tampilan gelap penuh untuk dashboard admin. Admin memakai latar ivory/putih yang bersih dengan sidebar teal.
- Jangan memakai CDN, placeholder abu-abu kosong, teks lorem ipsum, atau ikon emoji.
- Jangan menambah fitur di luar daftar layar di atas.
- Pastikan hierarki visual, alignment, dan konsistensi komponen di seluruh layar.

G. OUTPUT YANG DIMINTA
- Satu halaman "Design System" (warna, tipografi, tombol, input, badge, kartu).
- Layar publik dan admin di atas dalam bingkai desktop 1366px, lalu bingkai mobile 360px untuk minimal: Beranda, Katalog Paket, Detail Paket, Galeri + Lightbox, Daftar Berita, Detail Berita, Login Admin, Dashboard Admin, Daftar Paket CRUD, dan Form Paket CRUD.
- Gunakan penamaan frame yang jelas (mis. "Publik - Beranda (1366)", "Admin - CRUD Paket (1366)", "Publik - Katalog Paket (360)").
```

---

## 4. Prompt Revisi 1 — Kelengkapan Layar, State & Konsistensi

Jalankan di **proyek Stitch yang sama** setelah Prompt Utama. Tujuan: memperbaiki hasil generasi pertama tanpa mengganti konsep visual.

```text
REVISI 1 — Lanjutkan proyek desain "Portal Politeknik Pariwisata Nusantara" yang sudah ada. Jangan membuat konsep visual baru dan jangan mengubah palet (Deep Teal/Navy #0F3D3E, Warm Gold #D4A017, ivory #F8F5EF) maupun gaya tipografi serif + sans. Fokus revisi ini adalah merapikan, melengkapi, dan menyeragamkan.

1) AUDIT & SERAGAMKAN DESIGN SYSTEM
- Pastikan semua halaman memakai token yang sama: warna, skala tipografi (display/H1/H2/H3/body/small), spasi kelipatan 8px, radius (kartu 16px, tombol 12px, input 10px, badge pill), dan bayangan lembut 0 10px 30px rgba(15,61,62,0.08).
- Seragamkan navbar dan footer di semua halaman publik; tandai menu aktif dengan garis/aksen emas. Seragamkan sidebar dan topbar di semua halaman admin; tandai menu aktif dengan latar #1C5A5B dan garis emas di kiri.
- Emas #D4A017 hanya untuk aksen: badge Unggulan, garis pemisah, ikon kecil, tombol aksen, underline judul. Ganti teks paragraf berwarna emas di atas teal dengan putih atau emas muda yang memenuhi kontras AA. Pastikan tombol utama konsisten (teal untuk aksi utama di admin, emas untuk CTA utama di publik).

2) PERBAIKI BERANDA
- Seragamkan tinggi dan ritme antar-section (desktop 88–96px, mobile 56–64px). Pastikan hero slider memiliki hierarki jelas: eyebrow emas, headline serif putih, subjudul, dua CTA, indikator slide, dan overlay teal yang cukup gelap agar teks terbaca.
- Susun ulang urutan section agar sesuai PRD: Hero, Sambutan Direktur, Paket Wisata Unggulan, Berita Terbaru, Pengumuman, Program Studi, Fasilitas, Galeri, Testimoni, CTA, Footer. Pastikan setiap section memiliki judul yang konsisten (eyebrow emas huruf kapital + judul serif + tautan "Lihat semua" di kanan).
- Kartu paket wisata harus seragam di semua tempat: rasio cover 16:10, badge kategori pojok kiri atas, badge Unggulan emas, judul maksimal 2 baris, baris ikon destinasi & durasi, harga tebal, kuota, tombol.

3) LENGKAPI LAYAR & STATE YANG BELUM ADA
- Publik: halaman Profil Institusi (/profil: sejarah, sambutan, visi-misi) dan halaman detail Program Studi serta detail Fasilitas — cukup 1 frame desktop + 1 frame mobile sebagai acuan.
- State katalog paket: (a) state kosong dengan ilustrasi garis, teks "Paket wisata edukasi tidak ditemukan", tombol "Reset Filter"; (b) state hasil filter aktif dengan chip filter terpilih dan tombol hapus (x) di tiap chip; (c) loading skeleton kartu (3 kartu).
- Filter katalog di mobile: ubah menjadi bottom sheet yang muncul dari bawah dengan judul "Filter Paket", pilihan kategori, durasi, harga min–maks, kuota minimal, serta tombol "Terapkan" dan "Reset".
- Galeri: pastikan lightbox menampilkan panah kiri/kanan, penghitung "3 / 12", tombol tutup, judul, caption, dan nama paket. Tambahkan state hover pada kartu galeri.
- Detail paket: pastikan sidebar pemesanan sticky di desktop dan menjadi bar tombol "Pesan Sekarang" yang menempel di bawah pada mobile.
- State umum: toast sukses, modal konfirmasi hapus, halaman error 403/404 sederhana dengan ilustrasi garis dan tombol kembali, serta state validasi error pada form.
- Admin: tambahkan frame daftar CRUD Galeri Wisata (/admin/tour-galleries) dan daftar CRUD Berita & Pengumuman (/admin/posts) dengan pola tabel, filter, badge status, dan paginasi yang sama seperti daftar Paket Wisata Edukasi. Tambahkan state tabel kosong.

4) PERBAIKI TABEL & FORM CRUD PAKET WISATA EDUKASI
- Tabel: pastikan kolom tidak terpotong; judul paket maksimal 2 baris dengan slug kecil berwarna abu; thumbnail cover beradius 8px; kolom Aksi tetap terlihat dan memakai ikon dengan tooltip. Tampilkan dengan jelas badge Publik (hijau), Draf (abu), dan ikon bintang emas untuk Unggulan.
- Form: kelompokkan field ke dalam kartu berjudul jelas (Informasi Dasar, Deskripsi, Itinerary, Fasilitas Edukasi, Media, Publikasi). Samakan tinggi input, label di atas field, teks bantuan di bawah field, dan tampilkan pesan error inline berwarna merah. Tombol "Simpan Paket" dan "Batal" konsisten di kanan bawah (desktop) atau sticky bottom bar (mobile).
- Mobile 360px: tabel admin berubah menjadi daftar kartu (thumbnail + judul + badge status + aksi) agar tidak perlu scroll horizontal; sidebar admin menjadi drawer dengan tombol hamburger di topbar.

5) AKSESIBILITAS & DETAIL KECIL
- Pastikan kontras teks memenuhi WCAG AA, target sentuh minimal 44px di mobile, ikon tombol memiliki label/aria, dan fokus keyboard terlihat (ring emas/teal).
- Rapikan alignment ikon dengan teks, konsistensi radius, dan hilangkan elemen dekoratif yang tidak perlu.

OUTPUT: perbarui frame yang sudah ada (jangan membuat konsep baru), lalu tampilkan daftar ringkas perubahan yang dilakukan dan frame mana saja yang ditambah/diperbaiki. Semua teks tetap dalam bahasa Indonesia dengan format tanggal "29 Desember 2026" dan harga "Rp 1.250.000".
```

---

## 5. Prompt Revisi 2 — Poles Akhir, Responsif 360 px & Kualitas Visual

Jalankan setelah Revisi 1. Tujuan: poles akhir (final QA) agar hasil desain siap dijadikan acuan implementasi.

```text
REVISI 2 (FINAL POLISH) — Lanjutkan proyek desain "Portal Politeknik Pariwisata Nusantara" hasil Revisi 1. Jangan mengubah arah visual, palet, maupun struktur informasi utama. Lakukan poles akhir menyeluruh dengan fokus kualitas visual, responsivitas 360px, dan kesiapan implementasi.

1) RITME TIPOGRAFI & SPASI
- Periksa hierarki judul di semua layar: hanya satu H1 per halaman, judul serif konsisten untuk headline section, eyebrow huruf kapital berjarak lebar berwarna emas/teal, teks isi sans-serif dengan line-height nyaman (1.6–1.7). Batasi lebar paragraf artikel maksimal 720px.
- Seragamkan jarak antar-section dan jarak dalam kartu (padding kartu 24px desktop / 16px mobile). Pastikan grid rapi dan sejajar; tidak ada elemen yang saling menumpuk atau terpotong.

2) POLES KOMPONEN & STATE INTERAKTIF
- Lengkapi dan seragamkan state: default, hover, focus, active, disabled, error, loading untuk tombol, input, select, toggle, chip filter, kartu, dan item navigasi.
- Seragamkan seluruh badge: Publik (hijau lembut), Draf (abu), Unggulan (tint emas + ikon bintang), kategori paket (tint teal), tipe Berita (teal) / Pengumuman (emas).
- Rapikan modal (konfirmasi hapus, backdrop gelap 50%, sudut 16px, tombol sejajar kanan), toast (pojok kanan atas, ikon status, auto-dismiss), paginasi (halaman aktif teal, lainnya putih dengan border), dan breadcrumb (pemisah chevron tipis).
- Lightbox galeri: latar hitam 85%, gambar terpusat dengan sudut 12px, caption dan judul terbaca, tombol tutup menonjol, navigasi panah jelas, dan tidak ada elemen lain yang menimpa.

3) RESPONSIF MOBILE 360px (WAJIB DIPERIKSA FRAME PER FRAME)
- Pastikan semua layar kunci memiliki bingkai 360px yang rapi: Beranda, Katalog Paket (termasuk bottom sheet filter), Detail Paket (dengan sticky CTA bawah), Galeri + lightbox versi mobile, Daftar Berita, Detail Berita, Login Admin, Dashboard Admin, Daftar Paket CRUD, dan Form Paket CRUD.
- Semua elemen menumpuk satu kolom, tidak ada horizontal overflow, target sentuh minimal 44px, teks tidak terpotong, tombol CTA utama dapat dijangkau dengan ibu jari (sticky bottom bar pada detail paket dan form).
- Navbar publik memakai hamburger dengan drawer yang menampilkan seluruh menu + tombol Login Admin; tabel admin di mobile berubah menjadi kartu; sidebar admin menjadi drawer.

4) KONSISTENSI KONTEN & BAHASA
- Seluruh teks dalam bahasa Indonesia yang natural dan konsisten (tanpa lorem ipsum, tanpa typo, tanpa campur bahasa Inggris yang tidak perlu).
- Seragamkan format: tanggal "29 Desember 2026", harga "Rp 1.250.000", nomor telepon "(021) 555-0115", email "info@poltekpar-nusantara.ac.id".
- Pastikan nama paket, kategori (Kuliner, Budaya & Heritage, Ekowisata, Perhotelan), program studi, dan fasilitas konsisten di seluruh layar (Beranda, katalog, detail, galeri, admin).

5) POLES AKHIR VISUAL & AKSESIBILITAS
- Gunakan emas secara hemat; pastikan kontras teks minimal AA di atas teal, emas, ivory, dan putih. Periksa teks putih di atas foto selalu memiliki overlay/gradien.
- Seragamkan kualitas fotografi: tone hangat, pencahayaan natural, subjek relevan (kampus vokasi pariwisata, kuliner, hotel/edotel, destinasi Indonesia). Ganti foto yang terasa generik atau tidak sesuai.
- Rapikan detail mikro: alignment ikon dengan teks, ketebalan garis ikon, radius konsisten, bayangan tidak berlebihan, dan garis emas tipis sebagai aksen pemisah.
- Perbarui halaman "Design System" agar memuat token warna final, skala tipografi, spasi, radius, bayangan, serta contoh semua komponen dan state-nya.

6) KELUARAN AKHIR
- Kumpulan frame final yang konsisten (desktop 1366px + mobile 360px) untuk seluruh layar wajib: Beranda, Katalog & Detail Paket Wisata Edukasi, Galeri Wisata + lightbox, Daftar & Detail Berita/Pengumuman, Login Admin, Dashboard Admin, CRUD Kelola Paket Wisata Edukasi (daftar + form), Manajemen Pengguna, serta halaman pendukung yang diminta pada Revisi 1.
- Ringkasan perubahan akhir dan checklist singkat kesiapan implementasi (warna, tipografi, komponen, state, responsif).
```

---

## 6. Checklist Verifikasi Hasil Desain

Gunakan checklist ini saat menilai hasil Stitch sebelum masuk ke implementasi Laravel.

### 6.1 Layar Wajib

- [ ] **Beranda** — hero slider, sambutan direktur, highlight paket wisata edukasi, berita terbaru, pengumuman, program studi, fasilitas unggulan, galeri wisata, testimoni, footer.
- [ ] **Katalog Paket Wisata Edukasi** — pencarian, chip kategori (Kuliner, Budaya & Heritage, Ekowisata, Perhotelan), filter durasi, harga, kuota, paginasi, state kosong.
- [ ] **Detail Paket Wisata Edukasi** — itinerary, fasilitas edukasi, info pemesanan/kontak edukasi, galeri terkait, paket lain.
- [ ] **Galeri Wisata Edukasi** — filter paket, grid foto, lightbox (judul, caption, navigasi, tutup).
- [ ] **Daftar Berita & Pengumuman** — pencarian, filter tipe & kategori, kartu artikel, paginasi, state kosong.
- [ ] **Detail Berita** — meta penulis/tanggal, isi artikel, berita terkait, sidebar pengumuman.
- [ ] **Login Admin** — split-screen, field email/password, state error validasi & peringatan rate limit, tanpa tautan registrasi.
- [ ] **Dashboard Admin** — sidebar, topbar, kartu statistik, tabel terbaru, aksi cepat, tampilan berbeda untuk role Editor.
- [ ] **CRUD Kelola Paket Wisata Edukasi** — halaman daftar (search, filter, tabel/kartu, badge status, aksi, paginasi, modal hapus, toast) dan form tambah/edit (informasi dasar, deskripsi, itinerary repeatable, fasilitas repeatable, unggah cover maks 2 MB, toggle publikasi/unggulan, error validasi).
- [ ] **Manajemen Pengguna** — tabel & modal pengguna dengan badge role Admin/Editor (khusus admin).

### 6.2 Kualitas Visual & Implementasi

- [ ] Palet konsisten: Deep Teal/Navy `#0F3D3E`, Warm Gold `#D4A017`, ivory `#F8F5EF`; emas hanya aksen.
- [ ] Tipografi serif untuk judul + sans-serif untuk isi, hierarki jelas.
- [ ] Komponen seragam (tombol, input, badge, kartu, paginasi, modal, toast).
- [ ] Semua teks berbahasa Indonesia, tanpa lorem ipsum; format tanggal & harga konsisten.
- [ ] Bingkai mobile 360 px rapi: tidak ada overflow, target sentuh ≥ 44 px, menu menjadi drawer/hamburger.
- [ ] Kontras teks memenuhi WCAG AA; teks di atas foto memiliki overlay.
- [ ] Tidak ada fitur di luar PRD (mis. keranjang, pembayaran, registrasi publik, multi-bahasa).
- [ ] Halaman Design System memuat token warna, tipografi, spasi, komponen, dan state.

### 6.3 Bukti Iterasi (untuk syarat minimal 2× revisi)

Simpan di folder terpisah (mis. `docs/desain/`): `00-hasil-awal.png`, `01-revisi-1.png`, `02-revisi-2-final.png`, serta tangkapan layar Design System final. Catat tanggal dan ringkasan perubahan tiap iterasi bila diperlukan.

---

## 7. Tips Tambahan

- Jika Stitch membatasi jumlah layar per generasi, jalankan Prompt Utama bertahap: (a) publik inti (Beranda, Katalog, Detail Paket, Galeri), (b) publik pendukung (Berita, Detail Berita, Profil, Program Studi, Fasilitas), (c) admin (Login, Dashboard, CRUD Paket, Manajemen Pengguna). Selalu mulai dengan kalimat *"Gunakan design system yang sama seperti frame yang sudah ada di proyek ini"*.
- Saat menjalankan revisi, sebutkan nama frame yang ingin diperbaiki agar Stitch tidak mengubah layar lain yang sudah baik.
- Prompt revisi dapat ditambah tangkapan layar hasil sebelumnya sebagai lampiran bila antarmuka Stitch mendukung.
- Simpan prompt final yang benar-benar dipakai (bila ada penyesuaian) di dekat bukti tangkapan layar untuk keperluan laporan UAS.

