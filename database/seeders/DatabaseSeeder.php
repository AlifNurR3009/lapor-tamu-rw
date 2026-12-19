<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Ketua RW 05 (Admin)',
            'email' => 'admin@laportamu.id',
            'password' => Hash::make('password123'),
            'phone_number' => '081200000001',
            'house_unit_no' => 'Kantor Sekretariat RW 05',
            'role' => 'Admin',
        ]);

        User::create([
            'name' => 'Alif Nur Rachman',
            'email' => 'resident@neighborhood.com',
            'password' => Hash::make('password123'),
            'phone_number' => '081200000002',
            'house_unit_no' => 'Block B-12',
            'role' => 'Resident',
        ]);

        User::create([
            'name' => 'Petugas Pos Gerbang Utama',
            'email' => 'security@laportamu.id',
            'password' => Hash::make('password123'),
            'phone_number' => '081200000003',
            'house_unit_no' => 'Pos Satpam Gerbang Utama',
            'role' => 'Security',
        ]);
    }
}