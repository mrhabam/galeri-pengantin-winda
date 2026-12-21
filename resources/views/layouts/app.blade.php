<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Situs Bung Karno') — Sprint 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 text-stone-800 antialiased">
    <nav class="border-b border-stone-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
            <a href="{{ route('collections.index') }}" class="font-bold text-stone-900">
                Situs Bung Karno
            </a>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('collections.index') }}" class="hover:text-amber-700">Master Koleksi</a>
                <a href="{{ route('visitor-logs.create') }}" class="hover:text-amber-700">Form Pengunjung</a>
                @auth
                    <a href="{{ route('visitor-logs.index') }}" class="hover:text-amber-700">Buku Tamu</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl px-4 py-6">
        @include('partials.flash')
        @yield('content')
    </main>
</body>
</html>