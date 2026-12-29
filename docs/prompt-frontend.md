# Prompt Frontend — Portal Resmi Politeknik Pariwisata Nusantara (Project No. 15)

> **Tugas 8 (Frontend Halaman Publik)**  
> **Acuan:** `AGENTS.md`, `docs/PRD.md`, dan `design/DESIGN.md`

## Prompt yang Digunakan

```text
Baca `AGENTS.md`, `docs/PRD.md`, dan seluruh berkas referensi di folder `design/` (termasuk `design/DESIGN.md`).

Tugas Tahap Frontend (Tugas 8):
1. Simpan teks instruksi prompt frontend ini ke dalam berkas `docs/prompt-frontend.md` sebagai dokumentasi bukti prompt UAS.
2. Instal `alpinejs` serta paket font lokal `@fontsource/playfair-display` dan `@fontsource/plus-jakarta-sans` via npm, lalu konfigurasikan Tailwind CSS v4 (`@theme`) + Alpine.js melalui Vite (`resources/css/app.css` dan `resources/js/app.js`), DILARANG memakai CDN Tailwind/Alpine/Google Fonts. Sesuaikan palet warna (`#0F3D3E` Deep Teal, `#D4A017` Warm Gold, `#F8F5EF` Ivory), tipografi, radius, dan bayangan dengan `design/DESIGN.md`.
3. Bangun seluruh FRONTEND halaman publik menggunakan komponen Blade yang rapi (`layouts/public.blade.php`, `navbar` responsif dengan drawer menu mobile Alpine.js, `footer` 4 kolom, `section-header`, `badge`, `empty-state`, `tour-package-card`, `post-card`):
   - `/` : Beranda (10 bagian: Hero Slider interaktif Alpine.js, Sambutan Direktur, Highlight Paket Wisata Edukasi, Berita Terbaru, Pengumuman, Program Studi, Fasilitas Praktik Unggulan, Galeri Wisata Edukasi, Testimoni, Footer).
   - `/profil` & `/profil/{slug}` : Profil Institusi (Sejarah Singkat, Sambutan Direktur, Visi & Misi).
   - `/program-studi` & `/program-studi/{slug}` : Daftar dan detail Program Studi vokasi.
   - `/fasilitas` & `/fasilitas/{slug}` : Daftar dan detail Fasilitas Praktik (Edotel Nusantara, Lab Kuliner, dll.).
   - `/berita`, `/pengumuman`, & `/berita/{slug}` : Daftar Berita & Pengumuman (pencarian `q`, filter tipe & kategori, paginasi) serta halaman detail.
   - `/paket-wisata` & `/paket-wisata/{slug}` : MODUL KHUSUS Paket Wisata Edukasi — katalog dengan pencarian `q`, chip kategori (`kuliner`, `budaya-heritage`, `ekowisata`, `perhotelan`), filter durasi, rentang harga, kuota minimal, paginasi, serta halaman detail lengkap (timeline itinerary per hari, checklist fasilitas edukasi, kartu kontak pemesanan edukasi, dan galeri foto terkait).
   - `/galeri-wisata` : Halaman Galeri Wisata Edukasi interaktif dengan filter paket wisata dan modal pratinjau lightbox Alpine.js (navigasi panah kiri/kanan, penghitung foto, tutup dengan Esc/klik latar).
4. Pastikan tata letak responsif, kontras memenuhi WCAG AA, target sentuh minimal 44x44 px, dan tidak ada horizontal overflow baik pada lebar `360 px` (mobile) maupun `1366 px` (desktop).
5. Jalankan `npm run build` dan verifikasi seluruh rute publik mengembalikan status HTTP 200.
```

## Ringkasan Hasil Eksekusi

- Seluruh token desain *Modern Hospitality Academic* (`#0F3D3E`, `#D4A017`, `#F8F5EF`, `Playfair Display`, `Plus Jakarta Sans`) dikonfigurasi melalui Vite tanpa CDN eksternal.
- Layout publik, komponen reusable Blade, serta 13 rute halaman publik (termasuk modul khusus **Paket Wisata Edukasi** dan **Galeri Wisata Edukasi** dengan lightbox Alpine.js) berhasil dibangun dan diverifikasi rapi pada viewport `1366 px` serta `360 px`.
