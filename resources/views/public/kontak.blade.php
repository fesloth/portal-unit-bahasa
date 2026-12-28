@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
    <section class="border-b border-outline-variant bg-surface">
        <div class="container-page flex flex-col gap-3 py-10">
            <p class="eyebrow">Hubungi Kami</p>
            <h1 class="font-headline text-headline-lg-mobile text-on-surface lg:text-headline-lg">Kontak Lingua Center – Unit Bahasa</h1>
            <p class="max-w-prose font-body text-body-lg text-on-surface-variant">
                Sampaikan pertanyaan seputar jadwal tes, tarif, program pembelajaran, dan layanan bahasa lainnya.
            </p>
        </div>
    </section>

    <section class="py-12 lg:py-16">
        <div class="container-page grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="card flex flex-col gap-5 p-6 lg:col-span-7 lg:p-8">
                <h2 class="font-headline text-headline-sm text-on-surface">Informasi Resmi</h2>
                <ul class="flex flex-col gap-4">
                    <li class="flex gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-surface-container text-primary"><x-icon name="pin" :size="20" /></span>
                        <div>
                            <p class="font-label text-label-md text-on-surface">Alamat</p>
                            <p class="font-body text-body-md text-on-surface-variant">{{ $profile->address ?? '-' }}</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-surface-container text-primary"><x-icon name="phone" :size="20" /></span>
                        <div>
                            <p class="font-label text-label-md text-on-surface">Telepon</p>
                            <p class="font-body text-body-md tabular-nums text-on-surface-variant">{{ $profile->phone ?? '-' }}</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-surface-container text-primary"><x-icon name="mail" :size="20" /></span>
                        <div>
                            <p class="font-label text-label-md text-on-surface">Email</p>
                            <p class="font-body text-body-md text-on-surface-variant">{{ $profile->email ?? '-' }}</p>
                        </div>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-surface-container text-primary"><x-icon name="clock" :size="20" /></span>
                        <div>
                            <p class="font-label text-label-md text-on-surface">Jam Operasional</p>
                            <p class="font-body text-body-md text-on-surface-variant">{{ $profile->operating_hours ?? '-' }}</p>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="flex flex-col gap-4 lg:col-span-5">
                <div class="rounded-md bg-primary p-6 text-on-primary">
                    <h2 class="font-headline text-headline-sm text-on-primary">Butuh Informasi Cepat?</h2>
                    <p class="mt-2 font-body text-body-md text-primary-container">
                        Lihat jadwal tes terbaru beserta tarif resmi pada modul khusus Jadwal Tes Bahasa.
                    </p>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="{{ route('tes.index') }}" class="btn bg-accent text-on-accent hover:opacity-90">Lihat Jadwal Tes</a>
                        <a href="{{ route('pengumuman.index') }}" class="btn border border-accent-container text-accent-container hover:bg-primary-hover">Pengumuman</a>
                    </div>
                </div>

                <div class="card p-6">
                    <h3 class="font-title text-title-md text-on-surface">Lokasi Unit Bahasa</h3>
                    <img src="/images/default.svg" alt="Peta lokasi Lingua Center Unit Bahasa"
                         class="mt-3 aspect-[16/10] w-full rounded border border-outline-variant object-cover" width="800" height="500">
                    <p class="mt-3 font-body text-body-sm text-on-surface-variant">
                        {{ $profile->name ?? 'Lingua Center – Unit Bahasa' }} — {{ $profile->address ?? '' }}
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
