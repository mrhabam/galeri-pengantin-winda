@extends('layouts.app')

@section('title', 'Beranda — Galeri Pengantin Winda')

@section('content')
    <section id="tentang" class="bg-gradient-to-br from-amber-50 via-stone-50 to-amber-100/60 py-16 md:py-24 border-b border-amber-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="inline-block px-3 py-1 text-xs font-semibold tracking-wider uppercase rounded-full bg-amber-100 text-amber-800">
                    Wedding Gallery & Bridal Service
                </span>
                <h1 class="mt-4 font-serif text-4xl md:text-5xl font-bold text-stone-900 leading-tight">
                    Wujudkan Pernikahan Impian Bersama <span class="text-amber-700">Galeri Pengantin Winda</span>
                </h1>
                <p class="mt-4 text-base text-stone-600 leading-relaxed">
                    Layanan terpadu penyewaan gaun pengantin wanita, set busana pengantin pria, baju pelayan acara, tata rias pengantin (MUA), hingga dekorasi pelaminan dengan sistem cek ketersediaan jadwal real-time.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="#katalog" class="px-6 py-3 rounded-xl bg-amber-700 text-white font-semibold text-sm hover:bg-amber-800 transition">
                        Lihat Katalog Ready Sewa
                    </a>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-amber-100">
                <h2 class="font-serif text-xl font-bold text-stone-900">Keunggulan Layanan Kami</h2>
                <ul class="mt-4 space-y-3 text-sm text-stone-600">
                    <li class="flex items-start gap-2"><span class="text-amber-700 font-bold">✓</span> <span><strong>Stok Ready Sewa Terpantau:</strong> Katalog menampilkan ketersediaan nyata dan rincian kelengkapan busana (hijab, ciput, manset, aksesori).</span></li>
                    <li class="flex items-start gap-2"><span class="text-amber-700 font-bold">✓</span> <span><strong>Bebas Bentrok Jadwal:</strong> Validasi tanggal acara otomatis sebelum pemesanan diproses.</span></li>
                    <li class="flex items-start gap-2"><span class="text-amber-700 font-bold">✓</span> <span><strong>Pembayaran Fleksibel:</strong> Mendukung skema Uang Muka (DP) atau Lunas via Transfer Bank maupun Tunai/COD.</span></li>
                </ul>
            </div>
        </div>
    </section>

    <section id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center max-w-2xl mx-auto">
            <h2 class="font-serif text-3xl font-bold text-stone-900">Katalog Layanan & Busana Pengantin</h2>
            <p class="mt-2 text-sm text-stone-600">Pilih kategori layanan pernikahan yang tersedia untuk tanggal acara Anda.</p>
        </div>

        <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($produkUnggulan as $item)
                <x-product-card
                    :nama="$item['nama']"
                    :kategori="$item['kategori']"
                    :harga="$item['harga']"
                    :stok="$item['stok']"
                    :kelengkapan="$item['kelengkapan']"
                    :gambar="$item['gambar']"
                />
            @endforeach
        </div>
    </section>
@endsection