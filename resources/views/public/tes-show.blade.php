@extends('layouts.app')

@section('title', 'Detail Tes — '.$test->name)

@section('content')
    <section class="border-b border-outline-variant bg-surface">
        <div class="container-page flex flex-col gap-3 py-10">
            <a href="{{ route('tes.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:underline">
                <x-icon name="chevron-left" :size="16" /> Kembali ke jadwal tes
            </a>
            <div class="flex flex-wrap items-center gap-2">
                <span class="badge border border-accent text-primary">{{ $test->test_type }}</span>
                @include('partials.badge-status', ['status' => $test->status])
            </div>
            <h1 class="font-headline text-headline-lg-mobile text-balance text-on-surface lg:text-headline-lg">{{ $test->name }}</h1>
            <p class="max-w-prose font-body text-body-lg text-on-surface-variant">
                Bahasa {{ $test->language }} • Pendaftaran ditutup {{ tanggal_indo($test->registration_deadline) }}
            </p>
        </div>
    </section>

    <section class="py-10 lg:py-14">
        <div class="container-page grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="flex flex-col gap-6 lg:col-span-8">
                <article class="card flex flex-col gap-4 p-6 lg:p-8">
                    <h2 class="font-headline text-headline-sm text-on-surface">Tentang Tes Ini</h2>
                    <div class="font-body text-body-lg leading-relaxed text-on-surface-variant">
                        @foreach (preg_split('/\n\s*\n/', (string) ($test->description ?? '')) as $paragraph)
                            @if (trim($paragraph) !== '')
                                <p class="mb-4">{{ $paragraph }}</p>
                            @endif
                        @endforeach
                        @unless (trim((string) ($test->description ?? '')) !== '')
                            <p>Deskripsi tes belum tersedia.</p>
                        @endunless
                    </div>
                </article>

                <article class="card p-6 lg:p-8">
                    <h2 class="font-headline text-headline-sm text-on-surface">Informasi Pelaksanaan</h2>
                    <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="rounded-md bg-surface-container-low p-4">
                            <dt class="flex items-center gap-2 font-label text-label-md text-on-surface-variant"><x-icon name="calendar" :size="16" class="text-primary" /> Tanggal Tes</dt>
                            <dd class="mt-1 font-title text-title-md text-on-surface tabular-nums">{{ $test->formatted_date }}</dd>
                        </div>
                        <div class="rounded-md bg-surface-container-low p-4">
                            <dt class="flex items-center gap-2 font-label text-label-md text-on-surface-variant"><x-icon name="clock" :size="16" class="text-primary" /> Jam Mulai</dt>
                            <dd class="mt-1 font-title text-title-md text-on-surface tabular-nums">{{ $test->formatted_time }}</dd>
                        </div>
                        <div class="rounded-md bg-surface-container-low p-4">
                            <dt class="flex items-center gap-2 font-label text-label-md text-on-surface-variant"><x-icon name="pin" :size="16" class="text-primary" /> Lokasi</dt>
                            <dd class="mt-1 font-title text-title-md text-on-surface">{{ $test->location }}</dd>
                        </div>
                        <div class="rounded-md bg-surface-container-low p-4">
                            <dt class="flex items-center gap-2 font-label text-label-md text-on-surface-variant"><x-icon name="users" :size="16" class="text-primary" /> Kuota Peserta</dt>
                            <dd class="mt-1 font-title text-title-md text-on-surface tabular-nums">{{ $test->quota }} peserta</dd>
                        </div>
                        <div class="rounded-md bg-surface-container-low p-4">
                            <dt class="flex items-center gap-2 font-label text-label-md text-on-surface-variant"><x-icon name="calendar" :size="16" class="text-primary" /> Batas Pendaftaran</dt>
                            <dd class="mt-1 font-title text-title-md text-on-surface tabular-nums">{{ tanggal_indo($test->registration_deadline) }}</dd>
                        </div>
                        <div class="rounded-md bg-surface-container-low p-4">
                            <dt class="flex items-center gap-2 font-label text-label-md text-on-surface-variant"><x-icon name="document" :size="16" class="text-primary" /> Bahasa Tes</dt>
                            <dd class="mt-1 font-title text-title-md text-on-surface">{{ $test->language }}</dd>
                        </div>
                    </dl>
                </article>
            </div>

            <aside class="flex flex-col gap-4 lg:col-span-4">
                <div class="card-accent card sticky top-24 flex flex-col gap-4 p-6">
                    <div class="flex flex-col gap-1">
                        <span class="font-label text-label-md uppercase tracking-wider text-on-surface-variant">Tarif Resmi</span>
                        <span class="font-headline text-headline-md text-primary tabular-nums">{{ $test->fee_formatted }}</span>
                    </div>
                    <ul class="flex flex-col gap-2 border-t border-outline-variant pt-4 font-body text-body-sm text-on-surface-variant">
                        <li class="flex items-center gap-2"><x-icon name="check" :size="16" class="text-success" /> Termasuk kartu peserta</li>
                        <li class="flex items-center gap-2"><x-icon name="check" :size="16" class="text-success" /> Sertifikat hasil tes</li>
                        <li class="flex items-center gap-2"><x-icon name="check" :size="16" class="text-success" /> Pembahasan hasil oleh pengampu</li>
                    </ul>
                    <div class="flex flex-col gap-2 border-t border-outline-variant pt-4">
                        <p class="font-body text-body-sm text-on-surface-variant">
                            Pendaftaran dilakukan luring di loket Unit Bahasa pada jam operasional.
                        </p>
                        <a href="{{ route('kontak') }}" class="btn-primary">Informasi Pendaftaran</a>
                        <a href="{{ route('tes.index') }}" class="btn-secondary">Lihat Jadwal Lain</a>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="border-t border-outline-variant bg-surface py-10 lg:py-14">
            <div class="container-page flex flex-col gap-5">
                <h2 class="font-headline text-headline-sm text-on-surface">Tes Sejenis Lainnya</h2>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    @foreach ($related as $item)
                        <a href="{{ route('tes.show', $item) }}" class="card p-5 transition-colors hover:bg-surface-container-low">
                            <div class="flex flex-wrap items-center gap-2">
                                @include('partials.badge-status', ['status' => $item->status])
                            </div>
                            <h3 class="mt-2 font-title text-title-md text-on-surface">{{ $item->name }}</h3>
                            <p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ $item->formatted_date }} • {{ $item->formatted_time }}</p>
                            <p class="mt-2 font-title text-title-sm text-primary tabular-nums">{{ $item->fee_formatted }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
