<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\MutasiStok;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            ['name' => 'Administrator', 'password' => Hash::make('admin123')]
        );

        $catalog = [
            ['BRG-001', 'Beras Setra Ramos', 'Beras', 'Kg', '48', '10', '14000', '16000'],
            ['BRG-002', 'Minyak Goreng Kita', 'Minyak', 'Liter', '24', '6', '16000', '18000'],
            ['BRG-003', 'Gula Pasir Putih', 'Gula', 'Kg', '18', '5', '14500', '17000'],
            ['BRG-004', 'Tepung Terigu', 'Tepung', 'Kg', '12', '4', '11000', '13000'],
        ];

        foreach ($catalog as [$kode, $nama, $kategori, $satuan, $stok, $minimum, $beli, $jual]) {
            $barang = Barang::firstOrCreate(
                ['kode' => $kode],
                [
                    'nama' => $nama,
                    'kategori' => $kategori,
                    'satuan' => $satuan,
                    'stok' => $stok,
                    'stok_minimum' => $minimum,
                    'harga_beli' => $beli,
                    'harga_jual' => $jual,
                ]
            );

            if ($barang->wasRecentlyCreated) {
                MutasiStok::create([
                    'barang_id' => $barang->id,
                    'jenis' => 'masuk',
                    'jumlah' => $stok,
                    'tanggal' => today(),
                    'catatan' => 'Stok awal',
                ]);
            }
        }
    }
}
