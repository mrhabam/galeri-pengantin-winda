@extends('layouts.app')

@section('title', 'Dashboard Admin — Galeri Pengantin Winda')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl border border-amber-100 p-8 shadow-sm">
        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-800 uppercase">Role: Admin</span>
        <h1 class="mt-3 font-serif text-3xl font-bold text-stone-900">Selamat Datang, {{ auth()->user()->nama_lengkap }}</h1>
        <p class="mt-2 text-sm text-stone-600">Halaman ini terproteksi oleh middleware khusus Admin Galeri Pengantin Winda.</p>
    </div>
</div>
@endsection