@extends('layouts.admin')

@section('title', 'Dashboard Administrator')
@section('subtitle', 'Ringkasan operasional pengujian bahasa & publikasi akademik')

@section('header-actions')
    <a href="{{ route('admin.language-tests.create') }}" class="btn-primary">
        <x-icon name="plus" :size="18" /> Tambah Jadwal Tes
    </a>
@endsection

@section('content')
    <div class="flex flex-col gap-6">
        {{-- Kartu statistik --}}
        <section aria-label="Statistik Layanan" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="card-accent card flex flex-col justify-between gap-1 p-5">
                <div class="flex items-center justify-between">
                    <span class="font-label text-label-md text-on-surface-variant">Total Jadwal Tes</span>
                    <x-icon name="calendar" :size="22" class="text-primary" />
                </div>
                <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $testCount }}</p>
                <span class="font-body text-body-sm text-success">{{ $openTestCount }} tes berstatus tersedia</span>
            </article>

            <article class="card-accent card flex flex-col justify-between gap-1 p-5">
                <div class="flex items-center justify-between">
                    <span class="font-label text-label-md text-on-surface-variant">Berita Terbit</span>
                    <x-icon name="news" :size="22" class="text-primary" />
                </div>
                <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $newsCount }}</p>
                <span class="font-body text-body-sm text-on-surface-variant">Artikel dipublikasikan</span>
            </article>

            <article class="card-accent card flex flex-col justify-between gap-1 p-5">
                <div class="flex items-center justify-between">
                    <span class="font-label text-label-md text-on-surface-variant">Pengumuman</span>
                    <x-icon name="megaphone" :size="22" class="text-warning" />
                </div>
                <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $announcementCount }}</p>
                <span class="font-body text-body-sm text-on-surface-variant">Pengumuman resmi</span>
            </article>

            <article class="card-accent card flex flex-col justify-between gap-1 p-5">
                <div class="flex items-center justify-between">
                    <span class="font-label text-label-md text-on-surface-variant">Program &amp; Fasilitas</span>
                    <x-icon name="book" :size="22" class="text-primary" />
                </div>
                <p class="font-headline text-headline-lg text-on-surface tabular-nums">{{ $programCount + $facilityCount }}</p>
                <span class="font-body text-body-sm text-on-surface-variant">{{ $programCount }} program · {{ $facilityCount }} fasilitas</span>
            </article>
        </section>

        {{-- Jadwal tes mendatang --}}
        <section aria-label="Jadwal Tes Terdekat" class="flex flex-col gap-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-title text-title-lg text-on-surface">Jadwal Tes Bahasa Mendatang</h2>
                <a href="{{ route('admin.language-tests.index') }}" class="font-label text-label-md text-primary hover:underline">Kelola Semua Jadwal →</a>
            </div>

            <div class="overflow-x-auto rounded-md border border-outline-variant border-t-2 border-t-accent bg-surface">
                <table class="w-full border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container">
                        <tr>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface">Nama Tes</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface">Tanggal</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface">Lokasi</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface">Tarif</th>
                            <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($upcomingTests as $test)
                            <tr class="transition-colors hover:bg-surface-container-low">
                                <td class="px-5 py-3.5">
                                    <a href="{{ route('admin.language-tests.edit', $test) }}" class="font-title text-title-sm text-on-surface hover:text-primary">{{ $test->name }}</a>
                                    <div class="font-body text-body-sm text-on-surface-variant">{{ $test->test_type }}</div>
                                </td>
                                <td class="px-5 py-3.5 font-body text-body-md tabular-nums text-on-surface">
                                    {{ $test->formatted_date }}
                                    <div class="text-body-sm text-on-surface-variant">{{ $test->formatted_time }}</div>
                                </td>
                                <td class="px-5 py-3.5 font-body text-body-md text-on-surface-variant">{{ $test->location }}</td>
                                <td class="px-5 py-3.5 font-title text-title-sm text-primary tabular-nums">{{ $test->fee_formatted }}</td>
                                <td class="px-5 py-3.5">@include('partials.badge-status', ['status' => $test->status])</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-6 text-center font-body text-body-md text-on-surface-variant">
                                    Belum ada jadwal tes mendatang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Akses cepat --}}
        <section aria-label="Akses Cepat" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <a href="{{ route('admin.news.create') }}" class="card flex items-center gap-3 p-5 transition-colors hover:bg-surface-container-low">
                <span class="flex h-10 w-10 items-center justify-center rounded bg-surface-container text-primary"><x-icon name="plus" :size="20" /></span>
                <span class="flex flex-col">
                    <span class="font-title text-title-md text-on-surface">Tulis Berita</span>
                    <span class="font-body text-body-sm text-on-surface-variant">Publikasikan kabar terbaru</span>
                </span>
            </a>
            <a href="{{ route('admin.announcements.create') }}" class="card flex items-center gap-3 p-5 transition-colors hover:bg-surface-container-low">
                <span class="flex h-10 w-10 items-center justify-center rounded bg-surface-container text-primary"><x-icon name="megaphone" :size="20" /></span>
                <span class="flex flex-col">
                    <span class="font-title text-title-md text-on-surface">Buat Pengumuman</span>
                    <span class="font-body text-body-sm text-on-surface-variant">Informasi resmi bertanggal</span>
                </span>
            </a>
            <a href="{{ route('admin.vision-mission.edit') }}" class="card flex items-center gap-3 p-5 transition-colors hover:bg-surface-container-low">
                <span class="flex h-10 w-10 items-center justify-center rounded bg-surface-container text-primary"><x-icon name="shield" :size="20" /></span>
                <span class="flex flex-col">
                    <span class="font-title text-title-md text-on-surface">Kelola Visi &amp; Misi</span>
                    <span class="font-body text-body-sm text-on-surface-variant">Perbarui konten institusi</span>
                </span>
            </a>
        </section>

        {{-- Berita terbaru --}}
        <section aria-label="Berita Terbaru" class="flex flex-col gap-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-title text-title-lg text-on-surface">Berita Terbaru</h2>
                <a href="{{ route('admin.news.index') }}" class="font-label text-label-md text-primary hover:underline">Kelola Berita →</a>
            </div>
            <div class="flex flex-col gap-2">
                @forelse ($recentNews as $item)
                    <a href="{{ route('admin.news.edit', $item) }}" class="card flex items-center justify-between gap-4 p-4 transition-colors hover:bg-surface-container-low">
                        <span class="flex flex-col">
                            <span class="font-title text-title-sm text-on-surface">{{ $item->title }}</span>
                            <span class="font-body text-body-sm text-on-surface-variant">Terbit {{ tanggal_indo($item->published_at) }}</span>
                        </span>
                        <x-icon name="edit" :size="18" class="text-primary" />
                    </a>
                @empty
                    <div class="card p-4 font-body text-body-md text-on-surface-variant">Belum ada berita.</div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
