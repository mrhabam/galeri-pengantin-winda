<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LokasiFoto extends Model
{
    use HasFactory;

    protected $table = 'lokasi_foto';
    protected $primaryKey = 'id_lokasi';

    protected $fillable = [
        'nama_lokasi',
        'alamat',
        'harga_lokasi',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'id_lokasi', 'id_lokasi');
    }
}