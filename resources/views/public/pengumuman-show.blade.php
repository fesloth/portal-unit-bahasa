@extends('layouts.app')

@section('title', $announcement->title)

@section('content')
    <article class="py-10 lg:py-14">
        <div class="container-page flex max-w-3xl flex-col gap-5">
            <a href="{{ route('pengumuman.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:underline">
                <x-icon name="chevron-left" :size="16" /> Kembali ke daftar pengumuman
            </a>

            <header class="flex flex-col gap-3 border-b border-outline-variant pb-6">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="badge border border-accent text-primary">Pengumuman</span>
                    <span class="font-body text-body-sm text-on-surface-variant">Terbit {{ tanggal_indo($announcement->published_at) }}</span>
                    @if ($announcement->expires_at)
                        <span class="font-body text-body-sm text-on-surface-variant">Berlaku s/d {{ tanggal_indo($announcement->expires_at) }}</span>
                    @endif
                </div>
                <h1 class="font-headline text-headline-lg-mobile text-balance text-on-surface lg:text-headline-md">{{ $announcement->title }}</h1>
            </header>

            <div class="font-body text-body-lg leading-relaxed text-on-surface">
                @foreach (preg_split('/\n\s*\n/', (string) $announcement->body) as $paragraph)
                    @if (trim($paragraph) !== '')
                        <p class="mb-5">{{ $paragraph }}</p>
                    @endif
                @endforeach
            </div>

            <div class="flex flex-wrap gap-3 border-t border-outline-variant pt-6">
                <a href="{{ route('tes.index') }}" class="btn-primary">Lihat Jadwal Tes</a>
                <a href="{{ route('kontak') }}" class="btn-secondary">Hubungi Kami</a>
            </div>
        </div>
    </article>
@endsection
