<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan data roles tersedia terlebih dahulu
        $roles = [
            'admin' => 'Admin',
            'owner' => 'Owner',
            'customer' => 'Customer',
        ];

        $roleIds = [];

        foreach ($roles as $key => $roleName) {
            $existing = DB::table('roles')->where('nama_role', $roleName)->first();

            if ($existing) {
                $roleIds[$key] = $existing->role_id;
            } else {
                $roleIds[$key] = DB::table('roles')->insertGetId([
                    'nama_role' => $roleName,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Insert akun Ibu Winda sesuai kolom tabel users
        $adminRoleId = $roleIds['admin'] ?? reset($roleIds);

        DB::table('users')->updateOrInsert(
            ['email' => 'admin@galeriwinda.test'],
            [
                'nama' => 'Ibu Winda (Owner)',
                'password_hash' => Hash::make('password123'),
                'no_telepon' => '081234567890',
                'role_id' => $adminRoleId,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Panggil seeder data gaun
        $this->call([
            DressSeeder::class,
        ]);
    }
}