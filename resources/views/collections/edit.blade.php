@extends('layouts.app')

@section('title', 'Edit Koleksi: ' . $collection->title)

@section('content')
<div class="rounded-xl bg-white p-6 shadow-sm">
    <h1 class="mb-4 text-xl font-semibold">Edit Koleksi Sejarah</h1>

    <form action="{{ route('collections.update', $collection) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('collections._form')

        <div class="mt-6 flex items-center gap-3">
            <button type="submit" class="rounded-lg bg-amber-700 px-4 py-2 text-sm font-medium text-white hover:bg-amber-800">
                Perbarui Koleksi
            </button>
            <a href="{{ route('collections.index') }}" class="rounded-lg border px-4 py-2 text-sm">Kembali</a>
        </div>
    </form>
</div>
@endsection