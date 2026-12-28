<footer id="kontak" class="border-t border-primary-hover bg-primary text-on-primary">
    <div class="container-page grid grid-cols-1 gap-8 py-12 md:grid-cols-2 lg:grid-cols-12 lg:gap-8">
        <div class="flex flex-col gap-3 lg:col-span-4">
            <div class="flex items-center gap-2">
                <span class="flex h-9 w-9 items-center justify-center rounded bg-accent text-on-accent">
                    <x-icon name="school" :size="20" />
                </span>
                <span class="font-headline text-title-lg text-on-primary">Lingua Center – Unit Bahasa</span>
            </div>
            <p class="font-body text-body-sm text-primary-container">
                Unit Pelaksana Teknis Bahasa yang melayani pelatihan bahasa akademik, penerjemahan resmi, dan pengujian kemahiran bahasa standar nasional maupun internasional.
            </p>
        </div>

        <div class="flex flex-col gap-2 lg:col-span-2">
            <h3 class="font-label text-label-lg text-accent-container">Tautan Cepat</h3>
            <a href="{{ route('home') }}" class="font-body text-body-sm text-on-primary hover:underline">Beranda</a>
            <a href="{{ route('profil') }}" class="font-body text-body-sm text-on-primary hover:underline">Profil</a>
            <a href="{{ route('visi-misi') }}" class="font-body text-body-sm text-on-primary hover:underline">Visi &amp; Misi</a>
            <a href="{{ route('program') }}" class="font-body text-body-sm text-on-primary hover:underline">Program</a>
            <a href="{{ route('fasilitas') }}" class="font-body text-body-sm text-on-primary hover:underline">Fasilitas</a>
        </div>

        <div class="flex flex-col gap-2 lg:col-span-3">
            <h3 class="font-label text-label-lg text-accent-container">Layanan Tes Bahasa</h3>
            @foreach (\App\Models\LanguageTest::TYPES as $type)
                <a href="{{ route('tes.index', ['test_type' => $type]) }}" class="font-body text-body-sm text-on-primary hover:underline">{{ $type }}</a>
            @endforeach
            <a href="{{ route('berita.index') }}" class="font-body text-body-sm text-on-primary hover:underline">Berita Terbaru</a>
        </div>

        <div class="flex flex-col gap-2 lg:col-span-3">
            <h3 class="font-label text-label-lg text-accent-container">Kontak Resmi</h3>
            @php($footerProfile = \App\Models\InstitutionProfile::current())
            <p class="font-body text-body-sm text-on-primary">{{ $footerProfile->address ?? 'Gedung Unit Bahasa Lt. 1–3, Kompleks Kampus Terpadu' }}</p>
            <p class="font-body text-body-sm text-primary-container">{{ $footerProfile->operating_hours ?? 'Senin – Jumat, 08.00 – 16.00 WIB' }}</p>
            <p class="font-body text-body-sm text-on-primary">{{ $footerProfile->email ?? 'info@linguacenter.ac.id' }}</p>
            <p class="font-body text-body-sm tabular-nums text-on-primary">{{ $footerProfile->phone ?? '(0274) 548-920' }}</p>
            <a href="{{ route('kontak') }}" class="mt-1 inline-flex items-center gap-1 font-label text-label-sm text-accent-container hover:underline">
                Halaman kontak <x-icon name="arrow-right" :size="14" />
            </a>
        </div>
    </div>

    <div class="border-t border-primary-hover">
        <div class="container-page flex flex-wrap items-center justify-between gap-2 py-4">
            <p class="font-body text-body-sm text-primary-container">© {{ date('Y') }} Lingua Center – Unit Bahasa. Seluruh hak cipta dilindungi.</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('pengumuman.index') }}" class="font-label text-label-sm text-accent-container hover:underline">Pengumuman</a>
                <a href="{{ route('login') }}" class="font-label text-label-sm text-accent-container hover:underline">Masuk Staf &amp; Admin</a>
            </div>
        </div>
    </div>
</footer>
