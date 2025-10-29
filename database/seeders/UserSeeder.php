<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@mail.com',
            'password' => Hash::make('password'),
            'role' => 'administrator',
        ]);

        User::create([
            'name' => 'Kasir 1',
            'email' => 'kasir@mail.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);

        User::create([
            'name' => 'Waiter 1',
            'email' => 'waiter@mail.com',
            'password' => Hash::make('password'),
            'role' => 'waiter',
        ]);

        User::create([
            'name' => 'Owner Restoran',
            'email' => 'owner@mail.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);
    }
}
