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
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @forelse($produkUnggulan as $item)
                    <x-product-card
                        :nama="$item->nama_produk"
                        :kategori="$item->nama_kategori ?? 'Gaun Pengantin'"
                        :harga="$item->harga_sewa"
                        :stok="$item->stok"
                        :kelengkapan="$item->deskripsi ?? ''"
                        :gambar="$item->foto ? asset($item->foto) : asset('images/1.png')"
                    />
                @empty
                    <div class="col-span-full text-center py-10 text-stone-500">
                        Belum ada koleksi unggulan yang tersedia.
                    </div>
                @endforelse
            </div>
            <div class="text-center mt-10">
                <a href="{{ route('katalog') }}" class="inline-block px-6 py-3 bg-white text-rose-700 font-semibold rounded-lg border border-rose-200 hover:bg-rose-50 transition">
                    Lihat Semua Koleksi →
                </a>
            </div>
        </div>
    </section>

    {{-- Kontak & Jadwal Fitting --}}
    <section id="kontak" class="py-16 bg-white border-t border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="text-xs font-semibold uppercase tracking-widest text-rose-700">
                    Hubungi Kami
                </span>
                <h2 class="font-serif-elegant text-3xl font-bold text-stone-900 mt-2">
                    Kontak & Jadwal Fitting Galeri
                </h2>
                <p class="text-stone-600 mt-2 max-w-2xl mx-auto">
                    Silakan hubungi kami untuk konsultasi busana pengantin, cek ketersediaan tanggal, atau buat janji temu fitting langsung.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
                {{-- Informasi Galeri --}}
                <div class="space-y-6 bg-stone-50 p-6 sm:p-8 rounded-2xl border border-stone-200">
                    <div>
                        <h3 class="font-serif-elegant text-xl font-bold text-stone-900 mb-4">
                            Informasi Galeri Pengantin Winda
                        </h3>
                        <ul class="space-y-4 text-sm text-stone-600">
                            <li>
                                <span class="font-semibold text-stone-800 block">Alamat Galeri</span>
                                🏡 Jl. Woloare B samping SD Muhamadiyah, Ende, East Nusa Tengga
                            </li>
                            <li>
                                <span class="font-semibold text-stone-800 block">Jam Operasional & Fitting</span>
                                Senin – Sabtu: 09.00 – 17.00 WITA (Minggu & hari besar dengan perjanjian)
                            </li>
                            <li>
                                <span class="font-semibold text-stone-800 block">Konsultasi & Cek Tanggal</span>
                                Isi formulir di samping untuk mencatat rencana tanggal acara dan kebutuhan busana Anda.
                            </li>
                        </ul>
                    </div>

                    <div class="pt-4 border-t border-stone-200 flex flex-wrap gap-3">
                        <a href="{{ route('katalog') }}" class="px-5 py-2.5 bg-rose-700 text-white text-sm font-semibold rounded-lg hover:bg-rose-800 transition">
                            Buka Katalog Lengkap
                        </a>
                        <a href="{{ route('login') }}" class="px-5 py-2.5 bg-white text-stone-800 text-sm font-semibold rounded-lg border border-stone-300 hover:bg-stone-100 transition">
                            Masuk / Cek Jadwal
                        </a>
                    </div>
                </div>

                {{-- Form Pesan & Konsultasi --}}
                <div class="bg-stone-50 p-6 sm:p-8 rounded-2xl border border-stone-200">
                    <h3 class="font-serif-elegant text-xl font-bold text-stone-900 mb-1">
                        Kirim Pesan & Permintaan Jadwal
                    </h3>
                    <p class="text-xs text-stone-500 mb-5">
                        Isi data di bawah ini untuk menanyakan ketersediaan gaun, beskap, atau paket pernikahan.
                    </p>

                    @if(session('success'))
                        <div class="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('konsultasi.kirim') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-stone-700 mb-1">Nama Calon Pengantin / Pemesan</label>
                            <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Rina & Dimas"
                                class="w-full rounded-lg border-stone-300 border bg-white px-3 py-2 text-sm focus:border-rose-600 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-stone-700 mb-1">Rencana Tanggal Acara</label>
                            <input type="date" name="tanggal_acara" value="{{ old('tanggal_acara') }}" required
                                class="w-full rounded-lg border-stone-300 border bg-white px-3 py-2 text-sm focus:border-rose-600 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-stone-700 mb-1">Kebutuhan Busana / Paket</label>
                            <textarea name="kebutuhan" rows="3" required placeholder="Sebutkan busana atau paket yang diminati..."
                                class="w-full rounded-lg border-stone-300 border bg-white px-3 py-2 text-sm focus:border-rose-600 focus:outline-none">{{ old('kebutuhan') }}</textarea>
                        </div>

                        <button type="submit" class="w-full py-2.5 px-4 bg-rose-700 text-white text-sm font-semibold rounded-lg hover:bg-rose-800 transition">
                            Kirim Permintaan Jadwal
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection