<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Galeri Pengantin Winda - Sewa Gaun & Paket Pernikahan')</title>
    <!-- Tailwind CSS CDN (Ganti dengan @vite(['resources/css/app.css', 'resources/js/app.js']) jika memakai Vite) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif-elegant { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-stone-50 text-stone-800 flex flex-col min-h-screen">

    {{-- Komponen Navbar Reusable --}}
    <x-navbar />

    {{-- Notifikasi Flash Message Reusable --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
            <x-alert type="success" :message="session('success')" />
        </div>
    @endif

    {{-- Konten Utama Halaman --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- Komponen Footer Reusable --}}
    <x-footer />

</body>
</html>