<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVisitorLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'visitor_name'  => ['required', 'string', 'max:120'],
            'origin_city'   => ['required', 'string', 'max:100'],
            'visit_date'    => ['required', 'date'],
            'visitor_count' => ['required', 'integer', 'min:1', 'max:500'],
            'purpose'       => ['required', 'string', 'max:255'],
            'notes'         => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'visitor_name.required'  => 'Nama pengunjung atau koordinator rombongan wajib diisi.',
            'visitor_name.max'       => 'Nama pengunjung maksimal 120 karakter.',
            'origin_city.required'   => 'Asal kota atau kabupaten wajib diisi.',
            'origin_city.max'        => 'Asal kota maksimal 100 karakter.',
            'visit_date.required'    => 'Tanggal kunjungan wajib diisi.',
            'visit_date.date'        => 'Format tanggal kunjungan tidak valid.',
            'visitor_count.required' => 'Jumlah pengunjung wajib diisi.',
            'visitor_count.integer'  => 'Jumlah pengunjung harus berupa angka.',
            'visitor_count.min'      => 'Jumlah pengunjung minimal 1 orang.',
            'visitor_count.max'      => 'Jumlah pengunjung maksimal 500 orang per entri.',
            'purpose.required'       => 'Tujuan kunjungan wajib diisi.',
            'purpose.max'            => 'Tujuan kunjungan maksimal 255 karakter.',
            'notes.max'              => 'Catatan tambahan maksimal 500 karakter.',
        ];
    }
}