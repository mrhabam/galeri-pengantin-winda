<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GaleriFoto extends Model
{
    use HasFactory;

    protected $table = 'galeri_foto';
    protected $primaryKey = 'id_galeri';

    protected $fillable = [
        'id_paket',
        'url_foto',
        'judul',
    ];

    public function paketFoto()
    {
        return $this->belongsTo(PaketFoto::class, 'id_paket', 'id_paket');
    }
}