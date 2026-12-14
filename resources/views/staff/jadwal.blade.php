@extends('layouts.app')

@section('title', 'Panel Staff Operasional — Galeri Pengantin Winda')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl border border-stone-200 p-8 shadow-sm">
        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800 uppercase">Role: Staff Operasional</span>
        <h1 class="mt-3 font-serif text-3xl font-bold text-stone-900">Halo, {{ auth()->user()->nama_lengkap }}</h1>
        <p class="mt-2 text-sm text-stone-600">Area kerja jadwal kirim/pasang dekorasi, serah terima COD, dan QC barang kembali.</p>
    </div>
</div>
@endsection