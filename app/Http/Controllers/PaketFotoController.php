<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaketFotoRequest;
use App\Http\Requests\UpdatePaketFotoRequest;
use App\Models\KategoriPaket;
use App\Models\PaketFoto;
use Illuminate\Http\Request;

class PaketFotoController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('q');

        $pakets = PaketFoto::with('kategori')
            ->when($search, function ($query) use ($search) {
                $query->where('nama_paket', 'like', '%' . $search . '%')
                    ->orWhereHas('kategori', function ($q) use ($search) {
                        $q->where('nama_kategori', 'like', '%' . $search . '%');
                    });
            })
            ->orderByDesc('id_paket')
            ->paginate(10)
            ->withQueryString();

        return view('paket_foto.index', compact('pakets', 'search'));
    }

    public function create()
    {
        $kategoris = KategoriPaket::orderBy('nama_kategori')->get();

        return view('paket_foto.create', compact('kategoris'));
    }

    public function store(StorePaketFotoRequest $request)
    {
        PaketFoto::create($request->validated());

        return redirect()
            ->route('paket-foto.index')
            ->with('success', 'Data paket foto berhasil ditambahkan.');
    }

    public function show(PaketFoto $paket_foto)
    {
        return redirect()->route('paket-foto.edit', $paket_foto);
    }

    public function edit(PaketFoto $paket_foto)
    {
        $kategoris = KategoriPaket::orderBy('nama_kategori')->get();

        return view('paket_foto.edit', compact('paket_foto', 'kategoris'));
    }

    public function update(UpdatePaketFotoRequest $request, PaketFoto $paket_foto)
    {
        $paket_foto->update($request->validated());

        return redirect()
            ->route('paket-foto.index')
            ->with('success', 'Data paket foto berhasil diperbarui.');
    }

    public function destroy(PaketFoto $paket_foto)
    {
        $paket_foto->delete();

        return redirect()
            ->route('paket-foto.index')
            ->with('success', 'Data paket foto berhasil dihapus.');
    }
}