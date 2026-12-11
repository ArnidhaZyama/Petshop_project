<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'owner@petshop.com'],
            [
                'name' => 'Owner Petshop',
                'password' => Hash::make('OwnerPetshop123!'),
                'role' => 'owner',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kurir@petshop.com'],
            [
                'name' => 'Kurir Petshop',
                'password' => Hash::make('KurirPetshop123!'),
                'role' => 'courier',
            ]
        );
    }
}