<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::where('email', 'like', '%@example.com')->delete();

        User::create([
            'name'      => 'Admin User',
            'email'     => 'admin@example.com',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'phone'     => '+91-9876543210',
            'location'  => 'Chandigarh, Punjab',
            'is_active' => true,
        ]);

        $farmers = [
            ['name' => 'Rajinder Singh',   'email' => 'farmer1@example.com', 'location' => 'Ludhiana, Punjab'],
            ['name' => 'Harpreet Kaur',    'email' => 'farmer2@example.com', 'location' => 'Amritsar, Punjab'],
            ['name' => 'Suresh Kumar',     'email' => 'farmer3@example.com', 'location' => 'Karnal, Haryana'],
            ['name' => 'Meena Devi',       'email' => 'farmer4@example.com', 'location' => 'Agra, Uttar Pradesh'],
            ['name' => 'Vikram Yadav',     'email' => 'farmer5@example.com', 'location' => 'Lucknow, Uttar Pradesh'],
        ];

        foreach ($farmers as $farmer) {
            User::create([
                'name'      => $farmer['name'],
                'email'     => $farmer['email'],
                'password'  => Hash::make('password'),
                'role'      => 'farmer',
                'phone'     => '+91-98765' . rand(10000, 99999),
                'location'  => $farmer['location'],
                'is_active' => true,
            ]);
        }
    }
}
