<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produks';
    protected $primaryKey = 'produk_id';

    protected $fillable = [
        'nama_produk',
        'kategori_id',
        'deskripsi',
        'harga_sewa',
        'stok',
        'foto',
        'status_produk',
    ];

    protected $casts = [
        'harga_sewa' => 'decimal:2',
        'stok' => 'integer',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_id', 'kategori_id');
    }

    public function detailBookings(): HasMany
    {
        return $this->hasMany(DetailBooking::class, 'produk_id', 'produk_id');
    }
}