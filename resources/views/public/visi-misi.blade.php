@extends('layouts.app')

@section('title', 'Visi dan Misi')

@section('content')
    <section class="border-b border-outline-variant bg-surface">
        <div class="container-page flex flex-col gap-3 py-10">
            <p class="eyebrow">Arah &amp; Tujuan</p>
            <h1 class="font-headline text-headline-lg-mobile text-on-surface lg:text-headline-lg">Visi dan Misi</h1>
            <p class="max-w-prose font-body text-body-lg text-on-surface-variant">
                Komitmen Lingua Center – Unit Bahasa dalam membangun kompetensi bahasa akademik berstandar internasional.
            </p>
        </div>
    </section>

    <section class="py-12 lg:py-16">
        <div class="container-page flex flex-col gap-8">
            <article class="rounded-md bg-primary p-6 text-on-primary lg:p-10">
                <p class="font-label text-label-md uppercase tracking-wider text-accent-container">Visi Institusi</p>
                <p class="mt-3 font-headline text-headline-sm text-balance text-on-primary lg:text-headline-md">
                    {{ $visionMission->vision ?? 'Visi Unit Bahasa belum tersedia.' }}
                </p>
            </article>

            <article class="card-accent card p-6 lg:p-10">
                <p class="font-label text-label-md uppercase tracking-wider text-primary">Misi</p>
                <ol class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
                    @forelse ($visionMission->missions ?? [] as $index => $mission)
                        <li class="flex gap-3 rounded-md bg-surface-container-low p-4">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-accent font-label text-label-md text-on-accent">{{ $index + 1 }}</span>
                            <span class="font-body text-body-md text-on-surface-variant">{{ $mission }}</span>
                        </li>
                    @empty
                        <li class="font-body text-body-md text-on-surface-variant">Misi belum tersedia.</li>
                    @endforelse
                </ol>
            </article>
        </div>
    </section>
@endsection
