<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'booking';
    protected $primaryKey = 'id_booking';

    protected $fillable = [
        'id_user',
        'id_paket',
        'id_lokasi',
        'tanggal_booking',
        'jam_mulai',
        'status',
        'total_harga',
        'catatan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function paketFoto()
    {
        return $this->belongsTo(PaketFoto::class, 'id_paket', 'id_paket');
    }

    public function lokasiFoto()
    {
        return $this->belongsTo(LokasiFoto::class, 'id_lokasi', 'id_lokasi');
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class, 'id_booking', 'id_booking');
    }

    public function testimonis()
    {
        return $this->hasMany(Testimoni::class, 'id_booking', 'id_booking');
    }
}