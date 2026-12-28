@extends('layouts.app')

@section('title', $news->title)

@section('content')
    <article class="py-10 lg:py-14">
        <div class="container-page flex flex-col gap-6">
            <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:underline">
                <x-icon name="chevron-left" :size="16" /> Kembali ke daftar berita
            </a>

            <header class="flex flex-col gap-3 border-b border-outline-variant pb-6">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="badge border border-accent text-primary">Berita</span>
                    <span class="font-body text-body-sm text-on-surface-variant">{{ tanggal_indo($news->published_at) }}</span>
                </div>
                <h1 class="font-headline text-headline-lg-mobile text-balance text-on-surface lg:text-headline-lg">{{ $news->title }}</h1>
                @if ($news->excerpt)
                    <p class="max-w-prose font-body text-body-lg text-on-surface-variant">{{ $news->excerpt }}</p>
                @endif
            </header>

            <img src="{{ $news->image ?: '/images/default.svg' }}" alt="{{ $news->title }}"
                 class="aspect-[16/9] w-full rounded-md border border-outline-variant object-cover" width="800" height="500">

            <div class="max-w-3xl font-body text-body-lg leading-relaxed text-on-surface">
                @foreach (preg_split('/\n\s*\n/', (string) $news->body) as $paragraph)
                    @if (trim($paragraph) !== '')
                        <p class="mb-5">{{ $paragraph }}</p>
                    @endif
                @endforeach
            </div>

            @if ($others->isNotEmpty())
                <section class="mt-6 flex flex-col gap-4 border-t border-outline-variant pt-8">
                    <h2 class="font-headline text-headline-sm text-on-surface">Berita Lainnya</h2>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        @foreach ($others as $other)
                            <a href="{{ route('berita.show', $other) }}" class="card p-4 transition-colors hover:bg-surface-container-low">
                                <span class="font-body text-body-sm text-on-surface-variant">{{ tanggal_indo($other->published_at) }}</span>
                                <h3 class="mt-1 font-title text-title-sm text-on-surface">{{ $other->title }}</h3>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </article>
@endsection
