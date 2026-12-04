<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\UserRole;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@nailart.test'],
            [
                'name' => 'Admin Nail Art',
                'password' => Hash::make('Admin12345')
            ]
        );

        $roleAdmin = Role::where('nama_role', 'admin')
            ->firstOrFail();

        UserRole::updateOrCreate(
            ['user_id' => $admin->id],
            ['role_id' => $roleAdmin->id]
        );

        $customer = User::firstOrCreate(
            ['email' => 'customer@nailart.test'],
            [
                'name' => 'Customer Nail Art',
                'password' => Hash::make('Customer12345')
            ]
        );

        $roleCustomer = Role::where('nama_role', 'customer')
            ->firstOrFail();

        UserRole::updateOrCreate(
            ['user_id' => $customer->id],
            ['role_id' => $roleCustomer->id]
        );
    }
}
