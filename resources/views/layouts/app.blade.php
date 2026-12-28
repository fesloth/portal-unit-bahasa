<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal Unit Bahasa') — Lingua Center</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-background font-body text-on-background">

    {{-- Utility bar --}}
    <div class="border-b-2 border-accent bg-primary text-on-primary">
        <div class="container-page flex flex-wrap items-center justify-between gap-2 py-2">
            <p class="font-body text-body-sm text-primary-container">
                Unit Pelaksana Teknis Bahasa • Layanan Sertifikasi &amp; Pelatihan Bahasa Akademik
            </p>
            <div class="hidden items-center gap-6 lg:flex">
                <span class="font-body text-body-sm tabular-nums text-on-primary">{{ \App\Models\InstitutionProfile::current()->phone ?? '(0274) 548-920' }}</span>
                <a href="{{ route('login') }}" class="font-label text-label-sm text-accent-container hover:underline">Portal Admin</a>
            </div>
        </div>
    </div>

    {{-- Navigasi utama --}}
    <header class="sticky top-0 z-40 border-b border-outline-variant bg-surface"
            x-data="{ mobileOpen: false, dropdownOpen: false }" @keydown.escape.window="mobileOpen = false">
        <div class="container-page flex items-center justify-between gap-4 py-3">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2">
                <span class="flex h-10 w-10 items-center justify-center rounded border border-accent bg-primary text-accent-container">
                    <x-icon name="school" :size="24" />
                </span>
                <span class="flex flex-col">
                    <span class="font-headline text-title-md leading-tight text-primary">Lingua Center</span>
                    <span class="font-label text-label-sm text-on-surface-variant">Unit Bahasa</span>
                </span>
            </a>

            <nav aria-label="Navigasi Utama" class="hidden items-center gap-6 lg:flex xl:gap-8">
                @php
                    $navItems = [
                        ['Beranda', route('home')],
                        ['Profil', route('profil')],
                        ['Visi & Misi', route('visi-misi')],
                        ['Program', route('program')],
                        ['Fasilitas', route('fasilitas')],
                        ['Berita', route('berita.index')],
                        ['Pengumuman', route('pengumuman.index')],
                        ['Jadwal Tes', route('tes.index')],
                        ['Kontak', route('kontak')],
                    ];
                    $current = request()->url();
                @endphp
                @foreach ($navItems as [$label, $url])
                    <a href="{{ $url }}"
                       @class([
                           'font-label text-label-lg transition-colors duration-150 pb-1 border-b-2',
                           'text-primary font-semibold border-accent' => request()->url() === $url,
                           'text-on-surface-variant hover:text-primary border-transparent' => request()->url() !== $url,
                       ])>{{ $label }}</a>
                @endforeach
            </nav>

            <div class="hidden shrink-0 lg:block">
                <a href="{{ route('tes.index') }}" class="btn-primary">Daftar Tes</a>
            </div>

            <button type="button"
                    class="inline-flex h-11 w-11 items-center justify-center rounded border border-outline-variant text-primary lg:hidden"
                    @click="mobileOpen = !mobileOpen"
                    :aria-expanded="mobileOpen.toString()"
                    aria-controls="menu-mobile"
                    aria-label="Buka menu navigasi">
                <span x-show="!mobileOpen"><x-icon name="menu" :size="24" /></span>
                <span x-show="mobileOpen" x-cloak><x-icon name="close" :size="24" /></span>
            </button>
        </div>

        {{-- Menu mobile (Alpine drawer) --}}
        <div id="menu-mobile" x-show="mobileOpen" x-cloak x-transition.opacity.duration.200ms class="border-t border-outline-variant bg-surface lg:hidden">
            <nav aria-label="Navigasi Mobile" class="container-page flex flex-col py-3">
                @foreach ($navItems as [$label, $url])
                    <a href="{{ $url }}"
                       @click="mobileOpen = false"
                       @class([
                           'rounded px-3 py-3 font-label text-label-lg',
                           'bg-surface-container text-primary font-semibold' => request()->url() === $url,
                           'text-on-surface hover:bg-surface-container' => request()->url() !== $url,
                       ])>{{ $label }}</a>
                @endforeach
                <a href="{{ route('login') }}" @click="mobileOpen = false" class="mt-2 rounded px-3 py-3 font-label text-label-lg text-accent hover:bg-surface-container">Portal Admin</a>
            </nav>
        </div>
    </header>

    @include('partials.flash')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')

    @stack('scripts')
</body>
</html>
