<?php

namespace Database\Seeders;

use App\Models\Pembayaran;
use Illuminate\Database\Seeder;

class PembayaranSeeder extends Seeder
{
    public function run(): void
    {
        Pembayaran::create([
            'id_booking' => 1,
            'tanggal_pembayaran' => '2026-12-18',
            'metode_pembayaran' => 'Transfer Bank BRI',
            'bukti_pembayaran' => '/uploads/bukti_bayar/001.jpg',
            'jumlah_bayar' => 3000000,
            'status' => 'verified',
        ]);

        Pembayaran::create([
            'id_booking' => 2,
            'tanggal_pembayaran' => '2026-12-19',
            'metode_pembayaran' => 'Transfer Bank Mandiri',
            'bukti_pembayaran' => '/uploads/bukti_bayar/002.jpg',
            'jumlah_bayar' => 1300000,
            'status' => 'pending',
        ]);

        Pembayaran::create([
            'id_booking' => 3,
            'tanggal_pembayaran' => '2026-12-15',
            'metode_pembayaran' => 'Transfer Bank BCA',
            'bukti_pembayaran' => '/uploads/bukti_bayar/003.jpg',
            'jumlah_bayar' => 2500000,
            'status' => 'verified',
        ]);

        Pembayaran::create([
            'id_booking' => 3,
            'tanggal_pembayaran' => '2026-12-18',
            'metode_pembayaran' => 'Transfer Bank BRI',
            'bukti_pembayaran' => '/uploads/bukti_bayar/004.jpg',
            'jumlah_bayar' => 2500000,
            'status' => 'verified',
        ]);

        Pembayaran::create([
            'id_booking' => 4,
            'tanggal_pembayaran' => '2026-12-20',
            'metode_pembayaran' => 'Cash',
            'bukti_pembayaran' => null,
            'jumlah_bayar' => 4000000,
            'status' => 'pending',
        ]);

        Pembayaran::create([
            'id_booking' => 5,
            'tanggal_pembayaran' => '2026-12-14',
            'metode_pembayaran' => 'Transfer Bank Mandiri',
            'bukti_pembayaran' => '/uploads/bukti_bayar/005.jpg',
            'jumlah_bayar' => 1750000,
            'status' => 'verified',
        ]);

        Pembayaran::create([
            'id_booking' => 6,
            'tanggal_pembayaran' => '2026-12-13',
            'metode_pembayaran' => 'Transfer Bank BCA',
            'bukti_pembayaran' => '/uploads/bukti_bayar/006.jpg',
            'jumlah_bayar' => 1200000,
            'status' => 'verified',
        ]);

        Pembayaran::create([
            'id_booking' => 7,
            'tanggal_pembayaran' => '2026-12-21',
            'metode_pembayaran' => 'Transfer Bank BRI',
            'bukti_pembayaran' => null,
            'jumlah_bayar' => 2000000,
            'status' => 'pending',
        ]);
    }
}
