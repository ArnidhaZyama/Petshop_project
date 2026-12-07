<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Membuat akun administrator Petshop.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@petshop.com'],
            [
                'name' => 'Admin Petshop',
                'password' => Hash::make('AdminPetshop123!'),
                'role' => 'admin',
            ]
        );
    }
}