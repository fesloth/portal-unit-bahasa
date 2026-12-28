<?php

namespace Tests\Feature;

use App\Models\LanguageTest;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_create_language_test(): void
    {
        $response = $this->actingAs($this->admin())->post('/admin/language-tests', [
            'name' => 'TOEFL Prediction – Baru',
            'language' => 'Inggris',
            'test_type' => 'TOEFL Prediction',
            'description' => 'Deskripsi tes.',
            'test_date' => now()->addDays(14)->toDateString(),
            'start_time' => '09:00',
            'location' => 'Aula Utama',
            'fee' => 150000,
            'quota' => 40,
            'registration_deadline' => now()->addDays(11)->toDateString(),
            'status' => 'Tersedia',
        ]);

        $response->assertRedirect('/admin/language-tests');
        $this->assertDatabaseHas('language_tests', ['name' => 'TOEFL Prediction – Baru']);
    }

    public function test_language_test_validation_rejects_invalid_type_and_missing_fields(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/language-tests', [
                'name' => '',
                'language' => 'Inggris',
                'test_type' => 'Jenis Tidak Sah',
                'test_date' => now()->addDays(5)->toDateString(),
                'start_time' => '09:00',
                'location' => 'Aula',
                'fee' => -100,
                'quota' => 'bukan-angka',
                'registration_deadline' => now()->addDays(20)->toDateString(),
                'status' => 'Tersedia',
            ])
            ->assertSessionHasErrors(['name', 'test_type', 'fee', 'quota', 'registration_deadline']);

        $this->assertDatabaseCount('language_tests', 0);
    }

    public function test_admin_can_update_and_delete_language_test(): void
    {
        $test = LanguageTest::create([
            'name' => 'Tes Lama',
            'language' => 'Inggris',
            'test_type' => 'TOEIC Prediction',
            'description' => 'Deskripsi.',
            'test_date' => now()->addDays(10)->toDateString(),
            'start_time' => '10:00',
            'location' => 'Lab 1',
            'fee' => 175000,
            'quota' => 30,
            'registration_deadline' => now()->addDays(8)->toDateString(),
            'status' => 'Tersedia',
        ]);

        $this->actingAs($this->admin())
            ->put('/admin/language-tests/'.$test->id, [
                'name' => 'Tes Baru',
                'language' => 'Inggris',
                'test_type' => 'TOEIC Prediction',
                'description' => 'Deskripsi diperbarui.',
                'test_date' => now()->addDays(12)->toDateString(),
                'start_time' => '11:00',
                'location' => 'Lab 2',
                'fee' => 200000,
                'quota' => 35,
                'registration_deadline' => now()->addDays(9)->toDateString(),
                'status' => 'Kuota Terbatas',
            ])
            ->assertRedirect('/admin/language-tests');

        $this->assertDatabaseHas('language_tests', ['name' => 'Tes Baru', 'fee' => 200000]);

        $this->actingAs($this->admin())
            ->delete('/admin/language-tests/'.$test->id)
            ->assertRedirect('/admin/language-tests');

        $this->assertDatabaseMissing('language_tests', ['id' => $test->id]);
    }

    public function test_guest_cannot_create_content(): void
    {
        $this->post('/admin/language-tests', ['name' => 'Tes'])->assertRedirect('/login');
        $this->post('/admin/news', ['title' => 'Berita'])->assertRedirect('/login');
        $this->assertDatabaseCount('language_tests', 0);
    }

    public function test_admin_can_create_news_with_generated_slug(): void
    {
        $this->actingAs($this->admin())->post('/admin/news', [
            'title' => 'Berita Tanpa Slug',
            'body' => 'Isi berita.',
            'published_at' => now()->toDateString(),
            'is_published' => '1',
        ])->assertRedirect('/admin/news');

        $news = News::where('title', 'Berita Tanpa Slug')->first();

        $this->assertNotNull($news);
        $this->assertSame('berita-tanpa-slug', $news->slug);
        $this->assertDatabaseHas('news', ['slug' => 'berita-tanpa-slug']);
    }

    public function test_public_pages_render_after_content_created(): void
    {
        LanguageTest::create([
            'name' => 'Tes Publik',
            'language' => 'Inggris',
            'test_type' => 'Tes Kemampuan Bahasa Inggris',
            'description' => 'Deskripsi.',
            'test_date' => now()->addDays(6)->toDateString(),
            'start_time' => '08:00',
            'location' => 'Aula',
            'fee' => 100000,
            'quota' => 60,
            'registration_deadline' => now()->addDays(3)->toDateString(),
            'status' => 'Tersedia',
        ]);

        $this->get('/tes-bahasa')->assertOk()->assertSee('Tes Publik');
        $this->get('/')->assertOk()->assertSee('Tes Publik');
    }
}
