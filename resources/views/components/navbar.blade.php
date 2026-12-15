<header class="bg-white/95 backdrop-blur border-b border-amber-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="font-serif text-xl font-bold text-amber-900 tracking-wide">
            Galeri Pengantin <span class="text-amber-600">Winda</span>
        </a>

        <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-stone-600">
            <a href="{{ route('home') }}" class="hover:text-amber-700 transition">Beranda</a>
            <a href="{{ route('home') }}#tentang" class="hover:text-amber-700 transition">Profil Galeri</a>
            <a href="{{ route('katalog') }}" class="hover:text-amber-700 transition">Katalog Lengkap</a>
            <a href="{{ route('home') }}#kontak" class="hover:text-amber-700 transition">Kontak</a>
        </nav>

        <div class="flex items-center gap-3">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 text-sm font-medium rounded-lg bg-amber-800 text-white hover:bg-amber-900">
                        Dashboard Admin
                    </a>
                @elseif(auth()->user()->role === 'staff')
                    <a href="{{ route('staff.jadwal') }}" class="px-4 py-2 text-sm font-medium rounded-lg bg-amber-700 text-white hover:bg-amber-800">
                        Panel Staff
                    </a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-2 text-sm text-stone-600 hover:text-red-600">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium rounded-lg bg-amber-700 text-white hover:bg-amber-800 transition">
                    Masuk / Booking
                </a>
            @endauth
        </div>
    </div>
</header>