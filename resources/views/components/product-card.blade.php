@props([
    'nama',
    'kategori' => 'Gaun Pengantin',
    'harga' => 0,
    'stok' => 0,
    'kelengkapan' => '',
    'gambar' => 'images/1.png',
])

@php
    $srcGambar = \Illuminate\Support\Str::startsWith($gambar, ['http://', 'https://'])
        ? $gambar
        : asset(ltrim($gambar ?: 'images/1.png', '/'));
@endphp

<div class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col h-full">
    <div class="relative w-full bg-stone-100 overflow-hidden" style="height: 280px;">
        <img
            src="{{ $srcGambar }}"
            alt="{{ $nama }}"
            class="w-full h-full object-cover object-top"
            style="width: 100%; height: 100%; object-fit: cover; object-position: top center; display: block;"
            onerror="this.onerror=null;this.src='{{ asset('images/1.png') }}';"
        >
        <span class="absolute top-3 left-3 px-3 py-1 text-xs font-semibold rounded-full bg-white/90 text-amber-900">
            {{ $kategori }}
        </span>
        <span class="absolute top-3 right-3 px-3 py-1 text-xs font-semibold rounded-full {{ $stok > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
            {{ $stok > 0 ? "Ready Sewa ($stok)" : 'Sedang Disewa' }}
        </span>
    </div>

    <div class="p-5 flex-grow flex flex-col justify-between">
        <div>
            <h3 class="font-semibold text-lg text-stone-900 leading-snug">{{ $nama }}</h3>
            <p class="mt-2 text-xs text-stone-500 leading-relaxed">
                <span class="font-medium text-stone-700">Kelengkapan:</span> {{ $kelengkapan }}
            </p>
        </div>

        <div class="mt-4 pt-4 border-t border-stone-100 flex items-center justify-between gap-2">
            <div>
                <span class="text-xs text-stone-400 block">Harga Sewa</span>
                <span class="text-base font-bold text-amber-800">Rp {{ number_format((float) $harga, 0, ',', '.') }}</span>
            </div>
            <a href="{{ route('login') }}" class="px-4 py-2 text-xs font-semibold rounded-lg bg-amber-700 text-white hover:bg-amber-800 transition shrink-0">
                Cek Jadwal
            </a>
        </div>
    </div>
</div>