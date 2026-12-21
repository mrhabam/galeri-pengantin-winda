<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketFoto extends Model
{
    use HasFactory;

    protected $table = 'paket_foto';
    protected $primaryKey = 'id_paket';

    protected $fillable = [
        'id_kategori',
        'nama_paket',
        'harga',
        'deskripsi',
        'durasi_jam',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriPaket::class, 'id_kategori', 'id_kategori');
    }

    public function galeriFotos()
    {
        return $this->hasMany(GaleriFoto::class, 'id_paket', 'id_paket');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'id_paket', 'id_paket');
    }
}