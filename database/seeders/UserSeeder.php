<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // forceCreate dipakai karena 'role' tidak ada di $fillable
        User::forceCreate([
            'name' => 'Bu Sar',
            'email' => 'pemilik@catering.test',
            'password' => 'password',
            'role' => User::ROLE_PEMILIK,
            'email_verified_at' => now(),
        ]);

        User::forceCreate([
            'name' => 'Tim Dapur',
            'email' => 'tim@catering.test',
            'password' => 'password',
            'role' => User::ROLE_TIM_CATERING,
            'email_verified_at' => now(),
        ]);

        $pelanggan = User::forceCreate([
            'name' => 'Budi Santoso',
            'email' => 'pelanggan@catering.test',
            'password' => 'password',
            'role' => User::ROLE_PELANGGAN,
            'email_verified_at' => now(),
        ]);

        Pelanggan::create([
            'user_id' => $pelanggan->id,
            'nama' => 'Budi Santoso',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Margonda Raya No. 10, Depok',
        ]);
    }
}
