<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\DirectorMessage;
use App\Models\Facility;
use App\Models\InstitutionProfile;
use App\Models\LanguageTest;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\VisionMission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedInstitutionProfile();
        $this->seedDirectorMessage();
        $this->seedVisionMission();
        $this->seedStudyPrograms();
        $this->seedFacilities();
        $this->seedLanguageTests();
        $this->seedNews();
        $this->seedAnnouncements();
    }

    private function seedInstitutionProfile(): void
    {
        InstitutionProfile::updateOrCreate(['id' => 1], [
            'name' => 'Lingua Center – Unit Bahasa',
            'tagline' => 'Unit Pelaksana Teknis Bahasa • Layanan Sertifikasi & Pelatihan Bahasa Akademik',
            'about' => 'Lingua Center – Unit Bahasa adalah unit pelaksana teknis yang melayani pelatihan bahasa akademik, penerjemahan resmi, serta pengujian kemahiran bahasa standar nasional maupun internasional bagi sivitas akademika dan masyarakat umum. Berdiri sejak 2015, unit ini menaungi laboratorium bahasa multimedia, ruang asesmen, dan tim pengampu bersertifikat yang berkomitmen menjamin mutu layanan bahasa.',
            'address' => 'Gedung Unit Bahasa Lt. 1–3, Kompleks Kampus Terpadu',
            'phone' => '(0274) 548-920',
            'email' => 'info@linguacenter.ac.id',
            'operating_hours' => 'Senin – Jumat, 08.00 – 16.00 WIB',
            'website' => 'linguacenter.ac.id',
        ]);
    }

    private function seedDirectorMessage(): void
    {
        DirectorMessage::updateOrCreate(['id' => 1], [
            'name' => 'Dr. Ratna Wijaya, M.Pd.',
            'role' => 'Kepala Unit Bahasa',
            'photo' => '/images/sambutan.svg',
            'message' => 'Selamat datang di Lingua Center – Unit Bahasa. Kami percaya bahwa penguasaan bahasa adalah pintu utama menuju kompetensi akademik dan karier yang berdaya saing. Melalui program pelatihan yang terstruktur dan layanan pengujian yang transparan, kami hadir untuk membantu setiap peserta mencapai target bahasanya. Kami mengundang Anda untuk menjelajahi jadwal tes, program pembelajaran, serta seluruh layanan yang kami sediakan.',
        ]);
    }

    private function seedVisionMission(): void
    {
        VisionMission::updateOrCreate(['id' => 1], [
            'vision' => 'Menjadi pusat layanan bahasa yang unggul dan terpercaya dalam membangun kompetensi bahasa akademik berstandar internasional bagi sivitas akademika dan masyarakat.',
            'missions' => [
                'Menyelenggarakan pelatihan bahasa yang terstruktur, terukur, dan sesuai kebutuhan peserta.',
                'Menyelenggarakan pengujian kemahiran bahasa yang objektif, transparan, dan akuntabel.',
                'Mengembangkan sumber daya pengampu serta fasilitas pembelajaran yang mutahir.',
                'Membangun kemitraan dengan lembaga sertifikasi bahasa nasional dan internasional.',
                'Memberikan layanan informasi jadwal, tarif, dan program yang mudah diakses seluruh pemangku kepentingan.',
            ],
        ]);
    }

    private function seedStudyPrograms(): void
    {
        $programs = [
            [
                'name' => 'Kursus Bahasa Inggris Intensif',
                'level' => 'Dasar – Mahir',
                'duration' => '3 bulan (12 pekan)',
                'description' => 'Program pengembangan empat keterampilan bahasa (listening, reading, writing, speaking) dengan kelas kecil dan evaluasi pekanan.',
                'image' => '/images/program-1.svg',
            ],
            [
                'name' => 'TOEFL Preparation',
                'level' => 'Menengah – Lanjut',
                'duration' => '2 bulan (8 pekan)',
                'description' => 'Persiapan menghadapi TOEFL Prediction dengan pembahasan soal structure, listening, dan reading serta simulasi ujian berkala.',
                'image' => '/images/program-2.svg',
            ],
            [
                'name' => 'IELTS Preparation',
                'level' => 'Menengah – Lanjut',
                'duration' => '2 bulan (8 pekan)',
                'description' => 'Latihan terfokus untuk empat modul IELTS termasuk sesi speaking bersama pengampu tersertifikasi.',
                'image' => '/images/program-3.svg',
            ],
            [
                'name' => 'TOEIC Preparation',
                'level' => 'Dasar – Mahir',
                'duration' => '6 pekan',
                'description' => 'Pelatihan kosakata bisnis dan strategi pengerjaan soal TOEIC untuk kebutuhan vokasi dan dunia kerja.',
                'image' => '/images/program-4.svg',
            ],
            [
                'name' => 'Kursus Bahasa Jepang Dasar',
                'level' => 'Pemula',
                'duration' => '3 bulan (12 pekan)',
                'description' => 'Pengenalan huruf hiragana, katakana, kosakata dasar, dan tata bahasa JLPT N5 dengan praktik percakapan rutin.',
                'image' => '/images/program-5.svg',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(
                ['slug' => Str::slug($program['name'])],
                $program + ['is_active' => true],
            );
        }
    }

    private function seedFacilities(): void
    {
        $facilities = [
            ['name' => 'Lab Bahasa Multimedia', 'description' => 'Laboratorium dengan 40 kursi, audio visual per pos, dan perangkat perekam untuk latihan listening dan speaking.', 'image' => '/images/fasilitas-1.svg'],
            ['name' => 'Ruang Seminar & Asesmen', 'description' => 'Ruang berkapasitas 30 peserta untuk simulasi ujian, workshop, dan sesi wawancara IELTS.', 'image' => '/images/fasilitas-2.svg'],
            ['name' => 'Perpustakaan Sumber Belajar', 'description' => 'Koleksi buku, modul, dan referensi tes bahasa nasional maupun internasional yang dapat dipinjam peserta.', 'image' => '/images/fasilitas-3.svg'],
            ['name' => 'Aula Unit Bahasa', 'description' => 'Aula utama lt. 1 untuk pelaksanaan tes skala besar dan kegiatan pengumuman hasil ujian.', 'image' => '/images/fasilitas-4.svg'],
            ['name' => 'Ruang Kelas Ber-AC', 'description' => 'Ruang kelas nyaman dengan kapasitas 20 peserta dan papan tulis interaktif.', 'image' => '/images/fasilitas-5.svg'],
            ['name' => 'Wi-Fi & Sumber Belajar Digital', 'description' => 'Akses internet dan platform belajar daring untuk pendampingan materi di luar jam kelas.', 'image' => '/images/fasilitas-6.svg'],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(
                ['name' => $facility['name']],
                $facility + ['is_active' => true],
            );
        }
    }

    private function seedLanguageTests(): void
    {
        $tests = [
            [
                'name' => 'TOEFL Prediction – Gelombang I',
                'language' => 'Inggris',
                'test_type' => 'TOEFL Prediction',
                'description' => 'Simulasi TOEFL Institutional Test Program (ITP) berisi structure, listening, dan reading. Peserta menerima lembar jawaban serta estimasi skor resmi institusi.',
                'test_date' => now()->addDays(19)->toDateString(),
                'start_time' => '08:30',
                'location' => 'Lab Bahasa Multimedia Lt. 2',
                'fee' => 150000,
                'quota' => 40,
                'registration_deadline' => now()->addDays(16)->toDateString(),
                'status' => 'Tersedia',
            ],
            [
                'name' => 'IELTS Preparation Test – Simulasi Lengkap',
                'language' => 'Inggris',
                'test_type' => 'IELTS Preparation Test',
                'description' => 'Simulasi lengkap empat modul: Listening, Reading, Writing, dan Speaking termasuk sesi wawancara dengan pengampu tersertifikasi.',
                'test_date' => now()->addDays(26)->toDateString(),
                'start_time' => '09:00',
                'location' => 'Ruang Seminar & Asesmen Lt. 3',
                'fee' => 350000,
                'quota' => 20,
                'registration_deadline' => now()->addDays(23)->toDateString(),
                'status' => 'Kuota Terbatas',
            ],
            [
                'name' => 'TOEIC Prediction – Sesi Reguler',
                'language' => 'Inggris',
                'test_type' => 'TOEIC Prediction',
                'description' => 'Prediksi skor TOEIC Listening & Reading untuk kebutuhan vokasi dan karier. Termasuk pembahasan soal setelah ujian.',
                'test_date' => now()->addDays(33)->toDateString(),
                'start_time' => '13:00',
                'location' => 'Lab Bahasa Multimedia Lt. 2',
                'fee' => 175000,
                'quota' => 40,
                'registration_deadline' => now()->addDays(30)->toDateString(),
                'status' => 'Tersedia',
            ],
            [
                'name' => 'Tes Kemampuan Bahasa Inggris – Gelombang I',
                'language' => 'Inggris',
                'test_type' => 'Tes Kemampuan Bahasa Inggris',
                'description' => 'Pemetaan kemampuan bahasa Inggris sivitas akademika untuk kebutuhan beasiswa internal dan pemilihan kelas lanjutan.',
                'test_date' => now()->addDays(40)->toDateString(),
                'start_time' => '08:30',
                'location' => 'Aula Utama Unit Bahasa Lt. 1',
                'fee' => 100000,
                'quota' => 60,
                'registration_deadline' => now()->addDays(37)->toDateString(),
                'status' => 'Tersedia',
            ],
            [
                'name' => 'TOEFL Prediction – Sesi Yudisium',
                'language' => 'Inggris',
                'test_type' => 'TOEFL Prediction',
                'description' => 'Sesi tambahan khusus peserta yudisium dengan kapasitas terbatas dan pembahasan intensif hasil ujian.',
                'test_date' => now()->addDays(47)->toDateString(),
                'start_time' => '13:30',
                'location' => 'Lab Bahasa Multimedia Lt. 2',
                'fee' => 150000,
                'quota' => 30,
                'registration_deadline' => now()->addDays(44)->toDateString(),
                'status' => 'Penuh',
            ],
            [
                'name' => 'IELTS Preparation Test – Sesi Lanjutan',
                'language' => 'Inggris',
                'test_type' => 'IELTS Preparation Test',
                'description' => 'Sesi lanjutan bagi peserta yang telah menyelesaikan program IELTS Preparation, fokus pada peningkatan skor writing dan speaking.',
                'test_date' => now()->addDays(54)->toDateString(),
                'start_time' => '09:00',
                'location' => 'Ruang Seminar & Asesmen Lt. 3',
                'fee' => 350000,
                'quota' => 20,
                'registration_deadline' => now()->addDays(51)->toDateString(),
                'status' => 'Tersedia',
            ],
            [
                'name' => 'TOEIC Prediction – Sesi Khusus Vokasi',
                'language' => 'Inggris',
                'test_type' => 'TOEIC Prediction',
                'description' => 'Sesi khusus mahasiswa program vokasi dengan pendampingan kosakata bisnis sebelum pelaksanaan tes.',
                'test_date' => now()->addDays(68)->toDateString(),
                'start_time' => '10:00',
                'location' => 'Lab Bahasa Multimedia Lt. 2',
                'fee' => 175000,
                'quota' => 40,
                'registration_deadline' => now()->addDays(65)->toDateString(),
                'status' => 'Tersedia',
            ],
            [
                'name' => 'Tes Kemampuan Bahasa Inggris – Gelombang Terakhir',
                'language' => 'Inggris',
                'test_type' => 'Tes Kemampuan Bahasa Inggris',
                'description' => 'Gelombang terakhir semester berjalan untuk pemetaan kemampuan bahasa dan seleksi beasiswa internal.',
                'test_date' => now()->addDays(82)->toDateString(),
                'start_time' => '08:30',
                'location' => 'Aula Utama Unit Bahasa Lt. 1',
                'fee' => 100000,
                'quota' => 60,
                'registration_deadline' => now()->addDays(79)->toDateString(),
                'status' => 'Tersedia',
            ],
        ];

        foreach ($tests as $test) {
            LanguageTest::updateOrCreate(
                ['name' => $test['name']],
                $test,
            );
        }
    }

    private function seedNews(): void
    {
        $news = [
            [
                'title' => 'Pendaftaran Tes Bahasa Semester Genap Dibuka',
                'excerpt' => 'Pendaftaran seluruh layanan tes bahasa semester genap resmi dibuka melalui portal Unit Bahasa.',
                'body' => 'Lingua Center – Unit Bahasa membuka pendaftaran seluruh layanan tes bahasa untuk semester genap mulai pekan ini. Peserta dapat melihat jadwal, tarif, dan kuota pada halaman Jadwal Tes Bahasa.\n\nPendaftaran dilakukan secara luring di loket Unit Bahasa pada jam operasional. Peserta diimbau membawa identitas resmi dan bukti pembayaran saat hari pelaksanaan.',
                'image' => '/images/berita-1.svg',
                'published_at' => now()->subDays(3)->toDateString(),
            ],
            [
                'title' => 'Unit Bahasa Tambah Sesi TOEFL Prediction Yudisium',
                'excerpt' => 'Menjawab tingginya kebutuhan, unit menambah sesi TOEFL Prediction khusus peserta yudisium.',
                'body' => 'Tingginya permintaan peserta yudisium mendorong Unit Bahasa menambah satu sesi TOEFL Prediction pada periode mendatang. Sesi ini menggunakan kuota terbatas dan ditutup otomatis saat kuota terpenuhi.\n\nInformasi lengkap dapat dilihat pada halaman detail jadwal tes bahasa.',
                'image' => '/images/berita-2.svg',
                'published_at' => now()->subDays(7)->toDateString(),
            ],
            [
                'title' => 'Workshop Penulisan Akademik Bahasa Inggris',
                'excerpt' => 'Workshop satu hari untuk meningkatkan keterampilan menulis esai ilmiah berbahasa Inggris.',
                'body' => 'Unit Bahasa menyelenggarakan workshop penulisan akademik berbahasa Inggris bersama pengampu bersertifikat. Materi mencakup struktur esai, sitasi, serta latihan penyuntingan bersama.\n\nKuota peserta terbatas untuk menjaga kualitas interaksi.',
                'image' => '/images/berita-3.svg',
                'published_at' => now()->subDays(12)->toDateString(),
            ],
            [
                'title' => 'Laboratorium Bahasa Multimedia Resmi Diperbarui',
                'excerpt' => 'Laboratorium bahasa kini dilengkapi sistem audio digital per posisi peserta.',
                'body' => 'Pembaruan laboratorium bahasa multimedia menambah sistem audio digital pada seluruh 40 posisi peserta, memungkinkan perekaman sesi speaking dan latihan listening yang lebih akurat.\n\nFasilitas baru ini langsung digunakan untuk kelas intensif dan simulasi tes.',
                'image' => '/images/berita-4.svg',
                'published_at' => now()->subDays(20)->toDateString(),
            ],
            [
                'title' => 'Hasil Sertifikat Tes Bahasa Dapat Diambil di Loket',
                'excerpt' => 'Sertifikat hasil tes telah tersedia untuk diambil pada jam operasional Unit Bahasa.',
                'body' => 'Sertifikat hasil tes bahasa periode sebelumnya telah selesai dicetak dan dapat diambil di loket Unit Bahasa dengan menunjukkan kartu peserta.\n\nPeserta yang berhalangan hadir dapat memberi kuasa tertulis kepada pihak lain.',
                'image' => '/images/berita-5.svg',
                'published_at' => now()->subDays(28)->toDateString(),
            ],
        ];

        foreach ($news as $item) {
            News::updateOrCreate(
                ['slug' => Str::slug($item['title'])],
                $item + ['is_published' => true],
            );
        }
    }

    private function seedAnnouncements(): void
    {
        $announcements = [
            [
                'title' => 'Jadwal Layanan Loket Selama Libur Akhir Tahun',
                'body' => 'Loket Unit Bahasa buka Senin – Rabu pukul 08.00 – 14.00 WIB selama masa libur akhir tahun. Layanan tes bahasa dilanjutkan sesuai jadwal yang tertera pada portal.',
                'published_at' => now()->subDays(2)->toDateString(),
                'expires_at' => now()->addDays(10)->toDateString(),
            ],
            [
                'title' => 'Batas Pendaftaran Tes Gelombang I',
                'body' => 'Pendaftaran TOEFL Prediction Gelombang I ditutup tiga hari sebelum pelaksanaan. Kuota hanya dihitung setelah pembayaran diterima di loket.',
                'published_at' => now()->subDays(5)->toDateString(),
                'expires_at' => now()->addDays(20)->toDateString(),
            ],
            [
                'title' => 'Perubahan Lokasi Pelaksanaan IELTS Preparation Test',
                'body' => 'Pelaksanaan IELTS Preparation Test dipindahkan ke Ruang Seminar & Asesmen Lt. 3. Peserta harap hadir 30 menit lebih awal untuk registrasi.',
                'published_at' => now()->subDays(9)->toDateString(),
                'expires_at' => now()->addDays(26)->toDateString(),
            ],
            [
                'title' => 'Wajib Membawa Kartu Peserta Saat Tes',
                'body' => 'Seluruh peserta wajib membawa kartu peserta dan identitas resmi. Peserta tanpa kartu peserta tidak diperkenankan mengikuti tes.',
                'published_at' => now()->subDays(14)->toDateString(),
                'expires_at' => null,
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::updateOrCreate(
                ['slug' => Str::slug($item['title'])],
                $item + ['is_published' => true],
            );
        }
    }
}
