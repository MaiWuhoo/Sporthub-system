<?php

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\CommunityManager;
use App\Models\SportEnthusiast;
use App\Models\SportOrganizer;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // User data array
        $users = [
            [
                'email' => 'sporthub2024@example.com',
                'password' => Hash::make('123'),
                'role' => 'community_manager',
                'avatar' => 'managers.jpg',
                'cover_profile' => 'no found',
                'verify' => 'V',
                'extra_data' => [
                    'phone' => '+0 12345678',
                    'organizer_name' => 'sport-hub',
                    'gender' => 'unknown',
                    'date_birth' => '0000-00-00',
                ],
            ],
            [
                'email' => 'enthusiast2024@example.com',
                'password' => Hash::make('123'),
                'role' => 'sport_enthusiast',
                'avatar' => 'enthusiast.jpg',
                'cover_profile' => 'no found',
                'verify' => 'V',
                'extra_data' => [
                    'fullname' => 'Enthusiast',
                    'phone' => '+0 12345678',
                    'date_birth' => '2000-10-10',
                    'gender' => 'male',
                    'preferred_sport' => 'anything',
                    'address' => 'street 21, Hanborgj, Kuala Lumpur',
                ],
            ],
            [
                'email' => 'organizer2024@example.com',
                'password' => Hash::make('123'),
                'role' => 'sport_organizer',
                'avatar' => 'organizer.jpg',
                'cover_profile' => 'no found',
                'verify' => 'V',
                'extra_data' => [
                    'company_name' => 'sport-hub',
                    'company_phone' => '+0 12345678',
                    'company_ssm' => '222222',
                    'company_logo' => 'no-logo',
                    'preferred_sport' => 'anything',
                ],
            ]
        ];

        // Loop through and create users with associated data
        foreach ($users as $userData) {
            // Create user
            $user = User::create([
                'email' => $userData['email'],
                'password' => $userData['password'],
                'role' => $userData['role'],
                'avatar' => $userData['avatar'],
                'cover_profile' => $userData['cover_profile'],
                'verify' => $userData['verify'],
            ]);

            // Add additional data to CommunityManager if the role is community_manager
            if ($userData['role'] === 'community_manager') {
                CommunityManager::create(array_merge(['user_id' => $user->id], $userData['extra_data']));
            }

            // Add additional data to SportOrganizer if the role is sport_organizer
            if ($userData['role'] === 'sport_organizer') {
                // Assuming there's a SportOrganizer model and table
                SportOrganizer::create(array_merge(['user_id' => $user->id], $userData['extra_data']));
            }

            if ($userData['role'] === 'sport_enthusiast') {
                // Assuming there's a SportOrganizer model and table
                SportEnthusiast::create(array_merge(['user_id' => $user->id], $userData['extra_data']));
            }
        }
    }
}
