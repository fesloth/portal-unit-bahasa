<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Mengunci skenario T-49 s/d T-52 pada docs/pengujian.md:
 * CRUD pengumuman, program, fasilitas, serta konten institusi
 * (profil, sambutan kepala unit, visi–misi) dari panel admin.
 */
class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_create_update_and_delete_announcement(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/announcements', [
                'title' => 'Pengumuman Libur Nasional',
                'body' => 'Unit Bahasa tutup pada tanggal merah.',
                'published_at' => now()->toDateString(),
                'expires_at' => now()->addDays(30)->toDateString(),
                'is_published' => '1',
            ])
            ->assertRedirect('/admin/announcements');

        $announcement = Announcement::where('title', 'Pengumuman Libur Nasional')->first();
        $this->assertNotNull($announcement);
        $this->assertSame('pengumuman-libur-nasional', $announcement->slug);

        // Tampil ke halaman publik.
        $this->get('/pengumuman')->assertOk()->assertSee('Pengumuman Libur Nasional');

        $this->actingAs($this->admin())
            ->put('/admin/announcements/'.$announcement->id, [
                'title' => 'Pengumuman Libur Diperbarui',
                'body' => 'Isi diperbarui.',
                'published_at' => now()->toDateString(),
                'is_published' => '1',
            ])
            ->assertRedirect('/admin/announcements');

        $this->assertDatabaseHas('announcements', ['title' => 'Pengumuman Libur Diperbarui']);

        $this->actingAs($this->admin())
            ->delete('/admin/announcements/'.$announcement->id)
            ->assertRedirect('/admin/announcements');

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_admin_can_update_and_delete_news(): void
    {
        $news = News::create([
            'title' => 'Berita Uji CRUD',
            'slug' => 'berita-ujicrud',
            'body' => 'Isi awal berita uji.',
            'published_at' => now()->toDateString(),
            'is_published' => true,
        ]);

        $this->actingAs($this->admin())
            ->put('/admin/news/'.$news->id, [
                'title' => 'Berita Uji CRUD Diperbarui',
                'body' => 'Isi diperbarui setelah revisi.',
                'published_at' => now()->toDateString(),
                'is_published' => '1',
            ])
            ->assertRedirect('/admin/news');

        $this->assertDatabaseHas('news', ['id' => $news->id, 'title' => 'Berita Uji CRUD Diperbarui']);

        // Perubahan tampil di halaman publik.
        $this->get('/berita')->assertOk()->assertSee('Berita Uji CRUD Diperbarui');

        $this->actingAs($this->admin())
            ->delete('/admin/news/'.$news->id)
            ->assertRedirect('/admin/news');

        $this->assertDatabaseMissing('news', ['id' => $news->id]);
    }

    public function test_announcement_validation_rejects_missing_fields(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/announcements', [
                'title' => '',
                'body' => '',
                'published_at' => '',
            ])
            ->assertSessionHasErrors(['title', 'body', 'published_at']);

        $this->assertDatabaseCount('announcements', 0);
    }

    public function test_announcement_expiry_cannot_precede_publish_date(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/announcements', [
                'title' => 'Pengumuman Uji',
                'body' => 'Isi uji.',
                'published_at' => now()->toDateString(),
                'expires_at' => now()->subDay()->toDateString(),
            ])
            ->assertSessionHasErrors('expires_at');

        $this->assertDatabaseCount('announcements', 0);
    }

    public function test_admin_can_create_update_and_delete_study_program(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/study-programs', [
                'name' => 'Kursus Bahasa Jepang Intensif',
                'level' => 'Dasar',
                'duration' => '3 bulan',
                'description' => 'Program percobaan.',
                'image' => '/images/program-5.svg',
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/study-programs');

        $program = StudyProgram::where('name', 'Kursus Bahasa Jepang Intensif')->first();
        $this->assertNotNull($program);
        $this->assertSame('kursus-bahasa-jepang-intensif', $program->slug);

        // Tampil ke halaman publik.
        $this->get('/program')->assertOk()->assertSee('Kursus Bahasa Jepang Intensif');

        $this->actingAs($this->admin())
            ->put('/admin/study-programs/'.$program->id, [
                'name' => 'Kursus Bahasa Jepang Intensif',
                'level' => 'Menengah',
                'duration' => '4 bulan',
                'description' => 'Program diperbarui.',
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/study-programs');

        $this->assertDatabaseHas('study_programs', ['id' => $program->id, 'level' => 'Menengah']);

        $this->actingAs($this->admin())
            ->delete('/admin/study-programs/'.$program->id)
            ->assertRedirect('/admin/study-programs');

        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
    }

    public function test_study_program_name_is_required(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/study-programs', ['name' => ''])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('study_programs', 0);
    }

    public function test_admin_can_create_update_and_delete_facility(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/facilities', [
                'name' => 'Ruang Audio Visual',
                'description' => 'Ruang pemutaran media pembelajaran.',
                'image' => '/images/fasilitas-2.svg',
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/facilities');

        $facility = Facility::where('name', 'Ruang Audio Visual')->first();
        $this->assertNotNull($facility);

        // Tampil ke halaman publik.
        $this->get('/fasilitas')->assertOk()->assertSee('Ruang Audio Visual');

        $this->actingAs($this->admin())
            ->put('/admin/facilities/'.$facility->id, [
                'name' => 'Ruang Audio Visual Utama',
                'description' => 'Diperbarui.',
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/facilities');

        $this->assertDatabaseHas('facilities', ['id' => $facility->id, 'name' => 'Ruang Audio Visual Utama']);

        $this->actingAs($this->admin())
            ->delete('/admin/facilities/'.$facility->id)
            ->assertRedirect('/admin/facilities');

        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }

    public function test_facility_name_is_required(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/facilities', ['name' => ''])
            ->assertSessionHasErrors('name');
    }

    public function test_admin_can_update_profile_director_message_and_vision_mission(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put('/admin/profil', [
                'name' => 'Lingua Center – Unit Bahasa',
                'tagline' => 'Pusat layanan bahasa',
                'email' => 'bukan-email',
            ])
            ->assertSessionHasErrors('email');

        $this->actingAs($admin)
            ->put('/admin/profil', [
                'name' => 'Lingua Center – Unit Bahasa',
                'tagline' => 'Pusat layanan bahasa resmi',
                'about' => "Paragraf satu.\n\nParagraf dua.",
                'address' => 'Gedung Unit Bahasa Lt. 1',
                'phone' => '(0274) 548-920',
                'email' => 'info@linguacenter.ac.id',
                'operating_hours' => 'Senin – Jumat, 08.00 – 16.00 WIB',
                'website' => 'linguacenter.ac.id',
            ])
            ->assertRedirect('/admin/profil');

        $this->assertDatabaseHas('institution_profiles', [
            'id' => 1,
            'tagline' => 'Pusat layanan bahasa resmi',
        ]);

        $this->actingAs($admin)
            ->put('/admin/sambutan', [
                'name' => 'Dr. Ratna Wijaya, M.Pd.',
                'role' => 'Kepala Unit Bahasa',
                'message' => 'Selamat datang di Lingua Center.',
                'photo' => '/images/sambutan.svg',
            ])
            ->assertRedirect('/admin/sambutan');

        $this->assertDatabaseHas('director_messages', ['name' => 'Dr. Ratna Wijaya, M.Pd.']);

        $this->actingAs($admin)
            ->put('/admin/visi-misi', [
                'vision' => 'Menjadi pusat layanan bahasa unggul.',
                'missions' => ['Misi pertama', 'Misi kedua'],
            ])
            ->assertRedirect('/admin/visi-misi');

        $this->assertDatabaseHas('vision_missions', ['id' => 1]);

        // Perubahan terlihat di halaman publik.
        $this->get('/profil')->assertOk()->assertSee('Pusat layanan bahasa resmi');
        $this->get('/visi-misi')->assertOk()->assertSee('Menjadi pusat layanan bahasa unggul.');
    }

    public function test_vision_mission_requires_at_least_one_mission(): void
    {
        $this->actingAs($this->admin())
            ->put('/admin/visi-misi', [
                'vision' => 'Visi terisi.',
                'missions' => [''],
            ])
            ->assertSessionHasErrors('missions.0');
    }

    public function test_all_admin_crud_pages_render(): void
    {
        $admin = $this->admin();

        $pages = [
            '/admin/language-tests',
            '/admin/language-tests/create',
            '/admin/news',
            '/admin/news/create',
            '/admin/announcements',
            '/admin/announcements/create',
            '/admin/study-programs',
            '/admin/study-programs/create',
            '/admin/facilities',
            '/admin/facilities/create',
            '/admin/profil',
            '/admin/sambutan',
            '/admin/visi-misi',
        ];

        foreach ($pages as $page) {
            $this->actingAs($admin)->get($page)->assertOk();
        }
    }
}
