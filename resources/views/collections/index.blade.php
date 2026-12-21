@extends('layouts.app')

@section('title', 'Master Data Koleksi Sejarah')

@section('content')
<div class="rounded-xl bg-white p-6 shadow-sm">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-semibold">Master Data Koleksi Sejarah</h1>
        <a href="{{ route('collections.create') }}" class="rounded-lg bg-amber-700 px-4 py-2 text-sm font-medium text-white hover:bg-amber-800">
            + Tambah Koleksi
        </a>
    </div>

    {{-- Form Pencarian & Filter --}}
    <form method="GET" action="{{ route('collections.index') }}" class="mb-5 grid grid-cols-1 gap-3 md:grid-cols-4">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode, judul, deskripsi..."
               class="rounded border border-stone-300 px-3 py-2 text-sm md:col-span-2">
        <select name="category" class="rounded border border-stone-300 px-3 py-2 text-sm">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <button type="submit" class="rounded bg-stone-800 px-4 py-2 text-sm text-white">Cari</button>
            <a href="{{ route('collections.index') }}" class="rounded border px-3 py-2 text-sm">Reset</a>
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            <thead>
                <tr class="border-b bg-stone-50">
                    <th class="p-3">Kode</th>
                    <th class="p-3">Judul</th>
                    <th class="p-3">Kategori</th>
                    <th class="p-3">Tahun</th>
                    <th class="p-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($collections as $item)
                    <tr class="border-b hover:bg-stone-50">
                        <td class="p-3 font-mono text-xs">{{ $item->code }}</td>
                        <td class="p-3 font-medium">{{ $item->title }}</td>
                        <td class="p-3">{{ $item->category }}</td>
                        <td class="p-3">{{ $item->year ?? '-' }}</td>
                        <td class="p-3 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('collections.edit', $item) }}" class="rounded border px-2.5 py-1 text-xs hover:bg-stone-100">
                                    Edit
                                </a>
                                <form action="{{ route('collections.destroy', $item) }}" method="POST"
                                      onsubmit="return confirm('Hapus koleksi \'{{ addslashes($item->title) }}\'?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded bg-rose-600 px-2.5 py-1 text-xs text-white hover:bg-rose-700">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-stone-500">Belum ada data koleksi yang sesuai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $collections->links() }}
    </div>
</div>
@endsection