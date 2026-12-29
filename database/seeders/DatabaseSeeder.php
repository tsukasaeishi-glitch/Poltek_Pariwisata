<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\TourGallery;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = (string) config('portal.admin_email');
        $adminPassword = (string) config('portal.admin_password');

        if ($adminEmail === '' || $adminPassword === '') {
            throw new RuntimeException(
                'Variabel ADMIN_EMAIL dan ADMIN_PASSWORD wajib diisi pada berkas .env sebelum menjalankan DatabaseSeeder.'
            );
        }

        $admin = User::query()->updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => (string) config('portal.admin_name', 'Admin Poltekpar'),
                'password' => Hash::make($adminPassword),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        $editorEmail = (string) config('portal.editor_email');
        $editorPassword = (string) config('portal.editor_password');
        if ($editorEmail !== '' && $editorPassword !== '') {
            User::query()->updateOrCreate(
                ['email' => $editorEmail],
                [
                    'name' => (string) config('portal.editor_name', 'Editor Humas Poltekpar'),
                    'password' => Hash::make($editorPassword),
                    'role' => User::ROLE_EDITOR,
                    'email_verified_at' => now(),
                ]
            );
        }

        $this->seedHeroSlides();
        $this->seedPages();
        $this->seedStudyPrograms();
        $this->seedFacilities();
        $packages = $this->seedTourPackages();
        $this->seedTourGalleries($packages);
        $this->seedPosts($admin);
        $this->seedTestimonials();
        $this->seedSiteLinks();
    }

    private function seedHeroSlides(): void
    {
        $slides = [
            [
                'title' => 'Mendidik Profesional Pariwisata & Perhotelan Berstandar Dunia',
                'subtitle' => 'Perpaduan ketelitian akademik vokasi, fasilitas praktik Edotel berstandar industri, dan program wisata edukasi autentik di seluruh Nusantara.',
                'image' => 'images/demo/hero-campus.svg',
                'cta_text' => 'Jelajahi Paket Wisata Edukasi',
                'cta_url' => '/paket-wisata',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Laboratorium Hidup Perhotelan di Edotel & Dapur Gastronomi Nusantara',
                'subtitle' => 'Mahasiswa berlatih langsung melayani tamu nyata, merancang sajian kuliner pusaka, dan mengelola destinasi berkelanjutan.',
                'image' => 'images/demo/hero-edotel.svg',
                'cta_text' => 'Lihat Fasilitas Praktik',
                'cta_url' => '/fasilitas',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Kunjungan Belajar & Paket Wisata Edukasi Terkurasi bagi Sekolah dan Instansi',
                'subtitle' => 'Program tur edukatif kuliner, warisan budaya, ekowisata pesisir, dan imersi perhotelan yang dipandu langsung sivitas akademika.',
                'image' => 'images/demo/hero-tour.svg',
                'cta_text' => 'Buka Galeri Wisata',
                'cta_url' => '/galeri-wisata',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::query()->updateOrCreate(
                ['title' => $slide['title']],
                $slide
            );
        }
    }

    private function seedPages(): void
    {
        Page::query()->updateOrCreate(
            ['slug' => 'sambutan'],
            [
                'title' => 'Membangun Insan Pariwisata yang Unggul dalam Kompetensi dan Keramahan',
                'subtitle' => 'Dr. Hendra Wijaya, M.Par. — Direktur Politeknik Pariwisata Nusantara',
                'content' => "Selamat datang di Portal Resmi Politeknik Pariwisata Nusantara. Sebagai perguruan tinggi vokasi di bidang pariwisata, perhotelan, dan seni kuliner, kami berkomitmen menghadirkan pendidikan berbasis praktik nyata yang selaras dengan kebutuhan industri hospitality global tanpa meninggalkan akar budaya Nusantara.\n\nDi kampus ini, mahasiswa tidak hanya mempelajari teori manajemen dan tata boga di ruang kelas, tetapi juga melayani tamu nyata di Edotel Nusantara, mengelola dapur produksi berstandar industri, serta memandu perjalanan wisata edukasi lintas budaya bagi pelajar dan masyarakat umum.\n\nMelalui portal terpadu ini, kami mengundang calon mahasiswa, sekolah mitra, pelaku industri, serta wisatawan edukasi untuk mengenal lebih dekat program studi, fasilitas laboratorium praktik, serta katalog Paket Wisata Edukasi unggulan yang kami selenggarakan sepanjang tahun.",
                'image' => 'images/demo/director-portrait.svg',
            ]
        );

        Page::query()->updateOrCreate(
            ['slug' => 'visi-misi'],
            [
                'title' => 'Sejarah Singkat, Visi, dan Misi Politeknik Pariwisata Nusantara',
                'subtitle' => 'Dedikasi Vokasi Pariwisata untuk Kemajuan Destinasi Berkelanjutan Indonesia',
                'content' => "SEJARAH SINGKAT\nPoliteknik Pariwisata Nusantara didirikan sebagai pusat keunggulan pendidikan tinggi vokasi kepariwisataan yang mengintegrasikan pengajaran akademik, hotel praktik (Edotel Nusantara), laboratorium seni kuliner, serta unit layanan Paket Wisata Edukasi. Sejak awal berdiri, Poltekpar Nusantara telah meluluskan ribuan profesional perhotelan, chef, perancang perjalanan, dan pengelola destinasi wisata di tingkat nasional maupun internasional.\n\nVISI\nMenjadi perguruan tinggi vokasi pariwisata dan perhotelan berkelas dunia yang unggul, berkarakter budaya Nusantara, dan berorientasi pada pariwisata berkelanjutan pada tahun 2035.\n\nMISI\n1. Menyelenggarakan pendidikan vokasi terapan bidang perhotelan, seni kuliner, perjalanan, dan destinasi pariwisata berstandar kompetensi internasional.\n2. Mengembangkan riset terapan serta inovasi produk wisata edukasi berbasis kearifan lokal dan kelestarian lingkungan.\n3. Melaksanakan pengabdian kepada masyarakat melalui pendampingan desa wisata, pelatihan UMKM kuliner, dan layanan wisata edukasi bagi sekolah serta instansi.\n4. Memperkuat kemitraan strategis dengan jaringan hotel berbintang, asosiasi profesi pariwisata, dan lembaga pendidikan global.",
                'image' => 'images/demo/hero-campus.svg',
            ]
        );
    }

    private function seedStudyPrograms(): void
    {
        $programs = [
            [
                'name' => 'Manajemen Perhotelan',
                'slug' => 'd4-manajemen-perhotelan',
                'degree_level' => 'D4',
                'accreditation' => 'Unggul',
                'summary' => 'Mempersiapkan pemimpin operasional dan manajerial hotel berbintang melalui praktik intensif di Edotel Nusantara.',
                'description' => 'Program Studi Sarjana Terapan (D4) Manajemen Perhotelan menggabungkan penguasaan operasional divisi kamar, tata hidang, manajemen pendapatan hotel (revenue management), serta kepemimpinan layanan tamu berstandar internasional.',
                'career_prospects' => ['Hotel Operations Manager', 'Front Office Manager', 'Food & Beverage Director', 'Revenue & Guest Experience Specialist'],
                'image' => 'images/demo/prodi-hotel.svg',
            ],
            [
                'name' => 'Perhotelan',
                'slug' => 'd3-perhotelan',
                'degree_level' => 'D3',
                'accreditation' => 'Baik Sekali',
                'summary' => 'Pendidikan vokasi taktis yang berfokus pada keterampilan Front Office, Housekeeping, dan Food & Beverage Service.',
                'description' => 'Program Diploma Tiga (D3) Perhotelan dirancang dengan porsi praktik laboratorium 70% untuk mencetak tenaga ahli madya siap kerja di jaringan hotel dan resor nasional maupun kapal pesiar.',
                'career_prospects' => ['Front Office Supervisor', 'Executive Housekeeper Assistant', 'Restaurant & Banquet Supervisor', 'Cruise Line Hospitality Crew'],
                'image' => 'images/demo/facility-edotel.svg',
            ],
            [
                'name' => 'Seni Kuliner',
                'slug' => 'd3-seni-kuliner',
                'degree_level' => 'D3',
                'accreditation' => 'Unggul',
                'summary' => 'Eksplorasi gastronomi Nusantara, teknik memasak kontinental, patiseri modern, serta manajemen dapur komersial.',
                'description' => 'Mahasiswa D3 Seni Kuliner berlatih di dapur pengajaran individual, laboratorium bakery & pastry, serta studio inovasi pangan untuk menguasai teknik pengolahan bahan lokal menjadi sajian berkelas dunia.',
                'career_prospects' => ['Sous Chef', 'Pastry & Bakery Chef', 'Culinary R&D Specialist', 'Food Entrepreneur'],
                'image' => 'images/demo/tour-kuliner.svg',
            ],
            [
                'name' => 'Manajemen Destinasi Pariwisata',
                'slug' => 'd4-manajemen-destinasi-pariwisata',
                'degree_level' => 'D4',
                'accreditation' => 'Baik Sekali',
                'summary' => 'Perencanaan kawasan wisata berkelanjutan, kurasi ekowisata, pelestarian warisan budaya, dan tata kelola destinasi.',
                'description' => 'Program Sarjana Terapan ini membekali mahasiswa dengan keahlian pemetaan potensi daerah, manajemen pengunjung, pengembangan desa wisata hijau, dan perancangan program wisata edukasi.',
                'career_prospects' => ['Destination Management Specialist', 'Eco-Tourism Planner', 'Heritage Interpretation Officer', 'Regional Tourism Analyst'],
                'image' => 'images/demo/tour-ekowisata.svg',
            ],
            [
                'name' => 'Usaha Perjalanan Wisata',
                'slug' => 'd3-usaha-perjalanan-wisata',
                'degree_level' => 'D3',
                'accreditation' => 'Unggul',
                'summary' => 'Perancangan paket tur kreatif, manajemen MICE, reservasi penerbangan digital, dan pemanduan wisata profesional.',
                'description' => 'Mahasiswa mempelajari penghitungan biaya tur (tour costing), manajemen perjalanan insentif dan konferensi (MICE), serta teknik pemanduan wisata edukasi multi-destinasi.',
                'career_prospects' => ['Tour Planner & Costing Analyst', 'Certified Tour Leader', 'MICE Event Coordinator', 'Travel Consultant'],
                'image' => 'images/demo/tour-budaya.svg',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::query()->updateOrCreate(
                ['slug' => $program['slug']],
                $program
            );
        }
    }

    private function seedFacilities(): void
    {
        $facilities = [
            [
                'name' => 'Edotel Nusantara',
                'slug' => 'edotel-nusantara',
                'location' => 'Gedung Sayap Barat Kampus Utama',
                'capacity' => 42,
                'description' => 'Hotel praktik berstandar bintang empat dengan 42 kamar tamu, lobi resepsionis, restoran fine-dining, dan ruang pertemuan MICE yang dioperasikan oleh mahasiswa di bawah supervisi instruktur industri.',
                'image' => 'images/demo/facility-edotel.svg',
            ],
            [
                'name' => 'Lab Kuliner Nusantara',
                'slug' => 'lab-kuliner-nusantara',
                'location' => 'Gedung Gastronomi Lantai 1–2',
                'capacity' => 36,
                'description' => 'Dapur pengajaran berstandar hotel internasional dengan 36 stasiun kerja stainless steel individual, oven kombi modern, studio patiseri, dan ruang uji sensori kuliner.',
                'image' => 'images/demo/facility-kuliner.svg',
            ],
            [
                'name' => 'Lab Housekeeping & Laundry Komersial',
                'slug' => 'lab-housekeeping-laundry',
                'location' => 'Gedung Praktik Perhotelan Lantai 2',
                'capacity' => 30,
                'description' => 'Simulasi kamar suite, deluxe, dan fasilitas binatu hotel berskala industri untuk pelatihan tata graha serta perawatan linen.',
                'image' => 'images/demo/prodi-hotel.svg',
            ],
            [
                'name' => 'Lab Front Office & Sistem Reservasi',
                'slug' => 'lab-front-office',
                'location' => 'Gedung Praktik Perhotelan Lantai 1',
                'capacity' => 32,
                'description' => 'Konter resepsionis, concierge, dan komputer Property Management System (PMS) terkini untuk simulasi check-in, audit malam, dan layanan tamu.',
                'image' => 'images/demo/hero-edotel.svg',
            ],
            [
                'name' => 'Lab Simulasi Biro Perjalanan & MICE',
                'slug' => 'lab-simulasi-travel',
                'location' => 'Gedung Destinasi & Perjalanan Lantai 1',
                'capacity' => 35,
                'description' => 'Studio perancangan itinerary paket wisata edukasi, sistem reservasi perjalanan global, dan ruang simulasi konferensi MICE.',
                'image' => 'images/demo/tour-budaya.svg',
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->updateOrCreate(
                ['slug' => $facility['slug']],
                $facility
            );
        }
    }

    /**
     * @return array<string, TourPackage>
     */
    private function seedTourPackages(): array
    {
        $items = [
            [
                'title' => 'Jelajah Kuliner Nusantara',
                'slug' => 'jelajah-kuliner-nusantara',
                'category' => 'kuliner',
                'destination' => 'Lab Kuliner & Kawasan Kuliner Kota Nusantara',
                'duration' => '1 Hari',
                'price' => 350000,
                'quota' => 30,
                'summary' => 'Lokakarya rempah tradisional, demo memasak bersama chef instruktur Poltekpar, dan jelajah sentra kuliner pusaka.',
                'description' => "Paket wisata edukasi sehari penuh yang dirancang bagi pelajar SMA/SMK, mahasiswa, dan komunitas pecinta gastronomi. Peserta diajak mengenal ragam rempah Nusantara, mempraktikkan teknik food plating modern di Lab Kuliner Nusantara, serta mencicipi hidangan autentik bersama chef pengajar.",
                'itinerary' => [
                    ['day' => 1, 'title' => 'Pengenalan Rempah & Tur Dapur Gastronomi', 'description' => 'Registrasi peserta di kampus, pengenalan bahan pangan lokal, serta praktik plating kudapan Nusantara di Lab Kuliner.'],
                    ['day' => 1, 'title' => 'Jelajah Sentra Kuliner & Evaluasi Sensori', 'description' => 'Kunjungan terpandu ke kawasan kuliner tradisional, santap siang kurasi, dan penyerahan sertifikat edukasi.'],
                ],
                'facilities_included' => ['Tiket masuk & bahan praktik kuliner', 'Pemandu edukasi & chef instruktur', 'Modul resep gastronomi', 'Makan siang khas Nusantara', 'Apron eksklusif & sertifikat resmi'],
                'cover_image' => 'images/demo/tour-kuliner.svg',
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'title' => 'Menelusuri Warisan Budaya Kota Tua',
                'slug' => 'menelusuri-warisan-budaya-kota-tua',
                'category' => 'budaya-heritage',
                'destination' => 'Distrik Heritage Kota Tua & Museum Bahari',
                'duration' => '2 Hari 1 Malam',
                'price' => 1250000,
                'quota' => 24,
                'summary' => 'Perjalanan interpretasi sejarah arsitektur kolonial-Nusantara, lokakarya batik pesisir, dan menginap edukatif di Edotel.',
                'description' => "Program imersi budaya selama 2 hari 1 malam yang menggabungkan teknik pemanduan sejarah (heritage storytelling) oleh mahasiswa Usaha Perjalanan Wisata dengan pengalaman menginap serta jamuan makan malam etika meja (table manner) di Edotel Nusantara.",
                'itinerary' => [
                    ['day' => 1, 'title' => 'Walking Tour Arsitektur Kota Tua & Table Manner', 'description' => 'Penjemputan peserta, penelusuran bangunan cagar budaya, diskusi konservasi, lalu check-in dan jamuan table manner di Edotel Nusantara.'],
                    ['day' => 2, 'title' => 'Lokakarya Kriya Batik & Kurasi Souvenir Wisata', 'description' => 'Praktik membatik motif pesisir bersama pengrajin mitra, refleksi pembelajaran destinasi budaya, dan penutupan.'],
                ],
                'facilities_included' => ['Menginap 1 malam di Edotel Nusantara', 'Transportasi bus pariwisata kampus', 'Pemandu wisata edukasi tersertifikasi', 'Sesi Table Manner & 4x makan', 'Modul heritage & sertifikat resmi'],
                'cover_image' => 'images/demo/tour-budaya.svg',
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'title' => 'Eksplorasi Ekowisata Mangrove Pesisir',
                'slug' => 'eksplorasi-ekowisata-mangrove-pesisir',
                'category' => 'ekowisata',
                'destination' => 'Taman Ekowisata Pesisir & Desa Wisata Hijau',
                'duration' => '2 Hari 1 Malam',
                'price' => 985000,
                'quota' => 20,
                'summary' => 'Belajar konservasi ekosistem bakau, perhitungan daya dukung wisata alam, dan pengolahan produk pangan pesisir.',
                'description' => "Dikembangkan oleh Program Studi Manajemen Destinasi Pariwisata, paket ini mengajak peserta terjun langsung menanam bibit mangrove, menyusuri jalur interpretasi hutan bakau, serta belajar pemberdayaan masyarakat desa wisata ramah lingkungan.",
                'itinerary' => [
                    ['day' => 1, 'title' => 'Observasi Ekosistem Bakau & Penanaman Bibit', 'description' => 'Susur jembatan kayu mangrove, pengukuran kualitas lingkungan dasar, dan aksi tanam bibit bersama kelompok sadar wisata.'],
                    ['day' => 2, 'title' => 'Inovasi Olahan Pesisir & Diskusi Green Tourism', 'description' => 'Praktik pengolahan sirup buah mangrove bersama UMKM desa wisata dan presentasi rencana aksi wisata hijau.'],
                ],
                'facilities_included' => ['Akomodasi homestay desa wisata terstandar', 'Bibit mangrove & perlengkapan lapangan', 'Fasilitator ekowisata Poltekpar', 'Konsumsi penuh & air isi ulang ramah lingkungan', 'Modul ekowisata & sertifikat'],
                'cover_image' => 'images/demo/tour-ekowisata.svg',
                'is_featured' => true,
                'is_published' => true,
            ],
            [
                'title' => 'Hotel Immersion: Front Office & Housekeeping di Edotel',
                'slug' => 'hotel-immersion-front-office-housekeeping-edotel',
                'category' => 'perhotelan',
                'destination' => 'Edotel Nusantara & Kompleks Lab Perhotelan',
                'duration' => '3 Hari 2 Malam',
                'price' => 1750000,
                'quota' => 16,
                'summary' => 'Pelatihan intensif operasional hotel berbintang bagi siswa SMK Perhotelan dan guru pendamping langsung di Edotel.',
                'description' => "Program unggulan selama 3 hari 2 malam untuk mengenal standar kerja nyata industri perhotelan. Peserta mengikuti rotasi praktik penanganan reservasi PMS, penyambutan tamu VIP, seni merangkai towel art & making bed cepat, hingga simulasi pelayanan jamuan resmi.",
                'itinerary' => [
                    ['day' => 1, 'title' => 'Orientasi Standar Grooming & Simulasi Front Office', 'description' => 'Standar penampilan profesional perhotelan, komunikasi layanan tamu, dan praktik sistem reservasi di Lab Front Office.'],
                    ['day' => 2, 'title' => 'Praktik Tata Graha Kamar Suite & Jamuan Fine Dining', 'description' => 'Sesi making bed berstandar hotel bintang empat, inspeksi kebersihan kamar Edotel, dan praktik tata hidang restoran.'],
                    ['day' => 3, 'title' => 'Uji Keterampilan Mini & Wisuda Peserta Immersion', 'description' => 'Evaluasi praktik pelayanan terpadu, umpan balik instruktur industri, dan penyerahan sertifikat kompetensi kunjungan.'],
                ],
                'facilities_included' => ['Menginap 2 malam di kamar Deluxe Edotel', 'Seragam praktik pinjaman & name tag', 'Instruktur praktisi perhotelan', 'Makan 3x sehari & coffee break', 'Modul SOP perhotelan & sertifikat'],
                'cover_image' => 'images/demo/tour-perhotelan.svg',
                'is_featured' => false,
                'is_published' => true,
            ],
            [
                'title' => 'Kelas Sehari Barista Kopi Nusantara & Artisan Pastry',
                'slug' => 'kelas-sehari-barista-kopi-nusantara-artisan-pastry',
                'category' => 'kuliner',
                'destination' => 'Studio Beverage & Patiseri Poltekpar Nusantara',
                'duration' => '1 Hari',
                'price' => 425000,
                'quota' => 18,
                'summary' => 'Pengenalan biji kopi single-origin Indonesia, teknik manual brew, latte art dasar, dan kreasi croissant.',
                'description' => "Dirancang bagi generasi muda dan penggiat kedai kopi yang ingin memahami karakter kopi Nusantara dari hulu ke cangkir sekaligus memadukannya dengan produk patiseri hangat buatan sendiri.",
                'itinerary' => [
                    ['day' => 1, 'title' => 'Cupping Kopi Nusantara, Manual Brew, & Pairing Pastry', 'description' => 'Sesi pengenalan profil sangrai kopi Indonesia, praktik kalibrasi espresso & latte art, serta dekorasi artisan pastry.'],
                ],
                'facilities_included' => ['Biji kopi & bahan patiseri premium', 'Peralatan barista profesional', 'Makan siang & kudapan pendamping', 'Sertifikat kepesertaan resmi'],
                'cover_image' => 'images/demo/facility-kuliner.svg',
                'is_featured' => false,
                'is_published' => true,
            ],
        ];

        $result = [];
        foreach ($items as $item) {
            $result[$item['slug']] = TourPackage::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }

        return $result;
    }

    /**
     * @param  array<string, TourPackage>  $packages
     */
    private function seedTourGalleries(array $packages): void
    {
        $galleries = [
            [
                'tour_package_id' => $packages['jelajah-kuliner-nusantara']->id ?? null,
                'title' => 'Praktik Food Plating Gastronomi Rempah',
                'caption' => 'Peserta SMA mitra mempraktikkan penataan hidangan tradisional modern didampingi chef instruktur Seni Kuliner.',
                'image_path' => 'images/demo/gallery-1.svg',
                'is_published' => true,
            ],
            [
                'tour_package_id' => $packages['menelusuri-warisan-budaya-kota-tua']->id ?? null,
                'title' => 'Interpretasi Arsitektur Kawasan Kota Tua',
                'caption' => 'Mahasiswa Usaha Perjalanan Wisata memandu sesi sejarah bangunan cagar budaya kepada rombongan kunjungan edukasi.',
                'image_path' => 'images/demo/gallery-2.svg',
                'is_published' => true,
            ],
            [
                'tour_package_id' => $packages['eksplorasi-ekowisata-mangrove-pesisir']->id ?? null,
                'title' => 'Aksi Penanaman Bibit Bakau Pesisir',
                'caption' => 'Kegiatan konservasi dan pengamatan ekosistem mangrove bersama dosen Manajemen Destinasi Pariwisata.',
                'image_path' => 'images/demo/gallery-3.svg',
                'is_published' => true,
            ],
            [
                'tour_package_id' => $packages['hotel-immersion-front-office-housekeeping-edotel']->id ?? null,
                'title' => 'Simulasi Layanan Resepsionis di Lobi Edotel',
                'caption' => 'Peserta Hotel Immersion berlatih prosedur penyambutan tamu dan sistem reservasi perhotelan.',
                'image_path' => 'images/demo/gallery-4.svg',
                'is_published' => true,
            ],
            [
                'tour_package_id' => $packages['kelas-sehari-barista-kopi-nusantara-artisan-pastry']->id ?? null,
                'title' => 'Sesi Cupping & Latte Art Kopi Nusantara',
                'caption' => 'Eksplorasi aroma biji kopi pilihan Indonesia di Studio Beverage Poltekpar Nusantara.',
                'image_path' => 'images/demo/gallery-5.svg',
                'is_published' => true,
            ],
            [
                'tour_package_id' => null,
                'title' => 'Suasana Jamuan Table Manner di Restoran Edotel',
                'caption' => 'Dokumentasi umum pelayanan jamuan resmi karya kolaborasi mahasiswa Perhotelan dan Seni Kuliner.',
                'image_path' => 'images/demo/gallery-6.svg',
                'is_published' => true,
            ],
        ];

        foreach ($galleries as $gallery) {
            TourGallery::query()->updateOrCreate(
                ['title' => $gallery['title']],
                $gallery
            );
        }
    }

    private function seedPosts(User $admin): void
    {
        $posts = [
            [
                'type' => Post::TYPE_NEWS,
                'category' => 'Akademik',
                'title' => 'Politeknik Pariwisata Nusantara Raih Akreditasi Unggul untuk Program Studi D4 Manajemen Perhotelan',
                'slug' => 'poltekpar-nusantara-raih-akreditasi-unggul-d4-manajemen-perhotelan',
                'excerpt' => 'Capaian akreditasi tertinggi ini menegaskan mutu kurikulum berbasis industri, fasilitas Edotel, serta keterserapan lulusan di jaringan perhotelan global.',
                'content' => "Politeknik Pariwisata Nusantara kembali mencatatkan tonggak mutu akademik dengan diraihnya predikat Akreditasi Unggul bagi Program Studi Sarjana Terapan (D4) Manajemen Perhotelan.\n\nPenilaian lapangan menyoroti integrasi pembelajaran nyata di Edotel Nusantara, kualifikasi dosen berlatar praktisi internasional, serta program magang terstruktur pada jaringan hotel bintang lima di dalam dan luar negeri.\n\nDirektur Poltekpar Nusantara menyampaikan apresiasi kepada seluruh sivitas akademika dan mitra industri yang terus bersinergi menjaga standar pendidikan vokasi kepariwisataan Indonesia.",
                'thumbnail' => 'images/demo/news-1.svg',
                'is_published' => true,
                'published_at' => now()->subDays(2),
                'author_id' => $admin->id,
            ],
            [
                'type' => Post::TYPE_NEWS,
                'category' => 'Kerja Sama',
                'title' => 'Kerja Sama Strategis dengan Jaringan Hotel Bintang Lima untuk Magang & Rekrutmen Lulusan',
                'slug' => 'kerja-sama-strategis-hotel-bintang-lima-magang-lulusan',
                'excerpt' => 'Sebanyak 14 grup perhotelan nasional dan internasional menandatangani nota kesepahaman penempatan magang industri semester genap.',
                'content' => "Politeknik Pariwisata Nusantara memperluas jejaring industri melalui penandatanganan kerja sama strategis bersama 14 grup perhotelan berbintang dan operator resor terkemuka.\n\nMelalui kemitraan ini, mahasiswa tingkat akhir memperoleh akses penempatan on-the-job training selama enam bulan disertai jalur rekrutmen manajemen trainee langsung setelah kelulusan.",
                'thumbnail' => 'images/demo/news-2.svg',
                'is_published' => true,
                'published_at' => now()->subDays(5),
                'author_id' => $admin->id,
            ],
            [
                'type' => Post::TYPE_NEWS,
                'category' => 'Prestasi',
                'title' => 'Mahasiswa Seni Kuliner Raih Juara Nasional Kompetisi Gastronomi & Food Plating',
                'slug' => 'mahasiswa-seni-kuliner-juara-nasional-food-plating',
                'excerpt' => 'Kreasi hidangan berbahan ikan pesisir dan rempah hutan Kalimantan berhasil memukau dewan juri chef profesional.',
                'content' => "Tim mahasiswa Program Studi D3 Seni Kuliner Politeknik Pariwisata Nusantara berhasil menyabet medali emas kategori Nusantara Modern Food Plating pada ajang kompetisi kuliner vokasi tingkat nasional.\n\nHidangan yang diangkat memadukan teknik sous-vide modern dengan saus rempah tradisional serta penyajian artistik ramah lingkungan.",
                'thumbnail' => 'images/demo/news-3.svg',
                'is_published' => true,
                'published_at' => now()->subDays(8),
                'author_id' => $admin->id,
            ],
            [
                'type' => Post::TYPE_ANNOUNCEMENT,
                'category' => 'Penerimaan',
                'title' => 'Informasi Sosialisasi Jalur Seleksi Masuk Politeknik Pariwisata Nusantara Tahun Akademik Baru',
                'slug' => 'informasi-sosialisasi-jalur-seleksi-masuk-poltekpar-nusantara',
                'excerpt' => 'Jadwal kegiatan open house kampus, tur fasilitas Edotel, dan sesi konsultasi pilihan program studi vokasi.',
                'content' => "Diberitahukan kepada seluruh calon peserta didik dan guru BK SMA/SMK/MA bahwa Politeknik Pariwisata Nusantara membuka kegiatan Open House Kampus & Tur Laboratorium Praktik setiap hari Kamis pukul 09.00–14.00 WITA.\n\nInformasi resmi persyaratan dan jadwal tahapan seleksi dapat dipantau secara berkala melalui papan pengumuman portal ini dan kantor Layanan Akademik Kampus.",
                'thumbnail' => null,
                'is_published' => true,
                'published_at' => now()->subDay(),
                'author_id' => $admin->id,
            ],
            [
                'type' => Post::TYPE_ANNOUNCEMENT,
                'category' => 'Wisata Edukasi',
                'title' => 'Pembukaan Kuota Kunjungan Paket Wisata Edukasi Semester Genap bagi Sekolah & Instansi',
                'slug' => 'pembukaan-kuota-paket-wisata-edukasi-semester-genap',
                'excerpt' => 'Unit Wisata Edukasi membuka jadwal kunjungan grup untuk kategori Kuliner, Budaya & Heritage, Ekowisata, dan Hotel Immersion.',
                'content' => "Unit Pelaksana Wisata Edukasi Politeknik Pariwisata Nusantara resmi membuka reservasi jadwal kunjungan belajar periode Semester Genap.\n\nSekolah, perguruan tinggi, maupun instansi dapat memilih lima paket wisata edukasi terkurasi melalui halaman Katalog Paket Wisata Edukasi dan menghubungi kontak resmi Unit Edukasi untuk penjadwalan rombongan.",
                'thumbnail' => null,
                'is_published' => true,
                'published_at' => now()->subDays(3),
                'author_id' => $admin->id,
            ],
            [
                'type' => Post::TYPE_ANNOUNCEMENT,
                'category' => 'Akademik',
                'title' => 'Jadwal Pelaksanaan Evaluasi Praktik Akhir Semester Laboratorium Perhotelan & Kuliner',
                'slug' => 'jadwal-evaluasi-praktik-akhir-semester-perhotelan-kuliner',
                'excerpt' => 'Ketentuan seragam praktik, pembagian gelombang ujian di Edotel Nusantara, dan standar keselamatan kerja dapur.',
                'content' => "Seluruh mahasiswa wajib hadir 30 menit sebelum sesi ujian praktik dimulai dengan mengenakan seragam lengkap sesuai standar grooming masing-masing program studi. Pembagian jadwal rinci per kelas telah ditempelkan di papan informasi jurusan dan portal SIAKAD.",
                'thumbnail' => null,
                'is_published' => true,
                'published_at' => now()->subDays(6),
                'author_id' => $admin->id,
            ],
        ];

        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => $post['slug']],
                $post
            );
        }
    }

    private function seedTestimonials(): void
    {
        $testimonials = [
            [
                'name' => 'Rizky Pratama, S.Tr.Par.',
                'role_title' => 'Alumni D4 Manajemen Perhotelan • Front Office Supervisor Hotel Bintang Lima',
                'quote' => 'Pengalaman praktik langsung melayani tamu nyata di Edotel Nusantara membuat saya sangat siap menghadapi ritme industri perhotelan internasional sejak hari pertama bekerja.',
                'avatar' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Anita Suryani, S.Pd.',
                'role_title' => 'Guru Pendamping SMK Pariwisata Mitra Wisata Edukasi',
                'quote' => 'Program Hotel Immersion dan Jelajah Kuliner di Poltekpar Nusantara memberi wawasan langsung yang luar biasa bagi siswa kami. Pemandunya ramah, terstruktur, dan sangat edukatif.',
                'avatar' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Chef Bagus Mahendra',
                'role_title' => 'Executive Chef & Mitra Industri Gastronomi Nusantara',
                'quote' => 'Mahasiswa magang dari Poltekpar Nusantara memiliki disiplin kerja dapur, pemahaman sanitasi pangan, dan kreativitas mengolah rempah lokal yang sangat menonjol.',
                'avatar' => null,
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $item) {
            Testimonial::query()->updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }

    private function seedSiteLinks(): void
    {
        $links = [
            ['label' => 'SIAKAD Akademik', 'url' => 'https://siakad.poltekpar-nusantara.ac.id', 'category' => 'Sistem Informasi', 'sort_order' => 1],
            ['label' => 'E-Learning Vokasi', 'url' => 'https://elearning.poltekpar-nusantara.ac.id', 'category' => 'Sistem Informasi', 'sort_order' => 2],
            ['label' => 'Perpustakaan Digital Hospitality', 'url' => 'https://lib.poltekpar-nusantara.ac.id', 'category' => 'Sistem Informasi', 'sort_order' => 3],
            ['label' => 'Portal Karier & Alumni', 'url' => 'https://alumni.poltekpar-nusantara.ac.id', 'category' => 'Sistem Informasi', 'sort_order' => 4],
            ['label' => 'WhatsApp Unit Wisata Edukasi', 'url' => 'https://wa.me/628125550115', 'category' => 'Kontak Edukasi', 'sort_order' => 1],
            ['label' => 'Email Reservasi Edukasi', 'url' => 'mailto:edukasi@poltekpar-nusantara.ac.id', 'category' => 'Kontak Edukasi', 'sort_order' => 2],
            ['label' => 'Telepon Layanan Kampus (021) 555-0115', 'url' => 'tel:+62215550115', 'category' => 'Kontak Edukasi', 'sort_order' => 3],
        ];

        foreach ($links as $link) {
            SiteLink::query()->updateOrCreate(
                ['label' => $link['label'], 'category' => $link['category']],
                $link
            );
        }
    }
}
