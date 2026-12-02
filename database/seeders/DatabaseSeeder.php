<?php

namespace Database\Seeders;

use App\Models\KitchenUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        KitchenUser::updateOrCreate(
            ['email' => 'admin@kitchensynch.id'],
            [
                'nama' => 'Chef Kitchen Synch',
                'tanggal_lahir' => '15 Mei 2002',
                'jenis_kelamin' => 'Pria',
                'nomor_hp' => '081234567890',
                'alamat' => 'Jl. Sudirman No. 10, Bengkalis - Riau',
                'password' => Hash::make('kitchen123'),
                'gambar' => 'chef_admin.png',
            ]
        );

        KitchenUser::updateOrCreate(
            ['email' => 'raka@kitchensynch.id'],
            [
                'nama' => 'Raka Pratama',
                'tanggal_lahir' => '22 Agustus 2003',
                'jenis_kelamin' => 'Pria',
                'nomor_hp' => '085274472585',
                'alamat' => 'Jl. Ahmad Yani No. 24, Bengkalis - Riau',
                'password' => Hash::make('kitchen123'),
                'gambar' => 'kasir_demo.png',
            ]
        );
    }
}
