<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@panhead.com',
            'password' => Hash::make('admin1234'),
            'role' => 'admin',
            'is_active' => 1,
        ]);

        User::create([
            'name' => 'Manager Panhead',
            'username' => 'manager',
            'email' => 'manager@panhead.com',
            'password' => Hash::make('manager1234'),
            'role' => 'manager',
            'is_active' => 1,
        ]);
    }
}
