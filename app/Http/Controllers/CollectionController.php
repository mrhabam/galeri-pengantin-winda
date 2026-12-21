<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCollectionRequest;
use App\Http\Requests\UpdateCollectionRequest;
use App\Models\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CollectionController extends Controller
{
    private const CATEGORIES = [
        'Arsip & Dokumen',
        'Foto Sejarah',
        'Benda Peninggalan',
        'Biografi & Pidato',
    ];

    public function index(Request $request)
    {
        $search = (string) $request->query('q', '');
        $category = (string) $request->query('category', '');

        $collections = Collection::query()
            ->search($search)
            ->category($category)
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('collections.index', [
            'collections' => $collections,
            'categories'  => self::CATEGORIES,
            'search'      => $search,
            'category'    => $category,
        ]);
    }

    public function create()
    {
        return view('collections.create', [
            'collection' => new Collection(),
            'categories' => self::CATEGORIES,
        ]);
    }

    public function store(StoreCollectionRequest $request)
    {
        $data = $request->validated();
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('collections', 'public');
        }

        Collection::create($data);

        return redirect()
            ->route('collections.index')
            ->with('success', "Koleksi \"{$data['title']}\" berhasil ditambahkan.");
    }

    public function edit(Collection $collection)
    {
        return view('collections.edit', [
            'collection' => $collection,
            'categories' => self::CATEGORIES,
        ]);
    }

    public function update(UpdateCollectionRequest $request, Collection $collection)
    {
        $data = $request->validated();
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            if ($collection->image_path) {
                Storage::disk('public')->delete($collection->image_path);
            }
            $data['image_path'] = $request->file('image')->store('collections', 'public');
        }

        $collection->update($data);

        return redirect()
            ->route('collections.index')
            ->with('success', "Koleksi \"{$collection->title}\" berhasil diperbarui.");
    }

    public function destroy(Collection $collection)
    {
        $title = $collection->title;

        if ($collection->image_path) {
            Storage::disk('public')->delete($collection->image_path);
        }

        $collection->delete();

        return redirect()
            ->route('collections.index')
            ->with('success', "Koleksi \"{$title}\" berhasil dihapus.");
    }
}