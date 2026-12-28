<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin — Lingua Center</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-background px-4 py-10 font-body text-on-background">

    <main class="w-full max-w-md">
        <div class="mb-6 flex flex-col items-center gap-3 text-center">
            <span class="flex h-14 w-14 items-center justify-center rounded border border-accent bg-primary text-accent-container">
                <x-icon name="school" :size="30" />
            </span>
            <div>
                <h1 class="font-headline text-headline-md text-on-surface">Lingua Center</h1>
                <p class="font-label text-label-md uppercase tracking-wider text-primary">Panel Administrator</p>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-md border border-success-container bg-success-container px-4 py-3 font-body text-body-sm text-on-success-container" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-md border border-error-container bg-error-container px-4 py-3 font-body text-body-sm text-on-error-container" role="alert">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="card flex flex-col gap-4 p-6">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="email" class="field-label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       autocomplete="username" placeholder="admin@linguacenter.test" class="field-input">
                @error('email')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password" class="field-label">Password</label>
                <input id="password" name="password" type="password" required
                       autocomplete="current-password" placeholder="••••••••" class="field-input">
                @error('password')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 font-body text-body-sm text-on-surface-variant">
                <input type="checkbox" name="remember" value="1" class="rounded border-outline-variant text-primary focus:ring-primary">
                Ingat saya pada perangkat ini
            </label>

            <button type="submit" class="btn-primary w-full">Masuk</button>

            <p class="text-center font-body text-body-sm text-on-surface-variant">
                Akses terbatas untuk staf &amp; administrator Unit Bahasa.
            </p>
        </form>

        <p class="mt-6 text-center font-body text-body-sm text-on-surface-variant">
            <a href="{{ route('home') }}" class="text-primary hover:underline">← Kembali ke portal publik</a>
        </p>
    </main>
</body>
</html>
