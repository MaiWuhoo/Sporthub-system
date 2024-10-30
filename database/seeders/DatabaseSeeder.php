<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $userData= [
            [
                'name' => 'Tuama Digital',
                'email' => 'tuamadigital24@gmail.com',
                'role' => 'admin',
                'password' => bcrypt('12345678'),
            ],
            [
                'name' => 'Jhon Doe',
                'email' => 'jhondoe2024@example.com',
                'role' => 'user',
                'password' => bcrypt('12345678'),
            ],
        ];
        foreach($userData as $user){
            User::create($user);
        }
    }
}
