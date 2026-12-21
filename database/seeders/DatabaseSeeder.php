<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Bidang Utama & Bidang Turunan Awal
        $utama = Bidang::create(['nama_bidang' => 'Bidang Utama (Penyedia Barang)', 'tipe' => 'utama']);
        $bidang1 = Bidang::create(['nama_bidang' => 'Bidang 1', 'tipe' => 'turunan']);
        $bidang2 = Bidang::create(['nama_bidang' => 'Bidang 2', 'tipe' => 'turunan']);
        Bidang::create(['nama_bidang' => 'Bidang 3', 'tipe' => 'turunan']);

        // Akun Superadmin
        User::create([
            'name' => 'Superadmin Utama',
            'email' => 'superadmin@app.com',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
            'bidang_id' => $utama->id,
        ]);

        // Contoh Akun Admin Bidang 1
        User::create([
            'name' => 'Admin Bidang 1',
            'email' => 'bidang1@app.com',
            'password' => Hash::make('password'),
            'role' => 'admin_bidang',
            'bidang_id' => $bidang1->id,
        ]);
    }
}
