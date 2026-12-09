<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Nailist;
use App\Models\User;

class NailistSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama_nailist' => 'Alicia',
                'spesialisasi' => 'Nail Art Polos dan Motif',
                'email' => 'alicia@nailart.test',
            ],
            [
                'nama_nailist' => 'Bella',
                'spesialisasi' => 'Custom Nail Art',
                'email' => 'bella@nailart.test',
            ],
            [
                'nama_nailist' => 'Clara',
                'spesialisasi' => 'Press On dan Nail Care',
                'email' => 'clara@nailart.test',
            ],
        ];

        DB::transaction(function () use ($data) {

            foreach ($data as $item) {

                // Mengambil akun Nailist dari tabel users
                $user = User::where('email', $item['email'])
                    ->firstOrFail();

                // Memeriksa apakah akun sudah terhubung
                $nailist = Nailist::where('user_id', $user->id)
                    ->first();

                if ($nailist) {
                    continue;
                }

                // Mengambil atau membuat data master Nailist
                $nailist = Nailist::firstOrCreate(
                    [
                        'nama_nailist' => $item['nama_nailist'],
                    ],
                    [
                        'spesialisasi' => $item['spesialisasi'],
                        'status_aktif' => true,
                    ]
                );

                // Mencegah akun Nailist lama tertimpa
                if ($nailist->user_id !== null) {
                    throw new \RuntimeException(
                        'Data Nailist sudah terhubung dengan akun lain.'
                    );
                }

                // Menghubungkan Nailist dengan akun login
                $nailist->user_id = $user->id;
                $nailist->save();
            }

        });
    }
}
