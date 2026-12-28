<?php

namespace Tests\Feature;

use App\Models\LanguageTest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguageTestPublicTest extends TestCase
{
    use RefreshDatabase;

    private function makeTest(array $overrides = []): LanguageTest
    {
        return LanguageTest::create(array_merge([
            'name' => 'TOEFL Prediction – Gelombang I',
            'language' => 'Inggris',
            'test_type' => 'TOEFL Prediction',
            'description' => 'Simulasi TOEFL ITP.',
            'test_date' => now()->addDays(10)->toDateString(),
            'start_time' => '08:30',
            'location' => 'Lab Bahasa Multimedia Lt. 2',
            'fee' => 150000,
            'quota' => 40,
            'registration_deadline' => now()->addDays(7)->toDateString(),
            'status' => 'Tersedia',
        ], $overrides));
    }

    public function test_schedule_page_lists_tests_without_login(): void
    {
        $this->makeTest();

        $this->get('/tes-bahasa')
            ->assertOk()
            ->assertSee('TOEFL Prediction – Gelombang I')
            ->assertSee('Rp 150.000');
    }

    public function test_search_filters_by_keyword(): void
    {
        $this->makeTest();
        $this->makeTest([
            'name' => 'IELTS Preparation Test – Simulasi',
            'test_type' => 'IELTS Preparation Test',
            'location' => 'Ruang Seminar Lt. 3',
            'fee' => 350000,
        ]);

        $this->get('/tes-bahasa?q=IELTS')
            ->assertOk()
            ->assertSee('IELTS Preparation Test – Simulasi')
            ->assertDontSee('TOEFL Prediction – Gelombang I');
    }

    public function test_filter_by_test_type(): void
    {
        $this->makeTest();
        $this->makeTest([
            'name' => 'TOEIC Prediction – Sesi Reguler',
            'test_type' => 'TOEIC Prediction',
        ]);

        $this->get('/tes-bahasa?test_type='.urlencode('TOEIC Prediction'))
            ->assertOk()
            ->assertSee('TOEIC Prediction – Sesi Reguler')
            ->assertDontSee('TOEFL Prediction – Gelombang I');
    }

    public function test_invalid_test_type_filter_is_ignored(): void
    {
        $this->makeTest();

        $this->get('/tes-bahasa?test_type='.urlencode('Jenis Tidak Sah'))
            ->assertOk()
            ->assertSee('TOEFL Prediction – Gelombang I');
    }

    public function test_detail_page_shows_all_key_fields(): void
    {
        $test = $this->makeTest();

        $this->get('/tes-bahasa/'.$test->id)
            ->assertOk()
            ->assertSee('TOEFL Prediction – Gelombang I')
            ->assertSee('Rp 150.000')
            ->assertSee('Lab Bahasa Multimedia Lt. 2')
            ->assertSee('40')
            ->assertSee('Tersedia');
    }

    public function test_fee_is_formatted_as_rupiah(): void
    {
        $test = $this->makeTest(['fee' => 350000]);

        $this->assertSame('Rp 350.000', $test->fee_formatted);
    }
}
