<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use App\Models\Layanan;
use App\Models\KategoriLayanan;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['press_on', 'Press On Polos', 'polos', 50000, 45, 'press-on-polos.png'],
            ['press_on', 'Press On Motif', 'motif', 75000, 60, 'press-on-motif.png'],
            ['press_on', 'Press On Custom', 'custom', 100000, 90, 'press-on-custom.png'],
            ['kuku_asli', 'Nail Art Polos', 'polos', 60000, 45, 'nail-art-polos.png'],
            ['kuku_asli', 'Nail Art Motif', 'motif', 85000, 60, 'nail-art-motif.png'],
            ['kuku_asli', 'Nail Art Custom', 'custom', 120000, 90, 'nail-art-custom.png'],
            ['manicure', 'Basic Manicure', null, 35000, 30, 'basic-manicure.png'],
            ['pedicure', 'Basic Pedicure', null, 45000, 30, 'basic-pedicure.png'],
            ['add_ons', 'Removal', null, 20000, 15, 'removal.png'],
            ['add_ons', 'Nail Repair', null, 15000, 15, 'nail-repair.png'],
            ['add_ons', 'Extra Accessories', null, 10000, 10, 'extra-accessories.png'],
            ['add_ons', 'Vitamin', null, 15000, 10, 'vitamin.png'],
        ];

        foreach ($data as $item) {
            $kategori = KategoriLayanan::where('kode_kategori', $item[0])
                ->firstOrFail();

            $layanan = Layanan::firstOrCreate(
                [
                    'kategori_id' => $kategori->id,
                    'nama_layanan' => $item[1],
                ],
                [
                    'model' => $item[2],
                    'harga' => $item[3],
                    'durasi' => $item[4],
                    'status_aktif' => true,
                ]
            );

            $path = 'layanan/demo/' . $item[5];

            // Jangan menimpa gambar yang sudah diunggah Admin.
            if (empty($layanan->gambar) ||
                ($layanan->gambar === $path && !Storage::disk('public')->exists($path))) {
                $sumber = public_path('images/layanan/' . $item[5]);
                $isi = file_get_contents($sumber);

                if ($isi === false || !Storage::disk('public')->put($path, $isi)) {
                    throw new \RuntimeException('Gagal menyiapkan gambar: ' . $item[5]);
                }

                $layanan->update(['gambar' => $path]);
            }
        }
    }
}
