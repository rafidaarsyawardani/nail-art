<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate([
            'nama_role' => 'admin'
        ]);

        Role::firstOrCreate([
            'nama_role' => 'customer'
        ]);

        Role::firstOrCreate([
            'nama_role' => 'nailist'
        ]);
    }
}
