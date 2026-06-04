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
            ['email' => 'admin@indiaagainsthunger.org'],
            [
                'name' => 'Admin',
                'phone' => '0000000000',
                'role' => 'admin',
                'status' => 'active',
                'password' => Hash::make('password'),
            ]
        );
    }
}
