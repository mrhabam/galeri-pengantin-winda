<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaketFotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_kategori' => ['required', 'integer', 'exists:kategori_paket,id_kategori'],
            'nama_paket'  => ['required', 'string', 'max:150', Rule::unique('paket_foto', 'nama_paket')],
            'harga'       => ['required', 'numeric', 'min:0'],
            'deskripsi'   => ['nullable', 'string'],
            'durasi_jam'  => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_kategori.required' => 'Kategori paket wajib dipilih.',
            'id_kategori.integer'  => 'Kategori paket tidak valid.',
            'id_kategori.exists'   => 'Kategori paket yang dipilih tidak ditemukan.',
            'nama_paket.required'  => 'Nama paket wajib diisi.',
            'nama_paket.max'       => 'Nama paket maksimal 150 karakter.',
            'nama_paket.unique'    => 'Nama paket sudah terdaftar, gunakan nama lain.',
            'harga.required'       => 'Harga paket wajib diisi.',
            'harga.numeric'        => 'Harga paket harus berupa angka.',
            'harga.min'            => 'Harga paket tidak boleh kurang dari 0.',
            'durasi_jam.required'  => 'Durasi jam wajib diisi.',
            'durasi_jam.integer'   => 'Durasi jam harus berupa bilangan bulat.',
            'durasi_jam.min'       => 'Durasi jam minimal 1 jam.',
        ];
    }
}