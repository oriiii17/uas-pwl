<?php

namespace Database\Seeders;

use App\Models\Peralatan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Lab',
            'email' => 'admin@lab.test',
            'password' => Hash::make('password'),
            'peran' => 'admin',
        ]);

        User::create([
            'name' => 'Anggota Satu',
            'email' => 'anggota@lab.test',
            'password' => Hash::make('password'),
            'peran' => 'anggota',
        ]);

        User::create([
            'name' => 'Anggota Dua',
            'email' => 'anggota2@lab.test',
            'password' => Hash::make('password'),
            'peran' => 'anggota',
        ]);

        $alat = [
            ['LAB-001', 'Mikroskop Binokuler', 'Optik', 5, 'baik'],
            ['LAB-002', 'Multimeter Digital', 'Elektronik', 10, 'baik'],
            ['LAB-003', 'Osiloskop', 'Elektronik', 3, 'rusak_ringan'],
            ['LAB-004', 'Gelas Ukur 100 ml', 'Gelas', 20, 'baik'],
        ];

        foreach ($alat as [$kode, $nama, $kategori, $stok, $kondisi]) {
            Peralatan::create([
                'kode_alat' => $kode, 'nama_alat' => $nama,
                'kategori' => $kategori, 'stok' => $stok, 'kondisi' => $kondisi,
            ]);
        }
    }
}