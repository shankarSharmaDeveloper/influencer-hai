<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
       $users = [
        [
            'name' => 'Influencers Admin',
            'email' => 'Influencers@gmail.com',
            'role' => 'admin',
            'password' => Hash::make('rg@12345'),
            'email_verified_at' => now(),
        ],
        [
            'name' => 'Sub Admin',
            'email' => 'subadmin@gmail.com',
            'role' => 'subadmin',
            'password' => Hash::make('rg@123456'),
            'email_verified_at' => now(),
        ],
    ];

    foreach ($users as $user) {
        User::firstOrCreate(
            ['email' => $user['email']], // unique check
            $user
        );
    }
    }
}
