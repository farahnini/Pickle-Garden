<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@picklegarden.my'],
            [
                'name' => 'Pickle Garden Super Admin',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@picklegarden.my'],
            [
                'name' => 'PJ Front Desk Staff',
                'password' => Hash::make('password'),
                'role' => 'staff',
            ]
        );
    }
}
