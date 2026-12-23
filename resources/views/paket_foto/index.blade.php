@extends('layouts.app')

@section('title', 'Data Paket Foto — Galeri Pengantin Winda')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white rounded-2xl border border-amber-100 shadow-sm p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-stone-100">
            <div>
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-800 uppercase">
                    Master Data
                </span>
                <h1 class="mt-2 font-serif text-2xl sm:text-3xl font-bold text-stone-900">
                    Data Paket Foto
                </h1>
                <p class="mt-1 text-sm text-stone-500">
                    Kelola daftar paket foto, kategori, harga, durasi, dan deskripsi layanan.
                </p>
            </div>

            <a href="{{ route('paket-foto.create') }}"
               class="inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold rounded-lg bg-amber-800 text-white hover:bg-amber-900 transition shrink-0">
                + Tambah Paket Foto
            </a>
        </div>

        @if (session('success'))
            <div class="mt-6">
                <x-alert type="success" :message="session('success')" />
            </div>
        @endif

        @if (session('error'))
            <div class="mt-6">
                <x-alert type="error" :message="session('error')" />
            </div>
        @endif

        <form action="{{ route('paket-foto.index') }}" method="GET" class="mt-6 flex flex-wrap items-center gap-2">
            <input type="text"
                   name="q"
                   value="{{ $search ?? '' }}"
                   placeholder="Cari nama paket atau kategori..."
                   class="w-full sm:w-80 px-4 py-2 text-sm rounded-lg border border-stone-300 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600">

            <button type="submit"
                    class="px-4 py-2 text-sm font-medium rounded-lg bg-amber-700 text-white hover:bg-amber-800 transition">
                Cari
            </button>

            @if (!empty($search))
                <a href="{{ route('paket-foto.index') }}"
                   class="px-4 py-2 text-sm font-medium rounded-lg border border-stone-300 text-stone-700 hover:bg-stone-50 transition">
                    Reset
                </a>
            @endif
        </form>

        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200 text-sm text-left">
                <thead class="bg-stone-50 text-stone-700 font-semibold">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Nama Paket</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Harga</th>
                        <th class="px-4 py-3">Durasi</th>
                        <th class="px-4 py-3">Deskripsi</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-stone-700">
                    @forelse ($pakets as $index => $paket)
                        <tr class="hover:bg-amber-50/40 transition">
                            <td class="px-4 py-3 whitespace-nowrap">{{ $pakets->firstItem() + $index }}</td>
                            <td class="px-4 py-3 font-medium text-stone-900">{{ $paket->nama_paket }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-amber-50 text-amber-800 border border-amber-200">
                                    {{ $paket->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap font-semibold text-amber-900">
                                Rp {{ number_format($paket->harga, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $paket->durasi_jam }} jam</td>
                            <td class="px-4 py-3 max-w-xs">{{ $paket->deskripsi ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('paket-foto.edit', $paket->id_paket) }}"
                                       class="px-3 py-1.5 text-xs font-medium rounded-lg border border-amber-700 text-amber-800 hover:bg-amber-50 transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('paket-foto.destroy', $paket->id_paket) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus paket foto ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 text-xs font-medium rounded-lg bg-red-600 text-white hover:bg-red-700 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-stone-500">
                                Data paket foto belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $pakets->links() }}
        </div>
    </div>
</div>
@endsection