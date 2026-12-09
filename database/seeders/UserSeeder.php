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
        // Akun Admin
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

        // Akun Customer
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

        // Role Nailist
        $roleNailist = Role::where('nama_role', 'nailist')
            ->firstOrFail();

        // Akun Nailist Alicia
        $alicia = User::firstOrCreate(
            ['email' => 'alicia@nailart.test'],
            [
                'name' => 'Alicia',
                'password' => Hash::make('Alicia12345')
            ]
        );

        UserRole::updateOrCreate(
            ['user_id' => $alicia->id],
            ['role_id' => $roleNailist->id]
        );

        // Akun Nailist Bella
        $bella = User::firstOrCreate(
            ['email' => 'bella@nailart.test'],
            [
                'name' => 'Bella',
                'password' => Hash::make('Bella12345')
            ]
        );

        UserRole::updateOrCreate(
            ['user_id' => $bella->id],
            ['role_id' => $roleNailist->id]
        );

        // Akun Nailist Clara
        $clara = User::firstOrCreate(
            ['email' => 'clara@nailart.test'],
            [
                'name' => 'Clara',
                'password' => Hash::make('Clara12345')
            ]
        );

        UserRole::updateOrCreate(
            ['user_id' => $clara->id],
            ['role_id' => $roleNailist->id]
        );
    }
}
