<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_returns_success(): void
    {
        $this->get('/')->assertOk()->assertSee('Lingua Center');
    }

    public function test_public_pages_are_accessible_without_login(): void
    {
        $pages = [
            '/profil',
            '/visi-misi',
            '/program',
            '/fasilitas',
            '/berita',
            '/pengumuman',
            '/tes-bahasa',
            '/kontak',
        ];

        foreach ($pages as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_homepage_shows_seeded_sections(): void
    {
        StudyProgram::create([
            'name' => 'Kursus Bahasa Inggris Intensif',
            'slug' => 'kursus-bahasa-inggris-intensif',
            'description' => 'Program uji coba.',
            'is_active' => true,
        ]);

        Facility::create([
            'name' => 'Lab Bahasa Multimedia',
            'description' => 'Laboratorium uji coba.',
            'is_active' => true,
        ]);

        News::create([
            'title' => 'Berita Uji Coba',
            'slug' => 'berita-uji-coba',
            'body' => 'Isi berita uji coba.',
            'published_at' => now()->toDateString(),
            'is_published' => true,
        ]);

        Announcement::create([
            'title' => 'Pengumuman Uji Coba',
            'slug' => 'pengumuman-uji-coba',
            'body' => 'Isi pengumuman uji coba.',
            'published_at' => now()->toDateString(),
            'is_published' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Beranda')
            ->assertSee('Kursus Bahasa Inggris Intensif')
            ->assertSee('Lab Bahasa Multimedia')
            ->assertSee('Berita Uji Coba')
            ->assertSee('Pengumuman Uji Coba');
    }

    public function test_news_detail_uses_slug_binding(): void
    {
        $news = News::create([
            'title' => 'Berita Detail',
            'slug' => 'berita-detail',
            'body' => 'Isi lengkap berita detail.',
            'published_at' => now()->toDateString(),
            'is_published' => true,
        ]);

        $this->get('/berita/'.$news->slug)
            ->assertOk()
            ->assertSee('Berita Detail')
            ->assertSee('Isi lengkap berita detail.');
    }

    public function test_unpublished_news_returns_404(): void
    {
        $news = News::create([
            'title' => 'Berita Draft',
            'slug' => 'berita-draft',
            'body' => 'Draft.',
            'published_at' => now()->toDateString(),
            'is_published' => false,
        ]);

        $this->get('/berita/'.$news->slug)->assertNotFound();
    }
}
