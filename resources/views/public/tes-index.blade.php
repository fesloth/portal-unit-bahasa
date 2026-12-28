@extends('layouts.app')

@section('title', 'Jadwal Tes Bahasa & Tarif')

@section('content')
    <section class="border-b border-outline-variant bg-surface">
        <div class="container-page flex flex-col gap-3 py-10">
            <p class="eyebrow">Modul Khusus Layanan Bahasa</p>
            <h1 class="font-headline text-headline-lg-mobile text-on-surface lg:text-headline-lg">Jadwal Tes Bahasa dan Informasi Tarif</h1>
            <p class="max-w-prose font-body text-body-lg text-on-surface-variant">
                Temukan jadwal pelaksanaan TOEFL Prediction, IELTS Preparation Test, TOEIC Prediction, dan Tes Kemampuan Bahasa Inggris beserta rincian tarif resmi dan ketersediaan kuota.
            </p>
        </div>
    </section>

    <section class="py-10 lg:py-14">
        <div class="container-page flex flex-col gap-8">

            {{-- Ringkasan tarif per jenis tes --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @php
                    $feeHighlights = [
                        ['TOEFL Prediction', 'Sertifikat resmi ITP institusi'],
                        ['IELTS Preparation Test', 'Termasuk wawancara Speaking'],
                        ['TOEIC Prediction', 'Sertifikasi vokasi & karier'],
                        ['Tes Kemampuan Bahasa Inggris', 'Pemetaan & beasiswa internal'],
                    ];
                @endphp
                @foreach ($feeHighlights as [$type, $note])
                    <div class="card flex flex-col justify-between gap-1 border-t-2 border-t-accent p-4">
                        <span class="font-label text-label-sm uppercase text-on-surface-variant">{{ $type }}</span>
                        <p class="font-headline text-headline-sm text-primary tabular-nums">
                            {{ isset($feeMap[$type]) ? rupiah($feeMap[$type]) : 'Hubungi unit' }}
                        </p>
                        <span class="font-body text-body-sm text-on-surface-variant">{{ $note }}</span>
                    </div>
                @endforeach
            </div>

            {{-- Pencarian & filter --}}
            <form method="GET" action="{{ route('tes.index') }}" class="card grid grid-cols-1 gap-4 p-5 lg:grid-cols-12"
                  x-data="{ q: @js($q) }">
                <div class="lg:col-span-5">
                    <label for="q" class="field-label">Cari Jadwal atau Lokasi</label>
                    <div class="relative mt-1">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-outline">
                            <x-icon name="search" :size="18" />
                        </span>
                        <input id="q" name="q" type="search"
                               value="{{ $q }}"
                               placeholder="Ketik nama tes, jenis, atau lokasi..."
                               class="field-input pl-10">
                    </div>
                </div>

                <div class="lg:col-span-3">
                    <label for="test_type" class="field-label">Jenis Tes Bahasa</label>
                    <select id="test_type" name="test_type" class="field-input mt-1">
                        <option value="">Semua Jenis Tes</option>
                        @foreach ($types as $type)
                            <option value="{{ $type }}" @selected($testType === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label for="status" class="field-label">Status Kuota</label>
                    <select id="status" name="status" class="field-input mt-1">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $stat)
                            <option value="{{ $stat }}" @selected($status === $stat)>{{ $stat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2 lg:col-span-2">
                    <button type="submit" class="btn-primary flex-1">Terapkan</button>
                    <a href="{{ route('tes.index') }}" class="btn-ghost px-3" title="Atur ulang filter">Reset</a>
                </div>
            </form>

            @if ($q !== '' || $testType !== '' || $status !== '')
                <p class="-mt-4 font-body text-body-sm text-on-surface-variant">
                    Menampilkan hasil pencarian
                    @if ($q !== '') untuk kata kunci “{{ $q }}” @endif
                    @if ($testType !== '') · jenis {{ $testType }} @endif
                    @if ($status !== '') · status {{ $status }} @endif
                    — <a href="{{ route('tes.index') }}" class="text-primary underline">tampilkan semua</a>
                </p>
            @endif

            {{-- Daftar jadwal --}}
            <section aria-label="Daftar Jadwal Tes Bahasa" class="flex flex-col gap-4">
                @if ($tests->isEmpty())
                    <div class="card p-8 text-center">
                        <p class="font-title text-title-md text-on-surface">Jadwal tes tidak ditemukan</p>
                        <p class="mt-1 font-body text-body-md text-on-surface-variant">Coba ubah kata kunci atau hapus filter yang digunakan.</p>
                        <a href="{{ route('tes.index') }}" class="btn-secondary mt-4">Tampilkan Semua Jadwal</a>
                    </div>
                @else
                    {{-- Kartu (mobile & desktop ringkas) --}}
                    <div class="grid grid-cols-1 gap-4 md:hidden">
                        @foreach ($tests as $test)
                            <article class="card-accent card flex flex-col gap-3 p-5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="badge border border-accent text-primary">{{ $test->test_type }}</span>
                                    @include('partials.badge-status', ['status' => $test->status])
                                </div>
                                <h2 class="font-title text-title-lg text-on-surface">{{ $test->name }}</h2>
                                <ul class="flex flex-col gap-1.5 font-body text-body-sm text-on-surface-variant">
                                    <li class="flex items-center gap-2"><x-icon name="calendar" :size="16" class="text-primary" /> {{ $test->formatted_date }}</li>
                                    <li class="flex items-center gap-2"><x-icon name="clock" :size="16" class="text-primary" /> {{ $test->formatted_time }}</li>
                                    <li class="flex items-center gap-2"><x-icon name="pin" :size="16" class="text-primary" /> {{ $test->location }}</li>
                                    <li class="flex items-center gap-2"><x-icon name="users" :size="16" class="text-primary" /> Kuota {{ $test->quota }} peserta</li>
                                    <li class="flex items-center gap-2"><x-icon name="calendar" :size="16" class="text-primary" /> Daftar s/d {{ tanggal_indo($test->registration_deadline) }}</li>
                                </ul>
                                <div class="flex items-center justify-between gap-3 border-t border-outline-variant pt-3">
                                    <span class="font-title text-title-lg text-primary tabular-nums">{{ $test->fee_formatted }}</span>
                                    <a href="{{ route('tes.show', $test) }}" class="btn-primary px-4 py-1.5 text-label-md">Lihat Detail</a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    {{-- Tabel (tablet & desktop) --}}
                    <div class="hidden overflow-x-auto rounded-md border border-outline-variant bg-surface md:block">
                        <table class="w-full border-collapse text-left">
                            <thead class="border-b border-outline-variant bg-surface-container">
                                <tr>
                                    <th scope="col" class="px-6 py-4 font-label text-label-md text-on-surface">Jenis &amp; Sesi Tes</th>
                                    <th scope="col" class="px-6 py-4 font-label text-label-md text-on-surface">Tanggal &amp; Waktu</th>
                                    <th scope="col" class="px-6 py-4 font-label text-label-md text-on-surface">Lokasi</th>
                                    <th scope="col" class="px-6 py-4 font-label text-label-md text-on-surface">Tarif</th>
                                    <th scope="col" class="px-6 py-4 font-label text-label-md text-on-surface">Status</th>
                                    <th scope="col" class="px-6 py-4 text-right font-label text-label-md text-on-surface">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                @foreach ($tests as $test)
                                    <tr class="transition-colors hover:bg-surface-container-low">
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col">
                                                <span class="font-title text-title-sm text-on-surface">{{ $test->name }}</span>
                                                <span class="font-body text-body-sm text-on-surface-variant">{{ $test->test_type }} • Bahasa {{ $test->language }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-body text-body-md tabular-nums text-on-surface">
                                            {{ $test->formatted_date }}<br>
                                            <span class="text-body-sm text-on-surface-variant">{{ $test->formatted_time }}</span>
                                        </td>
                                        <td class="px-6 py-4 font-body text-body-md text-on-surface-variant">{{ $test->location }}</td>
                                        <td class="px-6 py-4 font-title text-title-sm text-primary tabular-nums">{{ $test->fee_formatted }}</td>
                                        <td class="px-6 py-4">
                                            @include('partials.badge-status', ['status' => $test->status])
                                            <div class="mt-1 font-body text-body-sm text-on-surface-variant">Kuota {{ $test->quota }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('tes.show', $test) }}" class="btn-primary px-4 py-1.5 text-label-md">Lihat Detail</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-2">
                        {{ $tests->links() }}
                    </div>
                @endif
            </section>
        </div>
    </section>
@endsection
