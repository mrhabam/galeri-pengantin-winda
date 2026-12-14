<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Galeri Pengantin Winda — Tata Rias, Busana & Dekorasi Pernikahan')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 text-stone-800 antialiased flex flex-col min-h-screen">

    <x-navbar />

    <main class="flex-grow">
        @yield('content')
    </main>

    <x-footer />

</body>
</html>