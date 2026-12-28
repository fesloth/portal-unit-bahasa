@extends('layouts.app')

@section('title', 'Profil Institusi')

@section('content')
    <section class="border-b border-outline-variant bg-surface">
        <div class="container-page flex flex-col gap-3 py-10">
            <p class="eyebrow">Tentang Kami</p>
            <h1 class="font-headline text-headline-lg-mobile text-on-surface lg:text-headline-lg">Profil Institusi</h1>
            <p class="max-w-prose font-body text-body-lg text-on-surface-variant">
                {{ $profile->tagline ?? 'Unit Pelaksana Teknis Bahasa yang melayani pelatihan dan pengujian bahasa.' }}
            </p>
        </div>
    </section>

    <section class="py-12 lg:py-16">
        <div class="container-page grid grid-cols-1 gap-8 lg:grid-cols-12">
            <article class="card flex flex-col gap-4 p-6 lg:col-span-8 lg:p-8">
                <h2 class="font-headline text-headline-md text-on-surface">{{ $profile->name ?? 'Lingua Center – Unit Bahasa' }}</h2>
                <div class="prose-sm font-body text-body-lg leading-relaxed text-on-surface-variant">
                    @foreach (preg_split('/\n\s*\n/', (string) ($profile->about ?? '')) as $paragraph)
                        @if (trim($paragraph) !== '')
                            <p class="mb-4">{{ $paragraph }}</p>
                        @endif
                    @endforeach
                    @unless (trim((string) ($profile->about ?? '')) !== '')
                        <p>Profil institusi belum tersedia.</p>
                    @endunless
                </div>
            </article>

            <aside class="flex flex-col gap-4 lg:col-span-4">
                <div class="card-accent card flex flex-col gap-3 p-6">
                    <h3 class="font-title text-title-lg text-on-surface">Informasi Kontak</h3>
                    <ul class="flex flex-col gap-3 font-body text-body-md text-on-surface-variant">
                        <li class="flex gap-2"><x-icon name="pin" :size="18" class="mt-0.5 text-primary" /> <span>{{ $profile->address ?? '-' }}</span></li>
                        <li class="flex gap-2"><x-icon name="phone" :size="18" class="mt-0.5 text-primary" /> <span class="tabular-nums">{{ $profile->phone ?? '-' }}</span></li>
                        <li class="flex gap-2"><x-icon name="mail" :size="18" class="mt-0.5 text-primary" /> <span>{{ $profile->email ?? '-' }}</span></li>
                        <li class="flex gap-2"><x-icon name="clock" :size="18" class="mt-0.5 text-primary" /> <span>{{ $profile->operating_hours ?? '-' }}</span></li>
                        <li class="flex gap-2"><x-icon name="external" :size="18" class="mt-0.5 text-primary" /> <span>{{ $profile->website ?? '-' }}</span></li>
                    </ul>
                </div>

                <div class="rounded-md bg-primary p-6 text-on-primary">
                    <p class="font-label text-label-md uppercase tracking-wider text-accent-container">Sambutan Kepala Unit</p>
                    <p class="mt-2 font-body text-body-sm text-primary-container">
                        {{ \Illuminate\Support\Str::limit($director->message ?? 'Belum ada sambutan.', 400) }}
                    </p>
                    <p class="mt-3 font-label text-label-lg text-accent-container">{{ $director->name ?? '' }}</p>
                    <p class="font-body text-body-sm text-primary-container">{{ $director->role ?? '' }}</p>
                </div>
            </aside>
        </div>
    </section>
@endsection
