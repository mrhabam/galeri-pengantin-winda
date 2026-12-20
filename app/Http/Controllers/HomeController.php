<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    private function baseProdukQuery()
    {
        return DB::table('produks')
            ->leftJoin('kategori_produks', 'produks.kategori_id', '=', 'kategori_produks.kategori_id')
            ->select(
                'produks.*',
                'kategori_produks.nama_kategori'
            )
            ->orderBy('produks.produk_id');
    }

    public function index()
    {
        $produkUnggulan = $this->baseProdukQuery()
            ->limit(3)
            ->get();

        return view('home', compact('produkUnggulan'));
    }

    public function katalog(Request $request)
    {
        $produks = $this->baseProdukQuery()->get();
        $semuaLayanan = $produks;

        return view('katalog', compact('produks', 'semuaLayanan'));
    }

    public function kirimPesan(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'tanggal_acara' => ['required', 'date'],
            'kebutuhan' => ['required', 'string', 'max:2000'],
        ]);

        // Simpan ke database jika tabel konsultasi sudah tersedia, atau beri notifikasi sukses sementara:
        return back()->with('success', 'Permintaan jadwal fitting & konsultasi untuk ' . $validated['nama'] . ' telah diterima.');
    }
}