<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Member;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        Member::create([
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
            'password' => Hash::make('password'),
            'alamat' => 'Cikarang, Bekasi',
            'no_hp' => '081234567890',
        ]);

        Member::create([
            'name' => 'Siti Rahma',
            'email' => 'siti@example.com',
            'password' => Hash::make('password'),
            'alamat' => 'Tambun, Bekasi',
            'no_hp' => '081234567891',
        ]);

        Member::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => Hash::make('password'),
            'alamat' => 'Cibitung, Bekasi',
            'no_hp' => '081234567892',
        ]);
    }
}
