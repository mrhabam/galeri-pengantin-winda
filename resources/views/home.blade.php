@extends('layouts.app')

@section('title', 'Beranda - Galeri Pengantin Winda')

@section('content')
    {{-- Hero Section --}}
    <section id="beranda" class="bg-gradient-to-b from-rose-50 to-stone-50 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="text-xs font-semibold uppercase tracking-widest text-rose-700">
                Selamat Datang di Galeri Pengantin Winda
            </span>
            <h1 class="font-serif-elegant text-4xl md:text-5xl font-bold text-stone-900 mt-3 mb-6 leading-tight">
                Wujudkan Pernikahan Impian dengan Sentuhan Elegan & Tradisi
            </h1>
            <p class="max-w-2xl mx-auto text-stone-600 text-base md:text-lg mb-8">
                Penyedia jasa penyewaan gaun pengantin adat & modern, busana pengantin pria, seragam pendamping, serta paket dekorasi pelaminan lengkap.
            </p>
            <div class="flex justify-center gap-4">
                <a href="#layanan" class="px-6 py-3 bg-rose-700 text-white font-medium rounded-lg hover:bg-rose-800 transition shadow-sm">
                    Lihat Katalog & Paket
                </a>
                <a href="#tentang" class="px-6 py-3 bg-white text-stone-800 font-medium rounded-lg border border-stone-300 hover:bg-stone-100 transition">
                    Profil UMKM
                </a>
            </div>
        </div>
    </section>

    {{-- Profil & Statistik UMKM --}}
    <section id="tentang" class="py-16 bg-white border-y border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="font-serif-elegant text-3xl font-bold text-stone-900 mb-4">Profil Galeri Pengantin Winda</h2>
                    <p class="text-stone-600 leading-relaxed mb-4">
                        Berawal dari dedikasi terhadap seni tata rias dan busana pernikahan, <strong>Galeri Pengantin Winda</strong> hadir membantu calon pengantin mempersiapkan kebutuhan hari istimewa secara praktis dan terpercaya.
                    </p>
                    <p class="text-stone-600 leading-relaxed">
                        Setiap koleksi busana dirawat secara berkala dengan kelengkapan aksesoris penuh dan layanan <em>fitting</em> ukuran agar nyaman dikenakan sepanjang acara.
                    </p>
                </div>
                <div class="grid grid-cols-3 gap-4 text-center">
                    <div class="p-6 bg-stone-50 rounded-xl border border-stone-200">
                        <div class="font-serif-elegant text-2xl font-bold text-rose-700">5+ Tahun</div>
                        <div class="text-xs text-stone-500 mt-1">Pengalaman</div>
                    </div>
                    <div class="p-6 bg-stone-50 rounded-xl border border-stone-200">
                        <div class="font-serif-elegant text-2xl font-bold text-rose-700">150+ Busana</div>
                        <div class="text-xs text-stone-500 mt-1">Koleksi Galeri</div>
                    </div>
                    <div class="p-6 bg-stone-50 rounded-xl border border-stone-200">
                        <div class="font-serif-elegant text-2xl font-bold text-rose-700">300+ Klien</div>
                        <div class="text-xs text-stone-500 mt-1">Pasangan Puas</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Katalog Produk & Paket Unggulan --}}
    <section id="layanan" class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="font-serif-elegant text-3xl font-bold text-stone-900">Koleksi & Paket Unggulan</h2>
                <p class="text-stone-600 mt-2">Pilihan busana pengantin, seragam acara, dan dekorasi pelaminan siap sewa.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($produkUnggulan as $item)
                    <x-service-card
                        :nama="$item['nama']"
                        :kategori="$item['kategori']"
                        :harga="$item['harga']"
                        :stok="$item['stok']"
                        :kelengkapan="$item['kelengkapan']"
                        :gambar="$item['gambar']"
                    />
                @endforeach
            </div>
        </div>
    </section>
@endsection