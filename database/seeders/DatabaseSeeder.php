<?php

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\CommunityManager;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'email' => 'sporthub2024@example.com',
            'phone' => '+0 12345678',
            'organizer_name' => 'sport-hub',
            'gender' => 'unknown',
            'date_birth' => '0000-00-00',
            'role' => 'community_manager',
            'avatar' => 'managers.jpg',
            'cover_profile' => 'no found',
            'password' => Hash::make('123'),
        ];

        // Data untuk tabel users
        $data_user = [
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['role'],
            'avatar' => $data['avatar'],
            'cover_profile' => $data['cover_profile'],
            'cover_profile' => $data['cover_profile'],
            'verify' => 'V'
        ];

        // Simpan data ke tabel users
        $user = User::create($data_user);

        // Data untuk tabel community_managers
        $data_community_manager = [
            'user_id' => $user->id,  // Hubungkan dengan ID user
            'phone' => $data['phone'],
            'organizer_name' => $data['organizer_name'],
            'gender' => $data['gender'],
            'date_birth' => $data['date_birth'],
        ];

        // Simpan data ke tabel community_managers
        CommunityManager::create($data_community_manager);
    }
}
