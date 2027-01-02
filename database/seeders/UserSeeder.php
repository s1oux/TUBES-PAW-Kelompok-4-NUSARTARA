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
            'password' => 'busardabest123',
            'role' => User::ROLE_PEMILIK,
            'email_verified_at' => now(),
        ]);

        User::forceCreate([
            'name' => 'Tim Dapur',
            'email' => 'timdapur@catering.test',
            'password' => 'timdapursibuk456',
            'role' => User::ROLE_TIM_CATERING,
            'email_verified_at' => now(),
        ]);

        $pelanggan = User::forceCreate([
            'name' => 'Raina Yasmines',
            'email' => 'pelanggan@catering.test',
            'password' => 'rajakonsumen789',
            'role' => User::ROLE_PELANGGAN,
            'email_verified_at' => now(),
        ]);

        Pelanggan::create([
            'user_id' => $pelanggan->id,
            'nama' => 'Raina Yasmines',
            'no_hp' => '087865992401',
            'alamat' => 'Jl. Danau Sunter, Blok A No. 12, Jakarta Utara',
        ]);
    }
}
