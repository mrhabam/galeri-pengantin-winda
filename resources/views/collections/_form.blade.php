<div class="space-y-4">
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div>
            <label for="code" class="block text-sm font-medium">Kode Koleksi *</label>
            <input type="text" id="code" name="code"
                   value="{{ old('code', $collection->code) }}"
                   class="mt-1 w-full rounded border px-3 py-2 text-sm @error('code') border-rose-500 @else border-stone-300 @enderror">
            @error('code')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="title" class="block text-sm font-medium">Judul Koleksi / Informasi Sejarah *</label>
            <input type="text" id="title" name="title"
                   value="{{ old('title', $collection->title) }}"
                   class="mt-1 w-full rounded border px-3 py-2 text-sm @error('title') border-rose-500 @else border-stone-300 @enderror">
            @error('title')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div>
            <label for="category" class="block text-sm font-medium">Kategori *</label>
            <select id="category" name="category"
                    class="mt-1 w-full rounded border px-3 py-2 text-sm @error('category') border-rose-500 @else border-stone-300 @enderror">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}" @selected(old('category', $collection->category) === $cat)>
                        {{ $cat }}
                    </option>
                @endforeach
            </select>
            @error('category')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="year" class="block text-sm font-medium">Tahun</label>
            <input type="number" id="year" name="year"
                   value="{{ old('year', $collection->year) }}"
                   class="mt-1 w-full rounded border px-3 py-2 text-sm @error('year') border-rose-500 @else border-stone-300 @enderror">
            @error('year')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="location_origin" class="block text-sm font-medium">Asal Lokasi / Tempat</label>
            <input type="text" id="location_origin" name="location_origin"
                   value="{{ old('location_origin', $collection->location_origin) }}"
                   class="mt-1 w-full rounded border px-3 py-2 text-sm @error('location_origin') border-rose-500 @else border-stone-300 @enderror">
            @error('location_origin')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium">Deskripsi Sejarah *</label>
        <textarea id="description" name="description" rows="4"
                  class="mt-1 w-full rounded border px-3 py-2 text-sm @error('description') border-rose-500 @else border-stone-300 @enderror">{{ old('description', $collection->description) }}</textarea>
        @error('description')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <label for="image" class="block text-sm font-medium">Foto / Dokumen (JPG, PNG, WEBP, maks 2MB)</label>
            <input type="file" id="image" name="image" accept="image/*" class="mt-1 text-sm">
            @error('image')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_featured" value="1"
                   @checked(old('is_featured', $collection->is_featured))>
            <span>Tampilkan sebagai koleksi unggulan</span>
        </label>
    </div>
</div>