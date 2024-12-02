<?php

namespace App\Providers\Traits;

use App\Models\CommunityManager;
use App\Models\SportEnthusiast;
use App\Models\SportOrganizer;
use Illuminate\Support\Facades\Auth;

trait HasProfileImage
{
    public string $profileImage;

    /**
     * Method untuk mengambil gambar profil pengguna berdasarkan peran mereka
     * 
     * @return void
     */
    public function setProfileImage()
    {
        if (!Auth::check()) {
            $this->profileImage = 'assets/img/user.png';
            return;
        }
        
        $user = Auth::user();
        $this->profileImage = 'assets/img/user.png'; // Default avatar

        if ($user) {
            if ($user->role === 'community_manager') {
                $manager = CommunityManager::where('user_id', $user->id)->first();
                $this->profileImage = $manager?->user?->avatar ?? $this->profileImage;
            } elseif ($user->role === 'sport_organizer') {
                $organizer = SportOrganizer::where('user_id', $user->id)->first();
                $this->profileImage = $organizer?->user?->avatar ?? $this->profileImage;
            } elseif ($user->role === 'sport_enthusiast') {
                $enthusiast = SportEnthusiast::where('user_id', $user->id)->first();
                $this->profileImage = $enthusiast?->user?->avatar ?? $this->profileImage;
            }
        }
    }
}
