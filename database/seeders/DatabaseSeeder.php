<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            KategoriLayananSeeder::class,
            LayananSeeder::class,
            NailistSeeder::class,
            JadwalNailistSeeder::class,
        ]);
    }
}
