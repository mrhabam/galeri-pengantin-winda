<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $produkUnggulan = [
            [
                'nama' => 'Gaun Pengantin Adat Modern Gold',
                'kategori' => 'Gaun Wanita',
                'harga' => 1500000,
                'stok' => 2,
                'kelengkapan' => 'Gaun utama, hijab, ciput, manset, veil, dan mahkota',
                'gambar' => 'https://placehold.co/600x450/f5f5f4/78350f?text=Gaun+Pengantin+Wanita',
            ],
            [
                'nama' => '1 Set Beskap & Jas Pengantin Pria',
                'kategori' => 'Baju Pria',
                'harga' => 850000,
                'stok' => 3,
                'kelengkapan' => 'Jas/Beskap, rompi dalam, celana, peci/destar, dan selop',
                'gambar' => 'https://placehold.co/600x450/f5f5f4/78350f?text=Set+Busana+Pria',
            ],
            [
                'nama' => 'Seragam Baju Pelayan & Pendamping',
                'kategori' => 'Baju Pelayan',
                'harga' => 150000,
                'stok' => 10,
                'kelengkapan' => 'Atasan kebaya/kemeja seragam, bawahan kain, dan selendang',
                'gambar' => 'https://placehold.co/600x450/f5f5f4/78350f?text=Baju+Pelayan+Acara',
            ],
            [
                'nama' => 'Paket Dekorasi Pelaminan Klasik',
                'kategori' => 'Dekorasi Panggung',
                'harga' => 4500000,
                'stok' => 1,
                'kelengkapan' => 'Backdrop 6m, kursi pelaminan, rangkaian bunga, dan lighting panggung',
                'gambar' => 'https://placehold.co/600x450/f5f5f4/78350f?text=Dekorasi+Pelaminan',
            ],
        ];

        return view('home', compact('produkUnggulan'));
    }

    public function katalog()
    {
        $semuaLayanan = [
            [
                'nama' => 'Gaun Pengantin Adat Modern Gold',
                'kategori' => 'Gaun Wanita',
                'harga' => 1500000,
                'stok' => 2,
                'kelengkapan' => 'Gaun utama, hijab, ciput, manset, veil, dan mahkota',
                'gambar' => 'https://placehold.co/600x450/f5f5f4/78350f?text=Gaun+Pengantin+Wanita',
            ],
            [
                'nama' => 'Kebaya Akad Putih Payet Eksklusif',
                'kategori' => 'Gaun Wanita',
                'harga' => 1200000,
                'stok' => 4,
                'kelengkapan' => 'Kebaya payet, kain songket bawahan, veil tile, dan selop',
                'gambar' => 'https://placehold.co/600x450/f5f5f4/78350f?text=Kebaya+Akad+Putih',
            ],
            [
                'nama' => '1 Set Beskap & Jas Pengantin Pria',
                'kategori' => 'Baju Pria',
                'harga' => 850000,
                'stok' => 3,
                'kelengkapan' => 'Jas/Beskap, rompi dalam, celana, peci/destar, dan selop',
                'gambar' => 'https://placehold.co/600x450/f5f5f4/78350f?text=Set+Busana+Pria',
            ],
            [
                'nama' => 'Seragam Baju Pelayan & Pendamping',
                'kategori' => 'Baju Pelayan',
                'harga' => 150000,
                'stok' => 10,
                'kelengkapan' => 'Atasan kebaya/kemeja seragam, bawahan kain, dan selendang',
                'gambar' => 'https://placehold.co/600x450/f5f5f4/78350f?text=Baju+Pelayan+Acara',
            ],
            [
                'nama' => 'Paket Dekorasi Pelaminan Klasik',
                'kategori' => 'Dekorasi Panggung',
                'harga' => 4500000,
                'stok' => 1,
                'kelengkapan' => 'Backdrop 6m, kursi pelaminan, rangkaian bunga, dan lighting panggung',
                'gambar' => 'https://placehold.co/600x450/f5f5f4/78350f?text=Dekorasi+Pelaminan',
            ],
            [
                'nama' => 'Paket Rias Pengantin (MUA) Akad & Resepsi',
                'kategori' => 'Tata Rias',
                'harga' => 2500000,
                'stok' => 2,
                'kelengkapan' => 'Makeup pengantin wanita & pria, touch-up resepsi, dan rias 2 ibu',
                'gambar' => 'https://placehold.co/600x450/f5f5f4/78350f?text=Paket+MUA+Pengantin',
            ],
        ];

        return view('katalog', compact('semuaLayanan'));
    }

    public function kirimPesan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'tanggal_acara' => 'required|date',
            'kebutuhan' => 'required|string|max:500',
        ]);

        return redirect()->route('katalog')->with('success', 'Terima kasih ' . $request->nama . '! Permintaan jadwal fitting/konsultasi Anda telah dicatat.');
    }
}