@extends('layouts.app')

@section('title', 'Fasilitas')

@section('content')
    <section class="border-b border-outline-variant bg-surface">
        <div class="container-page flex flex-col gap-3 py-10">
            <p class="eyebrow">Sarana Penunjang</p>
            <h1 class="font-headline text-headline-lg-mobile text-on-surface lg:text-headline-lg">Fasilitas Unit Bahasa</h1>
            <p class="max-w-prose font-body text-body-lg text-on-surface-variant">
                Fasilitas pembelajaran dan pengujian yang mendukung seluruh layanan bahasa.
            </p>
        </div>
    </section>

    <section class="py-12 lg:py-16">
        <div class="container-page">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($facilities as $facility)
                    <article class="card flex flex-col gap-4 p-6">
                        <img src="{{ $facility->image ?: '/images/default.svg' }}" alt="{{ $facility->name }}"
                             class="aspect-[16/10] w-full rounded object-cover" width="800" height="500">
                        <div class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded bg-surface-container text-primary">
                                <x-icon name="building" :size="20" />
                            </span>
                            <div class="flex flex-col gap-1">
                                <h2 class="font-title text-title-md text-on-surface">{{ $facility->name }}</h2>
                                <p class="font-body text-body-sm text-on-surface-variant">{{ $facility->description ?? '-' }}</p>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="card p-6 font-body text-body-md text-on-surface-variant">Belum ada fasilitas yang dipublikasikan.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
