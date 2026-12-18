<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Owner / Kasir (Admin)
        User::create([
            'name' => 'Bapak Eva (Abdullah Khoi Roni)',
            'email' => 'admin@mitramotor.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // 2. Akun 4 Mekanik (Staff)
        for ($i = 1; $i <= 4; $i++) {
            User::create([
                'name' => "Mekanik $i",
                'email' => "mekanik$i@mitramotor.com",
                'password' => Hash::make('password123'),
                'role' => 'staff',
            ]);
        }

        // 3. Kategori Suku Cadang
        $oli = Category::create(['nama_kategori' => 'Oli & Pelumas', 'deskripsi' => 'Oli mesin dan pelumas motor']);
        $rem = Category::create(['nama_kategori' => 'Sistem Pengereman', 'deskripsi' => 'Kampas rem dan piringan cakram']);
        $ban = Category::create(['nama_kategori' => 'Ban & Velg', 'deskripsi' => 'Ban luar, ban dalam, dan velg racing']);
        $kaki = Category::create(['nama_kategori' => 'Kaki-kaki & Suspensi', 'deskripsi' => 'Bearing, karet tromol, dan shockbreaker']);
        $aksesoris = Category::create(['nama_kategori' => 'Perlengkapan & Kelistrikan', 'deskripsi' => 'Holder, busi, dan kelengkapan stang']);

        // 4. Data Nyata Sparepart Toko Mitra Motor (12 Item)
        $spareparts = [
            ['category_id' => $rem->id, 'kode' => 'SP-001', 'nama' => 'Kampas Rem Belakang', 'merek' => 'Federal', 'tipe_motor' => 'Mio - Jupiter MX', 'satuan' => 'Set', 'harga' => 60000, 'stok' => 15],
            ['category_id' => $kaki->id, 'kode' => 'SP-002', 'nama' => 'Bearing Roda', 'merek' => 'SKR', 'tipe_motor' => 'All', 'satuan' => 'Pcs', 'harga' => 20000, 'stok' => 30],
            ['category_id' => $kaki->id, 'kode' => 'SP-003', 'nama' => 'Karet Tromol', 'merek' => 'Federal', 'tipe_motor' => 'Yamaha - Honda', 'satuan' => 'Set', 'harga' => 35000, 'stok' => 20],
            ['category_id' => $ban->id, 'kode' => 'SP-004', 'nama' => 'Ban Luar Motor', 'merek' => 'ERC', 'tipe_motor' => 'All', 'satuan' => 'Pcs', 'harga' => 250000, 'stok' => 10],
            ['category_id' => $ban->id, 'kode' => 'SP-005', 'nama' => 'Ban Dalam Motor', 'merek' => 'ERC', 'tipe_motor' => 'All', 'satuan' => 'Pcs', 'harga' => 55000, 'stok' => 25],
            ['category_id' => $oli->id, 'kode' => 'SP-006', 'nama' => 'Oli Mesin Prima XP', 'merek' => 'Pertamina', 'tipe_motor' => 'All', 'satuan' => 'Botol', 'harga' => 65000, 'stok' => 40],
            ['category_id' => $rem->id, 'kode' => 'SP-007', 'nama' => 'Piringan Cakram Depan', 'merek' => 'Kawa', 'tipe_motor' => 'All', 'satuan' => 'Pcs', 'harga' => 150000, 'stok' => 8],
            ['category_id' => $ban->id, 'kode' => 'SP-008', 'nama' => 'Velg Racing Motor', 'merek' => 'CMG', 'tipe_motor' => 'All', 'satuan' => 'Set', 'harga' => 1250000, 'stok' => 4],
            ['category_id' => $kaki->id, 'kode' => 'SP-009', 'nama' => 'Shock Belakang', 'merek' => 'Ride It', 'tipe_motor' => 'All', 'satuan' => 'Set', 'harga' => 250000, 'stok' => 6],
            ['category_id' => $aksesoris->id, 'kode' => 'SP-010', 'nama' => 'Holder Saklar Stang', 'merek' => 'Kawa', 'tipe_motor' => 'All', 'satuan' => 'Pcs', 'harga' => 75000, 'stok' => 12],
            ['category_id' => $aksesoris->id, 'kode' => 'SP-011', 'nama' => 'Busi Standar Motor', 'merek' => 'NGK', 'tipe_motor' => 'All', 'satuan' => 'Pcs', 'harga' => 25000, 'stok' => 35],
            ['category_id' => $oli->id, 'kode' => 'SP-012', 'nama' => 'Oli Gardan Matic', 'merek' => 'Federal', 'tipe_motor' => 'Mio - Vario - Beat', 'satuan' => 'Botol', 'harga' => 20000, 'stok' => 28],
        ];

        foreach ($spareparts as $item) {
            Sparepart::create($item);
        }
    }
}
