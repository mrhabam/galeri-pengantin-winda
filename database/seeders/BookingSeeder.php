<?php

namespace Database\Seeders;

use App\Models\Booking;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        Booking::create([
            'id_user' => 3,
            'id_paket' => 1,
            'id_lokasi' => 1,
            'tanggal_booking' => '2026-12-25',
            'jam_mulai' => '16:00',
            'status' => 'confirmed',
            'total_harga' => 3000000,
            'catatan' => 'Paket prewedding dengan tema pantai sunset',
        ]);

        Booking::create([
            'id_user' => 3,
            'id_paket' => 2,
            'id_lokasi' => 6,
            'tanggal_booking' => '2026-12-20',
            'jam_mulai' => '10:00',
            'status' => 'pending',
            'total_harga' => 2600000,
            'catatan' => 'Prewedding di Kebun Bunga Nita',
        ]);

        // Simulasi booking dari customer lain
        $customer2 = \App\Models\User::create([
            'nama_lengkap' => 'Budi Santoso',
            'email' => 'budi.santoso@email.test',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'no_hp' => '082345678901',
            'alamat' => 'Jl. Raya Ende, NTT',
            'role' => 'customer',
        ]);

        Booking::create([
            'id_user' => $customer2->id_user,
            'id_paket' => 3,
            'id_lokasi' => 5,
            'tanggal_booking' => '2026-12-28',
            'jam_mulai' => '08:00',
            'status' => 'confirmed',
            'total_harga' => 5000000,
            'catatan' => 'Pernikahan di Hotel Santika',
        ]);

        $customer3 = \App\Models\User::create([
            'nama_lengkap' => 'Siti Nurhaliza',
            'email' => 'siti.nurhaliza@email.test',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'no_hp' => '081456789012',
            'alamat' => 'Jl. Merpati, Ende, NTT',
            'role' => 'customer',
        ]);

        Booking::create([
            'id_user' => $customer3->id_user,
            'id_paket' => 4,
            'id_lokasi' => 3,
            'tanggal_booking' => '2027-01-15',
            'jam_mulai' => '10:00',
            'status' => 'pending',
            'total_harga' => 8000000,
            'catatan' => 'Paket Premium dengan drone dan cinematic video',
        ]);

        $customer4 = \App\Models\User::create([
            'nama_lengkap' => 'Ahmad Riyanto',
            'email' => 'ahmad.riyanto@email.test',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'no_hp' => '085567890123',
            'alamat' => 'Jl. Ahmad Yani, Ende, NTT',
            'role' => 'customer',
        ]);

        Booking::create([
            'id_user' => $customer4->id_user,
            'id_paket' => 5,
            'id_lokasi' => 2,
            'tanggal_booking' => '2026-12-22',
            'jam_mulai' => '14:00',
            'status' => 'completed',
            'total_harga' => 1750000,
            'catatan' => 'Acara lamaran di Taman Budaya Ende',
        ]);

        $customer5 = \App\Models\User::create([
            'nama_lengkap' => 'Dwi Cahyono',
            'email' => 'dwi.cahyono@email.test',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'no_hp' => '087678901234',
            'alamat' => 'Jl. Sudirman, Ende, NTT',
            'role' => 'customer',
        ]);

        Booking::create([
            'id_user' => $customer5->id_user,
            'id_paket' => 6,
            'id_lokasi' => 1,
            'tanggal_booking' => '2026-12-16',
            'jam_mulai' => '17:00',
            'status' => 'completed',
            'total_harga' => 1200000,
            'catatan' => 'Couple session santai di Pantai Topeng',
        ]);

        $customer6 = \App\Models\User::create([
            'nama_lengkap' => 'Eka Putri Wijaya',
            'email' => 'eka.putri@email.test',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'no_hp' => '088789012345',
            'alamat' => 'Jl. Gatot Subroto, Ende, NTT',
            'role' => 'customer',
        ]);

        Booking::create([
            'id_user' => $customer6->id_user,
            'id_paket' => 7,
            'id_lokasi' => 3,
            'tanggal_booking' => '2027-02-01',
            'jam_mulai' => '09:00',
            'status' => 'pending',
            'total_harga' => 4000000,
            'catatan' => 'Prewedding dengan busana adat Flores',
        ]);
    }
}
