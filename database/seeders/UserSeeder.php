<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Admin Kullanıcısı',
            'email' => 'admin@eticaret.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        \App\Models\User::create([
            'name' => 'Demo Müşteri',
            'email' => 'musteri@eticaret.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);
    }
}
