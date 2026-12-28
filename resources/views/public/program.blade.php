@extends('layouts.app')

@section('title', 'Program Bahasa')

@section('content')
    <section class="border-b border-outline-variant bg-surface">
        <div class="container-page flex flex-col gap-3 py-10">
            <p class="eyebrow">Program Pembelajaran</p>
            <h1 class="font-headline text-headline-lg-mobile text-on-surface lg:text-headline-lg">Program Bahasa &amp; Sertifikasi</h1>
            <p class="max-w-prose font-body text-body-lg text-on-surface-variant">
                Pilih program pembelajaran bahasa sesuai kebutuhan akademik dan karier Anda.
            </p>
        </div>
    </section>

    <section class="py-12 lg:py-16">
        <div class="container-page">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($programs as $program)
                    <article class="card-accent card flex h-full flex-col justify-between gap-4 p-6">
                        <img src="{{ $program->image ?: '/images/default.svg' }}" alt="{{ $program->name }}"
                             class="aspect-[16/10] w-full rounded object-cover" width="800" height="500">
                        <div class="flex flex-col gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="badge border border-accent text-primary">{{ $program->level ?? 'Program' }}</span>
                            </div>
                            <h2 class="font-title text-title-lg text-on-surface">{{ $program->name }}</h2>
                            <p class="font-body text-body-md text-on-surface-variant">{{ $program->description ?? '-' }}</p>
                        </div>
                        <div class="flex items-center justify-between border-t border-outline-variant pt-3">
                            <span class="flex items-center gap-1.5 font-body text-body-sm text-on-surface-variant">
                                <x-icon name="clock" :size="16" class="text-primary" /> {{ $program->duration ?? '-' }}
                            </span>
                        </div>
                    </article>
                @empty
                    <div class="card p-6 font-body text-body-md text-on-surface-variant">Belum ada program yang dipublikasikan.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
