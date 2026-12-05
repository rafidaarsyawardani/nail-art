<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Nailist;

class NailistSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Alicia', 'Nail Art Polos dan Motif'],
            ['Bella', 'Custom Nail Art'],
            ['Clara', 'Press On dan Nail Care'],
        ];

        foreach ($data as $item) {
            Nailist::firstOrCreate(
                [
                    'nama_nailist' => $item[0],
                ],
                [
                    'spesialisasi' => $item[1],
                    'status_aktif' => true,
                ]
            );
        }
    }
}
