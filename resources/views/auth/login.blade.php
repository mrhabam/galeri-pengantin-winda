@extends('layouts.app')

@section('title', 'Masuk ke Sistem - Galeri Pengantin Winda')

@section('content')
<section class="min-h-[calc(100vh-140px)] bg-gradient-to-br from-rose-50 via-stone-50 to-amber-50/50 py-12 px-4 sm:px-6 lg:px-8 flex items-center">
    <div class="max-w-5xl w-full mx-auto grid grid-cols-1 lg:grid-cols-12 bg-white rounded-3xl border border-stone-200 shadow-lg overflow-hidden">
        {{-- Panel Kiri: Identitas & Informasi Akses --}}
        <div class="lg:col-span-5 bg-gradient-to-b from-rose-900 to-stone-900 text-white p-8 sm:p-10 flex flex-col justify-between">
            <div>
                <span class="inline-block px-3 py-1 text-xs font-semibold tracking-wider uppercase rounded-full bg-white/10 text-rose-200">
                    Portal Internal Galeri
                </span>
                <h2 class="font-serif-elegant text-3xl font-bold mt-4 leading-snug">
                    Galeri Pengantin Winda
                </h2>
                <p class="text-stone-300 text-sm mt-3 leading-relaxed">
                    Masuk untuk mengelola katalog gaun dan paket pernikahan, memantau stok serta jadwal fitting, dan mengatur operasional harian galeri.
                </p>

                <div class="mt-8 space-y-3 text-xs text-stone-200">
                    <div class="p-3.5 rounded-xl bg-white/5 border border-white/10">
                        <div class="font-semibold text-amber-300">Administrator</div>
                        <div class="mt-0.5 text-stone-300">Akses penuh dashboard admin, katalog, jadwal fitting, dan operasional galeri.</div>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-white/10 flex items-center justify-between text-xs text-stone-400">
                <span>&copy; {{ date('Y') }} Galeri Pengantin Winda</span>
                <a href="{{ route('home') }}" class="text-rose-200 hover:text-white underline underline-offset-2">
                    Kembali ke Beranda
                </a>
            </div>
        </div>

        {{-- Panel Kanan: Form Login --}}
        <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center">
            <div class="max-w-md w-full mx-auto">
                <div class="mb-7">
                    <h1 class="font-serif-elegant text-3xl font-bold text-stone-900">
                        Masuk ke Sistem
                    </h1>
                    <p class="text-sm text-stone-500 mt-1">
                        Gunakan email dan kata sandi akun administrator terdaftar.
                    </p>
                </div>

                @if(session('status'))
                    <div class="mb-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-stone-700 mb-1.5">
                            Alamat Email
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="admin@galeriwinda.test"
                            class="w-full rounded-xl border border-stone-300 bg-stone-50/60 px-4 py-2.5 text-sm text-stone-900 focus:bg-white focus:border-rose-600 focus:outline-none transition"
                        >
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-sm font-medium text-stone-700">
                                Kata Sandi
                            </label>
                            <button
                                type="button"
                                id="togglePassword"
                                class="text-xs font-medium text-rose-700 hover:text-rose-800"
                            >
                                Tampilkan
                            </button>
                        </div>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            placeholder="Masukkan kata sandi"
                            class="w-full rounded-xl border border-stone-300 bg-stone-50/60 px-4 py-2.5 text-sm text-stone-900 focus:bg-white focus:border-rose-600 focus:outline-none transition"
                        >
                    </div>

                    <div class="flex items-center justify-between text-xs text-stone-600">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-stone-300 text-rose-700 focus:ring-rose-600">
                            <span>Ingat sesi saya</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3 px-4 bg-amber-700 hover:bg-amber-800 text-white text-sm font-semibold rounded-xl shadow-sm transition cursor-pointer"
                    >
                        Masuk Sekarang
                    </button>
                </form>

                {{-- Bantuan Isi Cepat Akun Lokal (Opsional / Hapus di Produksi) --}}
                <div class="mt-7 pt-6 border-t border-stone-200">
                    <div class="text-xs font-semibold text-stone-500 uppercase tracking-wider mb-3">
                        Isi Cepat Akun Lokal
                    </div>
                    <button
                        type="button"
                        onclick="isiAkun('admin@galeriwinda.test', 'password123')"
                        class="w-full text-left p-3 rounded-xl border border-stone-200 hover:border-rose-300 hover:bg-rose-50/50 transition cursor-pointer"
                    >
                        <div class="text-xs font-bold text-stone-800">Akun Admin</div>
                        <div class="text-[11px] text-stone-500 truncate">admin@galeriwinda.test</div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            toggleBtn.textContent = isPassword ? 'Sembunyikan' : 'Tampilkan';
        });
    }

    function isiAkun(email, password) {
        const emailField = document.getElementById('email');
        const passField = document.getElementById('password');
        if (emailField && passField) {
            emailField.value = email;
            passField.value = password;
        }
    }
</script>
@endsection