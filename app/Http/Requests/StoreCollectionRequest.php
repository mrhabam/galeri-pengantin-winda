<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCollectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage-collections') ?? false;
    }

    public function rules(): array
    {
        return [
            'code'            => ['required', 'string', 'max:50', 'unique:collections,code'],
            'title'           => ['required', 'string', 'max:150'],
            'category'        => ['required', 'string', 'max:80'],
            'year'            => ['nullable', 'integer', 'min:1800', 'max:' . date('Y')],
            'location_origin' => ['nullable', 'string', 'max:120'],
            'description'     => ['required', 'string', 'min:10'],
            'image'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured'     => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required'            => 'Kode koleksi wajib diisi.',
            'code.unique'              => 'Kode koleksi sudah digunakan oleh data lain.',
            'code.max'                 => 'Kode koleksi maksimal 50 karakter.',
            'title.required'           => 'Judul koleksi atau informasi sejarah wajib diisi.',
            'title.max'                => 'Judul koleksi maksimal 150 karakter.',
            'category.required'        => 'Kategori koleksi wajib dipilih.',
            'year.integer'             => 'Tahun harus berupa angka yang valid.',
            'year.min'                 => 'Tahun minimal 1800.',
            'year.max'                 => 'Tahun tidak boleh melebihi tahun berjalan.',
            'location_origin.max'      => 'Lokasi/tempat asal maksimal 120 karakter.',
            'description.required'     => 'Deskripsi sejarah wajib diisi.',
            'description.min'          => 'Deskripsi sejarah minimal 10 karakter.',
            'image.image'              => 'Berkas yang diunggah harus berupa gambar.',
            'image.mimes'              => 'Format gambar yang didukung: JPG, JPEG, PNG, atau WEBP.',
            'image.max'                => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}