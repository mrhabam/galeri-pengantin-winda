<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailBooking extends Model
{
    use HasFactory;

    protected $table = 'detail_bookings';
    protected $primaryKey = 'detail_id';

    protected $fillable = [
        'booking_id',
        'produk_id',
        'jumlah',
        'harga_saat_pesan',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'harga_saat_pesan' => 'decimal:2',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id', 'booking_id');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'produk_id');
    }
}