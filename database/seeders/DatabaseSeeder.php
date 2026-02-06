<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\Petugas;
use App\Models\Kategori;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Data Kategori
        $kategoris = ['Sarana Kelompok', 'Prasarana Kelas', 'Kebersihan', 'Layanan IT'];
        foreach ($kategoris as $k) {
            Kategori::create(['nama_kategori' => $k]);
        }

        // 2. Seed Data Petugas (Admin & Staff)
        Petugas::create([
            'nama_petugas' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'telp' => '08123456789',
            'level' => 'admin',
        ]);

        Petugas::create([
            'nama_petugas' => 'Staff',
            'username' => 'petugas',
            'password' => Hash::make('password'),
            'telp' => '08987654321',
            'level' => 'petugas',
        ]);

        // 3. Seed Data Siswa (Contoh)
        Siswa::create([
            'nis' => '1234567890',
            'nama' => 'Bambang Pamungkas',
            'username' => 'bambang',
            'password' => Hash::make('password'),
            'kelas' => 'XII RPL 1',
            'telp' => '0855667788',
        ]);

        Siswa::create([
            'nis' => '0987654321',
            'nama' => 'Siti Aminah',
            'username' => 'siti',
            'password' => Hash::make('password'),
            'kelas' => 'XI RPL 2',
            'telp' => '0811223344',
        ]);
    }
}