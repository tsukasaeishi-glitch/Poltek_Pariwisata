<?php

namespace Tests\Feature;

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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PoltekparPortalTest extends TestCase
{
    use RefreshDatabase;

    private function makePngFile(string $name = 'foto.png', int $extraKilobytes = 0): UploadedFile
    {
        // Minimal valid 1x1 PNG binary (passes PHP fileinfo image & mimes:png validation without ext-gd)
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        if ($extraKilobytes > 0) {
            $png .= str_repeat("\0", $extraKilobytes * 1024);
        }

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    public function test_public_pages_show_published_content_and_hide_unpublished_drafts(): void
    {
        $publishedPackage = TourPackage::factory()->featured()->create([
            'title' => 'Jelajah Kuliner Rempah',
            'slug' => 'jelajah-kuliner-rempah',
            'category' => 'kuliner',
            'is_published' => true,
        ]);

        $draftPackage = TourPackage::factory()->draft()->create([
            'title' => 'Paket Rahasia Draf',
            'slug' => 'paket-rahasia-draf',
        ]);

        $publishedNews = Post::factory()->create([
            'title' => 'Poltekpar Raih Akreditasi Unggul',
            'slug' => 'poltekpar-raih-akreditasi-unggul',
            'type' => Post::TYPE_NEWS,
            'is_published' => true,
        ]);

        $draftNews = Post::factory()->draft()->create([
            'title' => 'Berita Belum Terbit',
            'slug' => 'berita-belum-terbit',
        ]);

        $program = StudyProgram::factory()->create([
            'name' => 'Manajemen Perhotelan',
            'slug' => 'manajemen-perhotelan',
        ]);

        $facility = Facility::factory()->create([
            'name' => 'Edotel Nusantara',
            'slug' => 'edotel-nusantara',
        ]);

        Page::query()->create([
            'slug' => 'sambutan',
            'title' => 'Sambutan Direktur Poltekpar',
            'content' => 'Selamat datang di kampus vokasi pariwisata.',
        ]);

        Page::query()->create([
            'slug' => 'visi-misi',
            'title' => 'Visi dan Misi Poltekpar',
            'content' => 'Menjadi politeknik pariwisata unggul.',
        ]);

        $this->get('/')->assertOk()
            ->assertSee('Jelajah Kuliner Rempah')
            ->assertDontSee('Paket Rahasia Draf');

        $this->get('/paket-wisata')->assertOk()
            ->assertSee($publishedPackage->title)
            ->assertDontSee($draftPackage->title);

        $this->get('/paket-wisata/'.$publishedPackage->slug)->assertOk()
            ->assertSee($publishedPackage->title);

        $this->get('/paket-wisata/'.$draftPackage->slug)->assertNotFound();

        $this->get('/berita')->assertOk()
            ->assertSee($publishedNews->title)
            ->assertDontSee($draftNews->title);

        $this->get('/berita/'.$draftNews->slug)->assertNotFound();
        $this->get('/profil')->assertOk()->assertSee('Sambutan Direktur Poltekpar');
        $this->get('/profil/sambutan')->assertOk();
        $this->get('/profil/visi-misi')->assertOk();
        $this->get('/profil/slug-tidak-valid')->assertNotFound();
        $this->get('/program-studi/'.$program->slug)->assertOk();
        $this->get('/fasilitas/'.$facility->slug)->assertOk();
        $this->get('/galeri-wisata')->assertOk();
    }

    public function test_guests_are_redirected_to_admin_login_and_no_public_register_route_exists(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/users')->assertRedirect(route('admin.login'));
        $this->get('/admin/tour-packages')->assertRedirect(route('admin.login'));
        $this->get('/register')->assertNotFound();
    }

    public function test_editor_receives_403_on_user_management_and_master_modules_but_can_access_allowed_modules(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();
        $page = Page::query()->create([
            'slug' => 'sambutan',
            'title' => 'Sambutan',
            'content' => 'Isi sambutan',
        ]);

        // Editor ditolak 403 pada seluruh aksi Manajemen Pengguna
        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/users/create')->assertForbidden();
        $this->actingAs($editor)->post('/admin/users', [
            'name' => 'Hacker',
            'email' => 'hacker@example.com',
            'role' => 'admin',
            'password' => 'password123',
        ])->assertForbidden();
        $this->actingAs($editor)->get("/admin/users/{$admin->id}/edit")->assertForbidden();
        $this->actingAs($editor)->put("/admin/users/{$admin->id}", [
            'name' => 'Changed',
            'email' => $admin->email,
            'role' => 'editor',
        ])->assertForbidden();
        $this->actingAs($editor)->delete("/admin/users/{$admin->id}")->assertForbidden();

        // Editor ditolak 403 pada seluruh modul master lainnya
        $this->actingAs($editor)->get('/admin/hero-slides')->assertForbidden();
        $this->actingAs($editor)->get('/admin/pages')->assertForbidden();
        $this->actingAs($editor)->get("/admin/pages/{$page->id}/edit")->assertForbidden();
        $this->actingAs($editor)->get('/admin/study-programs')->assertForbidden();
        $this->actingAs($editor)->get('/admin/facilities')->assertForbidden();
        $this->actingAs($editor)->get('/admin/testimonials')->assertForbidden();
        $this->actingAs($editor)->get('/admin/site-links')->assertForbidden();

        // Editor diizinkan mengakses Dashboard, Berita, Paket Wisata, dan Galeri
        $this->actingAs($editor)->get('/admin')->assertOk();
        $this->actingAs($editor)->get('/admin/posts')->assertOk();
        $this->actingAs($editor)->get('/admin/tour-packages')->assertOk();
        $this->actingAs($editor)->get('/admin/tour-galleries')->assertOk();
    }

    public function test_admin_can_manage_users_with_hashed_password_and_cannot_delete_self_or_last_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/users')->assertOk();

        $response = $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Editor Baru',
            'email' => 'editor.baru@poltekpar.ac.id',
            'role' => User::ROLE_EDITOR,
            'password' => 'SandiKuat2026!',
        ]);

        $response->assertRedirect(route('admin.users.index'));

        $created = User::query()->where('email', 'editor.baru@poltekpar.ac.id')->firstOrFail();
        $this->assertSame(User::ROLE_EDITOR, $created->role);
        $this->assertNotSame('SandiKuat2026!', $created->password);
        $this->assertTrue(Hash::check('SandiKuat2026!', $created->password));

        // Admin tidak bisa menghapus akunnya sendiri / admin terakhir
        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHasErrors('user');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_crud_tour_packages_stores_cover_in_configured_disk_and_renders_on_public_pages(): void
    {
        config(['filesystems.default' => 'public']);
        Storage::fake('public');

        $editor = User::factory()->editor()->create();

        $response = $this->actingAs($editor)->post(route('admin.tour-packages.store'), [
            'title' => 'Eksplorasi Kopi & Gastronomi Pegunungan',
            'category' => 'kuliner',
            'destination' => 'Kebun Kopi Nusantara',
            'duration' => '2 Hari 1 Malam',
            'price' => 850000,
            'quota' => 22,
            'summary' => 'Belajar pengolahan kopi hulu-hilir dan kuliner khas pegunungan.',
            'description' => 'Deskripsi lengkap program kunjungan edukasi kopi dan gastronomi.',
            'itinerary' => [
                ['day' => 1, 'title' => 'Panen & Roasting Kopi', 'description' => 'Praktik langsung di kebun dan rumah sangrai.'],
                ['day' => 2, 'title' => 'Cupping & Pairing Kuliner', 'description' => 'Uji cita rasa bersama instruktur barista.'],
            ],
            'facilities_included' => ['Transportasi kampus', 'Modul barista', 'Sertifikat resmi'],
            'cover_image' => $this->makePngFile('kopi.png'),
            'is_featured' => '1',
            'is_published' => '1',
        ]);

        $response->assertRedirect(route('admin.tour-packages.index'));

        $pkg = TourPackage::query()->where('slug', 'eksplorasi-kopi-gastronomi-pegunungan')->firstOrFail();
        $this->assertNotNull($pkg->cover_image);
        Storage::disk('public')->assertExists($pkg->cover_image);
        $this->assertCount(2, $pkg->itinerary);
        $this->assertContains('Modul barista', $pkg->facilities_included);

        $this->get(route('paket-wisata.index'))
            ->assertOk()
            ->assertSee('Eksplorasi Kopi & Gastronomi Pegunungan');

        $this->get(route('paket-wisata.show', $pkg->slug))
            ->assertOk()
            ->assertSee('Panen & Roasting Kopi')
            ->assertSee('Modul barista');
    }

    public function test_image_validation_rejects_invalid_files_and_deletes_old_cover_while_preserving_galleries(): void
    {
        config(['filesystems.default' => 'public']);
        Storage::fake('public');

        $admin = User::factory()->admin()->create();

        // Format PDF & file > 2048 KB wajib ditolak
        $this->actingAs($admin)->post(route('admin.tour-packages.store'), [
            'title' => 'Paket Gagal Upload',
            'category' => 'ekowisata',
            'destination' => 'Pantai',
            'duration' => '1 Hari',
            'price' => 300000,
            'quota' => 15,
            'summary' => 'Ringkasan',
            'description' => 'Deskripsi',
            'itinerary' => [['day' => 1, 'title' => 'Sesi 1', 'description' => 'Detail']],
            'facilities_included' => ['Tiket'],
            'cover_image' => UploadedFile::fake()->create('dokumen.pdf', 500, 'application/pdf'),
        ])->assertSessionHasErrors('cover_image');

        $this->actingAs($admin)->post(route('admin.tour-packages.store'), [
            'title' => 'Paket Terlalu Besar',
            'category' => 'ekowisata',
            'destination' => 'Pantai',
            'duration' => '1 Hari',
            'price' => 300000,
            'quota' => 15,
            'summary' => 'Ringkasan',
            'description' => 'Deskripsi',
            'itinerary' => [['day' => 1, 'title' => 'Sesi 1', 'description' => 'Detail']],
            'facilities_included' => ['Tiket'],
            'cover_image' => $this->makePngFile('besar.png', 2500),
        ])->assertSessionHasErrors('cover_image');

        // Buat paket valid, lalu ganti cover & hapus paket
        $this->actingAs($admin)->post(route('admin.tour-packages.store'), [
            'title' => 'Paket Uji Storage',
            'category' => 'perhotelan',
            'destination' => 'Edotel',
            'duration' => '1 Hari',
            'price' => 500000,
            'quota' => 20,
            'summary' => 'Ringkasan paket',
            'description' => 'Deskripsi paket',
            'itinerary' => [['day' => 1, 'title' => 'Praktik Hotel', 'description' => 'Lobi Edotel']],
            'facilities_included' => ['Makan siang'],
            'cover_image' => $this->makePngFile('lama.png'),
            'is_published' => '1',
        ])->assertRedirect();

        $pkg = TourPackage::query()->where('slug', 'paket-uji-storage')->firstOrFail();
        $oldCover = $pkg->cover_image;
        Storage::disk('public')->assertExists($oldCover);

        $gallery = TourGallery::factory()->create([
            'tour_package_id' => $pkg->id,
            'title' => 'Foto Dokumentasi Edotel',
            'is_published' => true,
        ]);

        // Update cover baru -> cover lama otomatis terhapus
        $this->actingAs($admin)->put(route('admin.tour-packages.update', $pkg), [
            'title' => 'Paket Uji Storage Diperbarui',
            'category' => 'perhotelan',
            'destination' => 'Edotel',
            'duration' => '1 Hari',
            'price' => 550000,
            'quota' => 20,
            'summary' => 'Ringkasan paket baru',
            'description' => 'Deskripsi paket baru',
            'itinerary' => [['day' => 1, 'title' => 'Praktik Hotel', 'description' => 'Lobi Edotel']],
            'facilities_included' => ['Makan siang'],
            'cover_image' => $this->makePngFile('baru.png'),
            'is_published' => '1',
        ])->assertRedirect();

        $pkg->refresh();
        Storage::disk('public')->assertMissing($oldCover);
        Storage::disk('public')->assertExists($pkg->cover_image);
        $newCover = $pkg->cover_image;

        // Hapus paket -> cover baru terhapus, namun baris galeri tetap ada dengan tour_package_id = null
        $this->actingAs($admin)->delete(route('admin.tour-packages.destroy', $pkg))->assertRedirect();
        Storage::disk('public')->assertMissing($newCover);

        $gallery->refresh();
        $this->assertNull($gallery->tour_package_id);
        $this->assertDatabaseHas('tour_galleries', ['id' => $gallery->id]);
    }

    public function test_login_rate_limiting_blocks_sixth_failed_attempt_and_logout_invalidates_session(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'admin.uji@poltekpar.ac.id',
            'password' => Hash::make('PasswordBenar123!'),
        ]);

        for ($i = 1; $i <= 5; $i++) {
            $this->post(route('admin.login.store'), [
                'email' => 'admin.uji@poltekpar.ac.id',
                'password' => 'PasswordSalah',
            ])->assertSessionHasErrors('email');
        }

        $sixth = $this->from(route('admin.login'))->post(route('admin.login.store'), [
            'email' => 'admin.uji@poltekpar.ac.id',
            'password' => 'PasswordBenar123!',
        ]);

        $sixth->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertStringContainsString(
            'Terlalu banyak percobaan login',
            session('errors')->first('email')
        );

        // Uji login dengan akun lain & logout
        $otherAdmin = User::factory()->admin()->create([
            'email' => 'admin2@poltekpar.ac.id',
            'password' => Hash::make('PasswordBenar123!'),
        ]);

        $this->post(route('admin.login.store'), [
            'email' => $otherAdmin->email,
            'password' => 'PasswordBenar123!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($otherAdmin);

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_unique_slug_generation_and_catalog_filters_work_portably(): void
    {
        $editor = User::factory()->editor()->create();

        for ($i = 1; $i <= 3; $i++) {
            $this->actingAs($editor)->post(route('admin.posts.store'), [
                'type' => Post::TYPE_NEWS,
                'category' => 'Akademik',
                'title' => 'Workshop Kuliner Nusantara',
                'content' => 'Isi berita ke-'.$i,
                'is_published' => '1',
            ])->assertRedirect();
        }

        $this->assertDatabaseHas('posts', ['slug' => 'workshop-kuliner-nusantara']);
        $this->assertDatabaseHas('posts', ['slug' => 'workshop-kuliner-nusantara-2']);
        $this->assertDatabaseHas('posts', ['slug' => 'workshop-kuliner-nusantara-3']);

        TourPackage::factory()->create([
            'title' => 'Ekowisata Hutan Mangrove',
            'category' => 'ekowisata',
            'duration' => '2 Hari 1 Malam',
            'price' => 950000,
            'quota' => 25,
            'is_published' => true,
        ]);

        TourPackage::factory()->create([
            'title' => 'Tur Kuliner Malam',
            'category' => 'kuliner',
            'duration' => '1 Hari',
            'price' => 300000,
            'quota' => 10,
            'is_published' => true,
        ]);

        $this->get('/paket-wisata?category=ekowisata&duration=2+Hari+1+Malam&price_min=500000&price_max=1200000&quota_min=20&q=mangrove')
            ->assertOk()
            ->assertSee('Ekowisata Hutan Mangrove')
            ->assertDontSee('Tur Kuliner Malam');

        // Admin juga dapat mengakses seluruh modul master (200)
        $admin = User::factory()->admin()->create();
        foreach (['hero-slides', 'pages', 'study-programs', 'facilities', 'testimonials', 'site-links', 'users'] as $mod) {
            $this->actingAs($admin)->get("/admin/{$mod}")->assertOk();
        }
    }
}
