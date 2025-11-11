<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Barang;
use App\Models\Jenis;
use App\Models\Supplier;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan ada jenis dan supplier terlebih dahulu
        $jenis1 = Jenis::firstOrCreate(['nama' => 'Minuman']);
        $jenis2 = Jenis::firstOrCreate(['nama' => 'Makanan']);
        $supplier1 = Supplier::firstOrCreate(['nama' => 'PT. Kopi Nusantara']);
        $supplier2 = Supplier::firstOrCreate(['nama' => 'CV. Makanan Sehat']);

        // Gunakan firstOrCreate untuk menghindari duplikasi
        Barang::firstOrCreate(
            ['kode' => 'BRG001'],
            [
                'nama' => 'Kopi Hitam',
                'jenis_id' => $jenis1->id,
                'supplier_id' => $supplier1->id,
                'harga' => 15000,
                'stok' => 50,
                'deskripsi' => 'Kopi hitam premium tanpa gula',
            ]
        );

        Barang::firstOrCreate(
            ['kode' => 'BRG002'],
            [
                'nama' => 'Nasi Goreng',
                'jenis_id' => $jenis2->id,
                'supplier_id' => $supplier2->id,
                'harga' => 25000,
                'stok' => 30,
                'deskripsi' => 'Nasi goreng spesial dengan telur dan ayam',
            ]
        );

        Barang::firstOrCreate(
            ['kode' => 'BRG003'],
            [
                'nama' => 'Teh Manis',
                'jenis_id' => $jenis1->id,
                'supplier_id' => $supplier1->id,
                'harga' => 10000,
                'stok' => 75,
                'deskripsi' => 'Teh manis dingin segar',
            ]
        );
    } 
}
