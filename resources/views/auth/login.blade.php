@extends('layouts.app')

@section('title', 'Masuk — Galeri Pengantin Winda')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-amber-100 p-8">
        <h1 class="font-serif text-2xl font-bold text-stone-900 text-center">Masuk ke Sistem</h1>
        <p class="mt-1 text-sm text-stone-500 text-center">Galeri Pengantin Winda</p>

        @if ($errors->any())
            <div class="mt-4 p-3 rounded-lg bg-red-50 text-red-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-stone-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="mt-1 w-full rounded-lg border-stone-300 text-sm focus:border-amber-600 focus:ring-amber-600">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700">Kata Sandi</label>
                <input type="password" name="password" required
                    class="mt-1 w-full rounded-lg border-stone-300 text-sm focus:border-amber-600 focus:ring-amber-600">
            </div>
            <button type="submit"
                class="w-full py-2.5 rounded-lg bg-amber-700 text-white font-semibold text-sm hover:bg-amber-800 transition">
                Masuk
            </button>
        </form>
    </div>
</div>
@endsection