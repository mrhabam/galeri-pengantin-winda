<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            KategoriPaketSeeder::class,
            LokasiFotoSeeder::class,
            PaketFotoSeeder::class,
        ]);
        
        User::create([
            'nama_lengkap' => 'Ibu Winda (Owner)',
            'email' => 'admin@galeriwinda.test',
            'password' => Hash::make('password123'),
            'no_hp' => '081234567890',
            'alamat' => 'Galeri Pengantin Winda',
            'role' => 'admin',
        ]);

        User::create([
            'nama_lengkap' => 'Staff Galeri Winda',
            'email' => 'staff@galeriwinda.test',
            'password' => Hash::make('password123'),
            'no_hp' => '081234567891',
            'alamat' => 'Galeri Pengantin Winda',
            'role' => 'staff',
        ]);

        User::create([
            'nama_lengkap' => 'Calon Pengantin Uji',
            'email' => 'customer@galeriwinda.test',
            'password' => Hash::make('password123'),
            'no_hp' => '081234567892',
            'alamat' => 'Ende, NTT',
            'role' => 'customer',
        ]);
        
        $this->call([
            GaleriFotoSeeder::class,
            BookingSeeder::class,
            PembayaranSeeder::class,
            TestimoniSeeder::class,
        ]);
    }
}