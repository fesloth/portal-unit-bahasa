@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    {{-- Hero --}}
    <section class="border-b border-outline-variant bg-surface">
        <div class="container-page grid grid-cols-1 items-center gap-8 py-12 lg:grid-cols-12 lg:py-16">
            <div class="flex flex-col gap-5 lg:col-span-6">
                <p class="eyebrow">Pusat Layanan Bahasa Resmi</p>
                <h1 class="font-display text-display-lg-mobile text-on-surface lg:text-display-lg">
                    Membangun Kompetensi Bahasa Akademik Berstandar Internasional
                </h1>
                <p class="max-w-prose font-body text-body-lg text-on-surface-variant">
                    Lingua Center – Unit Bahasa menyelenggarakan pelatihan bahasa intensif serta uji kemahiran TOEFL Prediction, IELTS Preparation, TOEIC, dan Tes Kemampuan Bahasa Inggris bagi sivitas akademika dan masyarakat umum.
                </p>
                <div class="flex flex-wrap items-center gap-4">
                    <a href="{{ route('tes.index') }}" class="btn-primary">
                        Lihat Jadwal &amp; Tarif <x-icon name="arrow-right" :size="18" />
                    </a>
                    <a href="{{ route('program') }}" class="btn-secondary">Jelajahi Program</a>
                </div>
                <div class="grid grid-cols-3 gap-4 border-t border-outline-variant pt-4">
                    <div class="border-l-2 border-accent pl-2">
                        <p class="font-headline text-title-md tabular-nums text-primary">4 Jenis Tes</p>
                        <p class="font-body text-body-sm text-on-surface-variant">Sertifikasi Resmi</p>
                    </div>
                    <div class="border-l-2 border-accent pl-2">
                        <p class="font-headline text-title-md tabular-nums text-primary">Mulai Rp 100rb</p>
                        <p class="font-body text-body-sm text-on-surface-variant">Tarif Terstandar</p>
                    </div>
                    <div class="border-l-2 border-accent pl-2">
                        <p class="font-headline text-title-md tabular-nums text-primary">3 Hari Kerja</p>
                        <p class="font-body text-body-sm text-on-surface-variant">Terbit Sertifikat</p>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-6">
                <img src="/images/hero.svg" alt="Suasana pembelajaran di Lingua Center Unit Bahasa"
                     class="aspect-[16/10] w-full rounded-lg border-2 border-outline-variant bg-surface-container object-cover"
                     width="800" height="500">
            </div>
        </div>
    </section>

    {{-- Sambutan + Visi Misi --}}
    <section id="profil" class="py-12 lg:py-16">
        <div class="container-page grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
            <article class="card grid grid-cols-1 items-center gap-6 p-6 md:grid-cols-12 lg:col-span-7 lg:p-8">
                <div class="md:col-span-5">
                    <img src="{{ $director->photo ?? '/images/sambutan.svg' }}"
                         alt="Foto {{ $director->name ?? 'Kepala Unit Bahasa' }}"
                         class="aspect-square w-full rounded-md border border-outline-variant object-cover"
                         width="400" height="400">
                </div>
                <div class="flex flex-col gap-3 md:col-span-7">
                    <p class="eyebrow">Sambutan Kepala Unit</p>
                    <h2 class="font-headline text-headline-md text-on-surface">Selamat Datang di Lingua Center</h2>
                    <p class="font-body text-body-md text-on-surface-variant">
                        {{ \Illuminate\Support\Str::limit($director->message ?? 'Sambutan kepala Unit Bahasa belum tersedia.', 320) }}
                    </p>
                    <div class="flex flex-col">
                        <span class="font-label text-label-lg text-primary">{{ $director->name ?? 'Kepala Unit Bahasa' }}</span>
                        <span class="font-body text-body-sm text-on-surface-variant">{{ $director->role ?? '' }}</span>
                    </div>
                    <a href="{{ route('profil') }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:underline">
                        Baca selengkapnya <x-icon name="arrow-right" :size="14" />
                    </a>
                </div>
            </article>

            <div class="flex flex-col gap-4 lg:col-span-5">
                <article class="rounded-md bg-primary p-6 text-on-primary">
                    <p class="font-label text-label-md uppercase tracking-wider text-accent-container">Visi</p>
                    <p class="mt-2 font-headline text-headline-sm text-on-primary">
                        {{ \Illuminate\Support\Str::limit($visionMission->vision ?? 'Visi Unit Bahasa belum tersedia.', 220) }}
                    </p>
                </article>
                <article class="card-accent card p-6">
                    <p class="font-label text-label-md uppercase tracking-wider text-primary">Misi</p>
                    <ol class="mt-3 flex flex-col gap-2">
                        @foreach (array_slice($visionMission->missions ?? [], 0, 4) as $index => $mission)
                            <li class="flex gap-2 font-body text-body-sm text-on-surface-variant">
                                <span class="font-label text-label-sm text-accent">{{ $index + 1 }}.</span>
                                <span>{{ $mission }}</span>
                            </li>
                        @endforeach
                        @empty($visionMission->missions ?? [])
                            <li class="font-body text-body-sm text-on-surface-variant">Misi Unit Bahasa belum tersedia.</li>
                        @endempty
                    </ol>
                    <a href="{{ route('visi-misi') }}" class="mt-3 inline-flex items-center gap-1 font-label text-label-md text-primary hover:underline">
                        Visi &amp; misi lengkap <x-icon name="arrow-right" :size="14" />
                    </a>
                </article>
            </div>
        </div>
    </section>

    {{-- Program --}}
    <section id="program" class="border-y border-outline-variant bg-background py-12 lg:py-16">
        <div class="container-page flex flex-col gap-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="flex flex-col gap-2">
                    <p class="eyebrow">Program Pembelajaran</p>
                    <h2 class="section-title">Program Bahasa &amp; Sertifikasi</h2>
                </div>
                <a href="{{ route('program') }}" class="btn-secondary">Semua Program</a>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($programs as $program)
                    <article class="card-accent card flex h-full flex-col justify-between gap-4 p-6">
                        <div class="flex flex-col gap-2">
                            <span class="font-label text-label-sm uppercase tracking-wide text-accent">{{ $program->level ?? 'Program' }}</span>
                            <h3 class="font-title text-title-lg text-on-surface">{{ $program->name }}</h3>
                            <p class="font-body text-body-md text-on-surface-variant">
                                {{ \Illuminate\Support\Str::limit($program->description ?? '', 130) }}
                            </p>
                        </div>
                        <div class="flex items-center justify-between border-t border-outline-variant pt-3">
                            <span class="font-body text-body-sm text-on-surface-variant">{{ $program->duration ?? '-' }}</span>
                        </div>
                    </article>
                @empty
                    <p class="font-body text-body-md text-on-surface-variant">Belum ada program yang dipublikasikan.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Fasilitas --}}
    <section class="py-12 lg:py-16">
        <div class="container-page flex flex-col gap-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="flex flex-col gap-2">
                    <p class="eyebrow">Sarana Penunjang</p>
                    <h2 class="section-title">Fasilitas Pembelajaran &amp; Pengujian</h2>
                </div>
                <a href="{{ route('fasilitas') }}" class="btn-secondary">Semua Fasilitas</a>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($facilities as $facility)
                    <article class="card flex gap-4 p-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded bg-surface-container text-primary">
                            <x-icon name="building" :size="22" />
                        </span>
                        <div class="flex flex-col gap-1">
                            <h3 class="font-title text-title-md text-on-surface">{{ $facility->name }}</h3>
                            <p class="font-body text-body-sm text-on-surface-variant">
                                {{ \Illuminate\Support\Str::limit($facility->description ?? '', 120) }}
                            </p>
                        </div>
                    </article>
                @empty
                    <p class="font-body text-body-md text-on-surface-variant">Belum ada fasilitas yang dipublikasikan.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Jadwal Tes Terdekat (Modul Khusus) --}}
    <section class="border-y border-outline-variant bg-surface py-12 lg:py-16">
        <div class="container-page flex flex-col gap-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="flex flex-col gap-2">
                    <p class="eyebrow">Modul Khusus Layanan Bahasa</p>
                    <h2 class="section-title">Jadwal Tes Mendatang</h2>
                </div>
                <a href="{{ route('tes.index') }}" class="btn-secondary">Lihat Semua Jadwal</a>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($upcomingTests as $test)
                    <article class="card-accent card flex h-full flex-col justify-between gap-4 p-6">
                        <div class="flex flex-col gap-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="badge border border-accent text-primary">{{ $test->test_type }}</span>
                                @include('partials.badge-status', ['status' => $test->status])
                            </div>
                            <h3 class="font-title text-title-lg text-on-surface">{{ $test->name }}</h3>
                            <ul class="flex flex-col gap-1.5 font-body text-body-sm text-on-surface-variant">
                                <li class="flex items-center gap-2"><x-icon name="calendar" :size="16" class="text-primary" /> {{ $test->formatted_date }}</li>
                                <li class="flex items-center gap-2"><x-icon name="clock" :size="16" class="text-primary" /> {{ $test->formatted_time }}</li>
                                <li class="flex items-center gap-2"><x-icon name="pin" :size="16" class="text-primary" /> {{ $test->location }}</li>
                            </ul>
                        </div>
                        <div class="flex items-center justify-between gap-3 border-t border-outline-variant pt-3">
                            <span class="font-title text-title-md text-primary tabular-nums">{{ $test->fee_formatted }}</span>
                            <a href="{{ route('tes.show', $test) }}" class="btn-primary px-4 py-1.5 text-label-md">Lihat Detail</a>
                        </div>
                    </article>
                @empty
                    <div class="card col-span-full p-6 text-center font-body text-body-md text-on-surface-variant">
                        Belum ada jadwal tes mendatang. Silakan lihat seluruh jadwal pada halaman
                        <a href="{{ route('tes.index') }}" class="text-primary underline">Jadwal Tes Bahasa</a>.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Berita & Pengumuman --}}
    <section class="py-12 lg:py-16">
        <div class="container-page grid grid-cols-1 gap-8 lg:grid-cols-12">
            <div class="flex flex-col gap-4 lg:col-span-7">
                <div class="flex items-end justify-between gap-4">
                    <h2 class="font-headline text-headline-md text-on-surface">Berita Terbaru</h2>
                    <a href="{{ route('berita.index') }}" class="font-label text-label-md text-primary hover:underline">Semua berita →</a>
                </div>
                <div class="flex flex-col gap-4">
                    @forelse ($news as $item)
                        <a href="{{ route('berita.show', $item) }}" class="card flex flex-col gap-4 p-4 transition-colors hover:bg-surface-container sm:flex-row">
                            <img src="{{ $item->image ?: '/images/default.svg' }}" alt="{{ $item->title }}"
                                 class="h-32 w-full shrink-0 rounded object-cover sm:h-24 sm:w-40" width="800" height="500">
                            <div class="flex flex-col gap-1">
                                <span class="font-body text-body-sm text-on-surface-variant">{{ tanggal_indo($item->published_at) }}</span>
                                <h3 class="font-title text-title-md text-on-surface">{{ $item->title }}</h3>
                                <p class="font-body text-body-sm text-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->excerpt ?? $item->body, 120) }}</p>
                            </div>
                        </a>
                    @empty
                        <div class="card p-6 font-body text-body-md text-on-surface-variant">Belum ada berita.</div>
                    @endforelse
                </div>
            </div>

            <div class="flex flex-col gap-4 lg:col-span-5">
                <div class="flex items-end justify-between gap-4">
                    <h2 class="font-headline text-headline-md text-on-surface">Pengumuman Resmi</h2>
                    <a href="{{ route('pengumuman.index') }}" class="font-label text-label-md text-primary hover:underline">Semua →</a>
                </div>
                <div class="flex flex-col gap-3">
                    @forelse ($announcements as $item)
                        <a href="{{ route('pengumuman.show', $item) }}" class="card-accent card flex gap-3 p-4 transition-colors hover:bg-surface-container">
                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-accent-container text-on-accent-container">
                                <x-icon name="megaphone" :size="16" />
                            </span>
                            <div class="flex flex-col gap-1">
                                <h3 class="font-title text-title-sm text-on-surface">{{ $item->title }}</h3>
                                <span class="font-body text-body-sm text-on-surface-variant">{{ tanggal_indo($item->published_at) }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="card p-6 font-body text-body-md text-on-surface-variant">Belum ada pengumuman.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
