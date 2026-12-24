@extends('layouts.app')

@section('title', 'Edit Paket Foto — Galeri Pengantin Winda')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white rounded-2xl border border-amber-100 shadow-sm p-6 sm:p-8">
        <div class="flex items-center justify-between gap-4 pb-6 border-b border-stone-100">
            <div>
                <h1 class="font-serif text-2xl font-bold text-stone-900">Edit Paket Foto</h1>
                <p class="mt-1 text-sm text-stone-500">Perbarui data paket foto yang dipilih.</p>
            </div>

            <a href="{{ route('paket-foto.index') }}"
               class="px-4 py-2 text-sm font-medium rounded-lg border border-stone-300 text-stone-700 hover:bg-stone-50 transition">
                Kembali
            </a>
        </div>

        <form action="{{ route('paket-foto.update', $paket_foto->id_paket) }}" method="POST" class="mt-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="id_kategori" class="block text-sm font-medium text-stone-700 mb-1">
                    Kategori Paket <span class="text-red-600">*</span>
                </label>
                <select name="id_kategori"
                        id="id_kategori"
                        class="w-full px-4 py-2.5 text-sm rounded-lg border border-stone-300 bg-white text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id_kategori }}" {{ old('id_kategori', $paket_foto->id_kategori) == $kategori->id_kategori ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('id_kategori')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nama_paket" class="block text-sm font-medium text-stone-700 mb-1">
                    Nama Paket <span class="text-red-600">*</span>
                </label>
                <input type="text"
                       name="nama_paket"
                       id="nama_paket"
                       value="{{ old('nama_paket', $paket_foto->nama_paket) }}"
                       class="w-full px-4 py-2.5 text-sm rounded-lg border border-stone-300 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600">
                @error('nama_paket')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="harga" class="block text-sm font-medium text-stone-700 mb-1">
                        Harga (Rp) <span class="text-red-600">*</span>
                    </label>
                    <input type="number"
                           step="0.01"
                           name="harga"
                           id="harga"
                           value="{{ old('harga', $paket_foto->harga) }}"
                           class="w-full px-4 py-2.5 text-sm rounded-lg border border-stone-300 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600">
                    @error('harga')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="durasi_jam" class="block text-sm font-medium text-stone-700 mb-1">
                        Durasi (Jam) <span class="text-red-600">*</span>
                    </label>
                    <input type="number"
                           name="durasi_jam"
                           id="durasi_jam"
                           value="{{ old('durasi_jam', $paket_foto->durasi_jam) }}"
                           class="w-full px-4 py-2.5 text-sm rounded-lg border border-stone-300 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600">
                    @error('durasi_jam')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-medium text-stone-700 mb-1">
                    Deskripsi
                </label>
                <textarea name="deskripsi"
                          id="deskripsi"
                          rows="3"
                          class="w-full px-4 py-2.5 text-sm rounded-lg border border-stone-300 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600">{{ old('deskripsi', $paket_foto->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2 flex items-center justify-end gap-3">
                <a href="{{ route('paket-foto.index') }}"
                   class="px-4 py-2.5 text-sm font-medium rounded-lg border border-stone-300 text-stone-700 hover:bg-stone-50 transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 text-sm font-semibold rounded-lg bg-amber-800 text-white hover:bg-amber-900 transition">
                    Perbarui
                </button>
            </div>
        </form>
    </div>
</div>
@endsection