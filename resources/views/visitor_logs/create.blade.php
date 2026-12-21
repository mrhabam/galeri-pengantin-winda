@extends('layouts.app')

@section('title', 'Form Pencatatan Pengunjung')

@section('content')
<div class="mx-auto max-w-2xl rounded-xl bg-white p-6 shadow-sm">
    <h1 class="mb-4 text-xl font-semibold">Form Pencatatan Kunjungan</h1>

    <form action="{{ route('visitor-logs.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="visitor_name" class="block text-sm font-medium">Nama Pengunjung / Koordinator *</label>
            <input type="text" id="visitor_name" name="visitor_name" value="{{ old('visitor_name') }}"
                   class="mt-1 w-full rounded border px-3 py-2 text-sm @error('visitor_name') border-rose-500 @else border-stone-300 @enderror">
            @error('visitor_name')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label for="origin_city" class="block text-sm font-medium">Asal Kota *</label>
                <input type="text" id="origin_city" name="origin_city" value="{{ old('origin_city') }}"
                       class="mt-1 w-full rounded border px-3 py-2 text-sm @error('origin_city') border-rose-500 @else border-stone-300 @enderror">
                @error('origin_city')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="visit_date" class="block text-sm font-medium">Tanggal Kunjungan *</label>
                <input type="date" id="visit_date" name="visit_date" value="{{ old('visit_date', date('Y-m-d')) }}"
                       class="mt-1 w-full rounded border px-3 py-2 text-sm @error('visit_date') border-rose-500 @else border-stone-300 @enderror">
                @error('visit_date')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="visitor_count" class="block text-sm font-medium">Jumlah Orang *</label>
                <input type="number" id="visitor_count" name="visitor_count" min="1" value="{{ old('visitor_count', 1) }}"
                       class="mt-1 w-full rounded border px-3 py-2 text-sm @error('visitor_count') border-rose-500 @else border-stone-300 @enderror">
                @error('visitor_count')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="purpose" class="block text-sm font-medium">Tujuan Kunjungan *</label>
            <input type="text" id="purpose" name="purpose" value="{{ old('purpose') }}"
                   class="mt-1 w-full rounded border px-3 py-2 text-sm @error('purpose') border-rose-500 @else border-stone-300 @enderror">
            @error('purpose')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="notes" class="block text-sm font-medium">Catatan (Opsional)</label>
            <textarea id="notes" name="notes" rows="2"
                      class="mt-1 w-full rounded border border-stone-300 px-3 py-2 text-sm">{{ old('notes') }}</textarea>
            @error('notes')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="rounded-lg bg-amber-700 px-5 py-2 text-sm font-medium text-white hover:bg-amber-800">
            Catat Kunjungan
        </button>
    </form>
</div>
@endsection