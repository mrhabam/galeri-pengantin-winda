<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePaketFotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $paketId = $this->route('paket_foto')?->id_paket ?? $this->route('paket_foto');

        return [
            'id_kategori' => ['required', 'integer', 'exists:kategori_paket,id_kategori'],
            'nama_paket'  => [
                'required',
                'string',
                'max:150',
                Rule::unique('paket_foto', 'nama_paket')->ignore($paketId, 'id_paket'),
            ],
            'harga'       => ['required', 'numeric', 'min:0'],
            'deskripsi'   => ['nullable', 'string'],
            'durasi_jam'  => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return (new StorePaketFotoRequest())->messages();
    }
}