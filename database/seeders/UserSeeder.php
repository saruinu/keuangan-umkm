<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            [
                'email' => 'owner@gmail.com',
            ],
            [
                'name' => 'Owner',
                'password' => Hash::make('password'),
            ]
        );

        $user->assignRole('owner');
    }
}
