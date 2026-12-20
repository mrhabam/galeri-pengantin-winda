@extends('layouts.app')

@section('title', 'Katalog Lengkap & Jadwal Fitting - Galeri Pengantin Winda')

@section('content')
    <section class="bg-rose-50/70 py-12 border-b border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="font-serif-elegant text-3xl md:text-4xl font-bold text-stone-900">
                Katalog Lengkap Busana & Paket
            </h1>
            <p class="text-stone-600 mt-2 max-w-2xl mx-auto">
                Temukan koleksi lengkap gaun pengantin, beskap pria, seragam pendamping, hingga paket dekorasi dan tata rias.
            </p>
        </div>
    </section>

    {{-- Grid Semua Katalog --}}
    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @forelse($semuaLayanan as $item)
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
                        Belum ada data katalog yang tersedia.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Form Janji Temu Fitting / Konsultasi --}}
    <section class="py-12 bg-white border-t border-stone-200">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <h2 class="font-serif-elegant text-2xl font-bold text-stone-900">Buat Janji Temu Fitting & Konsultasi</h2>
                <p class="text-sm text-stone-600 mt-1">Isi formulir di bawah ini untuk mengecek ketersediaan tanggal acara Anda.</p>
            </div>

            <form action="{{ route('konsultasi.kirim') }}" method="POST" class="space-y-4 bg-stone-50 p-6 rounded-xl border border-stone-200">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Nama Calon Pengantin / Pemesan</label>
                    <input type="text" name="nama" required placeholder="Contoh: Rina & Dimas"
                        class="w-full rounded-lg border-stone-300 border px-3 py-2 text-sm focus:border-rose-600 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Rencana Tanggal Acara</label>
                    <input type="date" name="tanggal_acara" required
                        class="w-full rounded-lg border-stone-300 border px-3 py-2 text-sm focus:border-rose-600 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Kebutuhan Busana / Paket</label>
                    <textarea name="kebutuhan" rows="3" required placeholder="Sebutkan busana atau paket yang diminati..."
                        class="w-full rounded-lg border-stone-300 border px-3 py-2 text-sm focus:border-rose-600 focus:outline-none"></textarea>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 bg-rose-700 text-white text-sm font-semibold rounded-lg hover:bg-rose-800 transition">
                    Kirim Permintaan Jadwal
                </button>
            </form>
        </div>
    </section>
@endsection