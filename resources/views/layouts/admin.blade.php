<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Panel Admin Lingua Center</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen bg-background font-body text-on-background">

    {{-- Sidebar desktop --}}
    <aside class="sticky top-0 hidden h-screen w-64 shrink-0 flex-col justify-between border-r-2 border-r-accent bg-primary text-on-primary lg:flex">
        <div class="flex flex-col gap-6 p-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2 border-b border-primary-hover pb-4">
                <span class="flex h-9 w-9 items-center justify-center rounded bg-accent text-on-accent">
                    <x-icon name="school" :size="20" />
                </span>
                <span class="flex flex-col">
                    <span class="font-headline text-title-sm leading-tight text-on-primary">Lingua Center</span>
                    <span class="font-label text-label-sm text-accent-container">Portal Admin</span>
                </span>
            </a>

            <nav aria-label="Navigasi Administrator" class="flex flex-col gap-1">
                @php
                    $adminNav = [
                        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'dashboard', 'pattern' => 'admin.dashboard'],
                        ['label' => 'Kelola Jadwal Tes', 'route' => 'admin.language-tests.index', 'icon' => 'calendar', 'pattern' => 'admin.language-tests.*'],
                        ['label' => 'Berita', 'route' => 'admin.news.index', 'icon' => 'news', 'pattern' => 'admin.news.*'],
                        ['label' => 'Pengumuman', 'route' => 'admin.announcements.index', 'icon' => 'megaphone', 'pattern' => 'admin.announcements.*'],
                        ['label' => 'Program Bahasa', 'route' => 'admin.study-programs.index', 'icon' => 'book', 'pattern' => 'admin.study-programs.*'],
                        ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'icon' => 'building', 'pattern' => 'admin.facilities.*'],
                    ];
                @endphp
                @foreach ($adminNav as $item)
                    <a href="{{ route($item['route']) }}"
                       @class([
                           'flex items-center gap-3 rounded px-3 py-2.5 font-label text-label-lg transition-colors',
                           'bg-primary-hover border-l-2 border-accent text-accent-container' => request()->routeIs($item['pattern']),
                           'text-on-primary hover:bg-primary-hover' => ! request()->routeIs($item['pattern']),
                       ])>
                        <x-icon :name="$item['icon']" :size="20" />
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <span class="mt-4 border-t border-primary-hover pt-3 font-label text-label-sm uppercase tracking-wider text-accent-container">Konten Situs</span>

                @php
                    $contentNav = [
                        ['label' => 'Profil Institusi', 'route' => 'admin.profile.edit', 'icon' => 'document', 'pattern' => 'admin.profile.*'],
                        ['label' => 'Sambutan Kepala Unit', 'route' => 'admin.director-message.edit', 'icon' => 'user', 'pattern' => 'admin.director-message.*'],
                        ['label' => 'Visi & Misi', 'route' => 'admin.vision-mission.edit', 'icon' => 'shield', 'pattern' => 'admin.vision-mission.*'],
                    ];
                @endphp
                @foreach ($contentNav as $item)
                    <a href="{{ route($item['route']) }}"
                       @class([
                           'flex items-center gap-3 rounded px-3 py-2.5 font-label text-label-lg transition-colors',
                           'bg-primary-hover border-l-2 border-accent text-accent-container' => request()->routeIs($item['pattern']),
                           'text-on-primary hover:bg-primary-hover' => ! request()->routeIs($item['pattern']),
                       ])>
                        <x-icon :name="$item['icon']" :size="20" />
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <a href="{{ route('home') }}" class="mt-4 flex items-center gap-3 border-t border-primary-hover pt-4 font-label text-label-lg text-primary-container transition-colors hover:text-accent-container">
                    <x-icon name="external" :size="20" />
                    Lihat Situs Publik
                </a>
            </nav>
        </div>

        <div class="flex flex-col gap-3 border-t border-primary-hover p-6">
            <div class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-primary-hover text-accent-container">
                    <x-icon name="user" :size="18" />
                </span>
                <span class="flex flex-col">
                    <span class="font-label text-label-md text-on-primary">{{ auth()->user()->name }}</span>
                    <span class="font-body text-body-sm text-primary-container">{{ auth()->user()->email }}</span>
                </span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-2 font-label text-label-sm text-accent-container hover:underline">
                    <x-icon name="logout" :size="16" />
                    Keluar Sesi
                </button>
            </form>
        </div>
    </aside>

    {{-- Area kerja utama --}}
    <div class="flex min-w-0 flex-1 flex-col">
        {{-- Header mobile --}}
        <header class="sticky top-0 z-30 flex items-center justify-between gap-3 border-b border-outline-variant bg-primary px-4 py-3 text-on-primary lg:hidden"
                x-data="{ mobileNav: false }" @keydown.escape.window="mobileNav = false">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                <span class="flex h-9 w-9 items-center justify-center rounded bg-accent text-on-accent"><x-icon name="school" :size="20" /></span>
                <span class="font-headline text-title-sm text-on-primary">Lingua Center</span>
            </a>
            <button type="button" class="flex h-10 w-10 items-center justify-center rounded border border-accent-container/40 text-on-primary"
                    @click="mobileNav = !mobileNav" :aria-expanded="mobileNav.toString()" aria-controls="admin-mobile-nav" aria-label="Buka menu admin">
                <span x-show="!mobileNav"><x-icon name="menu" :size="22" /></span>
                <span x-show="mobileNav" x-cloak><x-icon name="close" :size="22" /></span>
            </button>

            <nav id="admin-mobile-nav" x-show="mobileNav" x-cloak x-transition.opacity.duration.150ms
                 class="absolute inset-x-0 top-full flex flex-col gap-1 border-b border-primary-hover bg-primary p-4">
                @foreach ($adminNav as $item)
                    <a href="{{ route($item['route']) }}" @click="mobileNav = false"
                       @class([
                           'flex items-center gap-3 rounded px-3 py-2.5 font-label text-label-lg',
                           'bg-primary-hover text-accent-container' => request()->routeIs($item['pattern']),
                           'text-on-primary' => ! request()->routeIs($item['pattern']),
                       ])>
                        <x-icon :name="$item['icon']" :size="20" /> {{ $item['label'] }}
                    </a>
                @endforeach
                <span class="mt-2 border-t border-primary-hover pt-3 font-label text-label-sm uppercase tracking-wider text-accent-container">Konten Situs</span>
                @foreach ($contentNav as $item)
                    <a href="{{ route($item['route']) }}" @click="mobileNav = false"
                       @class([
                           'flex items-center gap-3 rounded px-3 py-2.5 font-label text-label-lg',
                           'bg-primary-hover text-accent-container' => request()->routeIs($item['pattern']),
                           'text-on-primary' => ! request()->routeIs($item['pattern']),
                       ])>
                        <x-icon :name="$item['icon']" :size="20" /> {{ $item['label'] }}
                    </a>
                @endforeach
                <a href="{{ route('home') }}" @click="mobileNav = false" class="mt-2 flex items-center gap-3 border-t border-primary-hover pt-3 font-label text-label-lg text-primary-container">
                    <x-icon name="external" :size="20" /> Lihat Situs Publik
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-2 border-t border-primary-hover pt-3">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 font-label text-label-lg text-accent-container">
                        <x-icon name="logout" :size="18" /> Keluar Sesi
                    </button>
                </form>
            </nav>
        </header>

        {{-- Header halaman --}}
        <header class="border-b border-outline-variant bg-surface px-4 py-5 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <span class="flex items-center gap-2 font-label text-label-sm uppercase tracking-wider text-primary">
                        <span class="block h-0.5 w-6 bg-accent" aria-hidden="true"></span>
                        Portal Administrasi Akademik
                    </span>
                    <h1 class="font-headline text-headline-md text-on-surface">@yield('title', 'Dashboard')</h1>
                    @hasSection('subtitle')
                        <p class="font-body text-body-sm text-on-surface-variant">@yield('subtitle')</p>
                    @else
                        <p class="font-body text-body-sm text-on-surface-variant">Lingua Center – Unit Bahasa</p>
                    @endif
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    @yield('header-actions')
                </div>
            </div>
        </header>

        @if (session('success'))
            <div class="border-b border-success-container bg-success-container text-on-success-container" role="status">
                <div class="flex items-start justify-between gap-4 px-4 py-3 lg:px-8">
                    <div class="flex items-start gap-2">
                        <x-icon name="check" :size="18" class="mt-0.5" />
                        <p class="font-body text-body-md">{{ session('success') }}</p>
                    </div>
                    <button type="button" class="text-on-success-container/70 hover:text-on-success-container" aria-label="Tutup pesan" onclick="this.parentElement.parentElement.remove()">
                        <x-icon name="close" :size="16" />
                    </button>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="border-b border-error-container bg-error-container text-on-error-container" role="alert">
                <div class="px-4 py-3 lg:px-8">
                    <p class="font-label text-label-lg">Terdapat {{ $errors->count() }} kesalahan validasi:</p>
                    <ul class="mt-1 list-inside list-disc font-body text-body-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <main class="flex-1 px-4 py-6 lg:px-8 lg:py-8">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
