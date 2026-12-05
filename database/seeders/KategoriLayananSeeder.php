<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriLayanan;

class KategoriLayananSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['press_on', 'Press On'],
            ['kuku_asli', 'Kuku Asli'],
            ['manicure', 'Manicure'],
            ['pedicure', 'Pedicure'],
            ['add_ons', 'Add-ons'],
        ];

        foreach ($data as $item) {
            KategoriLayanan::firstOrCreate(
                [
                    'kode_kategori' => $item[0],
                ],
                [
                    'nama_kategori' => $item[1],
                ]
            );
        }
    }
}
