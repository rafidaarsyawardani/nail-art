<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Nailist;
use App\Models\JadwalNailist;

class JadwalNailistSeeder extends Seeder
{
    public function run(): void
    {
        $nailist = Nailist::where(
            'status_aktif',
            true
        )->get();

        foreach ($nailist as $n) {

            for ($hari = 1; $hari <= 7; $hari++) {

                $tanggal = now()->addDays($hari);

                $slot = [
                    [9, 12],
                    [13, 16],
                ];

                foreach ($slot as $jam) {

                    $mulai = $tanggal->copy()
                        ->setTime($jam[0], 0);

                    $selesai = $tanggal->copy()
                        ->setTime($jam[1], 0);

                    $bentrok = JadwalNailist::where(
                        'nailist_id',
                        $n->id
                    )
                        ->where('mulai', '<', $selesai)
                        ->where('selesai', '>', $mulai)
                        ->exists();

                    if (!$bentrok) {
                        JadwalNailist::create([
                            'nailist_id' => $n->id,
                            'mulai' => $mulai,
                            'selesai' => $selesai,
                            'status' => 'tersedia',
                        ]);
                    }
                }
            }
        }
    }
}
