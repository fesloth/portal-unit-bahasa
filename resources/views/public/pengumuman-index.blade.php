@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')
    <section class="border-b border-outline-variant bg-surface">
        <div class="container-page flex flex-col gap-3 py-10">
            <p class="eyebrow">Informasi Resmi</p>
            <h1 class="font-headline text-headline-lg-mobile text-on-surface lg:text-headline-lg">Pengumuman Resmi</h1>
            <p class="max-w-prose font-body text-body-lg text-on-surface-variant">
                Pengumuman layanan, jadwal, dan kebijakan dari Lingua Center – Unit Bahasa.
            </p>
        </div>
    </section>

    <section class="py-12 lg:py-16">
        <div class="container-page flex flex-col gap-4">
            @forelse ($announcements as $item)
                <a href="{{ route('pengumuman.show', $item) }}" class="card-accent card flex gap-4 p-5 transition-colors hover:bg-surface-container-low">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-accent-container text-on-accent-container">
                        <x-icon name="megaphone" :size="20" />
                    </span>
                    <div class="flex flex-col gap-1">
                        <div class="flex flex-wrap items-center gap-3">
                            <h2 class="font-title text-title-md text-on-surface">{{ $item->title }}</h2>
                            <span class="font-body text-body-sm text-on-surface-variant">{{ tanggal_indo($item->published_at) }}</span>
                        </div>
                        <p class="font-body text-body-md text-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->body, 160) }}</p>
                        @if ($item->expires_at)
                            <span class="font-body text-body-sm text-on-surface-variant">Berlaku s/d {{ tanggal_indo($item->expires_at) }}</span>
                        @endif
                    </div>
                </a>
            @empty
                <div class="card p-6 font-body text-body-md text-on-surface-variant">Belum ada pengumuman.</div>
            @endforelse

            <div class="mt-4">
                {{ $announcements->links() }}
            </div>
        </div>
    </section>
@endsection
