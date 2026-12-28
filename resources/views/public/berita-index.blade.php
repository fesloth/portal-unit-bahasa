@extends('layouts.app')

@section('title', 'Berita')

@section('content')
    <section class="border-b border-outline-variant bg-surface">
        <div class="container-page flex flex-col gap-3 py-10">
            <p class="eyebrow">Informasi Terkini</p>
            <h1 class="font-headline text-headline-lg-mobile text-on-surface lg:text-headline-lg">Berita Unit Bahasa</h1>
            <p class="max-w-prose font-body text-body-lg text-on-surface-variant">
                Kabar terbaru seputar layanan pelatihan bahasa dan pengujian kemahiran bahasa.
            </p>
        </div>
    </section>

    <section class="py-12 lg:py-16">
        <div class="container-page">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($news as $item)
                    <a href="{{ route('berita.show', $item) }}" class="card-accent card group flex h-full flex-col overflow-hidden transition-colors hover:bg-surface-container-low">
                        <img src="{{ $item->image ?: '/images/default.svg' }}" alt="{{ $item->title }}"
                             class="aspect-[16/10] w-full object-cover" width="800" height="500">
                        <div class="flex flex-1 flex-col gap-2 p-5">
                            <span class="font-body text-body-sm text-on-surface-variant">{{ tanggal_indo($item->published_at) }}</span>
                            <h2 class="font-title text-title-md text-on-surface group-hover:text-primary">{{ $item->title }}</h2>
                            <p class="font-body text-body-sm text-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->excerpt ?? $item->body, 130) }}</p>
                            <span class="mt-auto inline-flex items-center gap-1 pt-2 font-label text-label-md text-primary">
                                Baca selengkapnya <x-icon name="arrow-right" :size="14" />
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="card p-6 font-body text-body-md text-on-surface-variant">Belum ada berita yang dipublikasikan.</div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $news->links() }}
            </div>
        </div>
    </section>
@endsection
