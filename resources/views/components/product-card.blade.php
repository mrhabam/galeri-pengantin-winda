@props(['nama', 'kategori', 'harga', 'stok', 'kelengkapan', 'gambar'])

<div class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
    <div class="relative aspect-[4/3] bg-stone-100">
        <img src="{{ $gambar }}" alt="{{ $nama }}" class="w-full h-full object-cover">
        <span class="absolute top-3 left-3 px-3 py-1 text-xs font-semibold rounded-full bg-white/90 text-amber-900">
            {{ $kategori }}
        </span>
        <span class="absolute top-3 right-3 px-3 py-1 text-xs font-semibold rounded-full {{ $stok > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
            {{ $stok > 0 ? "Ready Sewa ($stok)" : 'Sedang Disewa' }}
        </span>
    </div>

    <div class="p-5 flex-grow flex flex-col justify-between">
        <div>
            <h3 class="font-semibold text-lg text-stone-900">{{ $nama }}</h3>
            <p class="mt-2 text-xs text-stone-500">
                <span class="font-medium text-stone-700">Kelengkapan:</span> {{ $kelengkapan }}
            </p>
        </div>

        <div class="mt-4 pt-4 border-t border-stone-100 flex items-center justify-between">
            <div>
                <span class="text-xs text-stone-400 block">Harga Sewa</span>
                <span class="text-base font-bold text-amber-800">Rp {{ number_format($harga, 0, ',', '.') }}</span>
            </div>
            <a href="{{ route('login') }}" class="px-4 py-2 text-xs font-semibold rounded-lg bg-amber-700 text-white hover:bg-amber-800 transition">
                Cek Jadwal
            </a>
        </div>
    </div>
</div>