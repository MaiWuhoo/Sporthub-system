<?php

namespace App\Http\Controllers;

use App\Models\SportEnthusiast;
use App\Models\SportOrganizer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    public function index()
    {
        // Retrieve users who are unverified and have the role "sport_organizer" or "sport_enthusiast"
        $unverifiedUsers = User::where('verify', 'N')
            ->whereIn('role', ['sport_organizer', 'sport_enthusiast'])
            ->with([
                'sportOrganizer' => function ($query) {
                    $query->select('user_id', 'company_name', 'company_phone', 'company_ssm');
                },
                'sportEnthusiast' => function ($query) {
                    $query->select('user_id', 'fullname', 'phone', 'date_birth');
                }
            ])
            ->get();

        $data = [
            'title' => 'User',
            'titlePage' => 'user',
            'username' => 'Managers',
            'unverifiedUsers' => $unverifiedUsers,
        ];

        return view('dashboard.manager.user', $data);
    }

    public function profile()
    {
        $user = Auth::user();
        $organizer = null;
        $enthusiast = null;
        
        if($user->role === 'sport_organizer'){
            $organizer = sportOrganizer::where('user_id', $user->id)->first();
        }elseif($user->role === 'sport_enthusiast'){
            $enthusiast = SportEnthusiast::where('user_id', $user->id)->first();
        }
        return view('dashboard/users/profile', [
            'organizer' => $organizer,
            'enthusiast' => $enthusiast,
        ]);
    }

    public function myProfile()
    {
        return view('dashboard/users/myprofile');
    }
    public function editPassword()
    {
        return view('dashboard/users/edit-password');
    }
    public function profileManager()
    {
        $data = [
            'title' => 'User',
            'titlePage' => 'user',
            'username' => 'Managers',
        ];
        return view('dashboard/manager/profile', $data);
    }
    public function editPasswordManager()
    {
        $data = [
            'title' => 'User',
            'titlePage' => 'user',
            'username' => 'Managers',
        ];
        return view('dashboard/manager/edit-password', $data);
    }

    public function verifyUser($user_id)
    {
        // Find the user based on the ID received from the parameter
        $user = User::findOrFail($user_id);

        // Check the role and fetch related data accordingly
        if ($user->role === 'sport_enthusiast') {
            $userDetail = SportEnthusiast::where('user_id', $user_id)->first();
        } elseif ($user->role === 'sport_organizer') {
            $userDetail = SportOrganizer::where('user_id', $user_id)->first();
        } else {
            return redirect()->back()->with('error', 'Unidentified Role');
        }

        $data = [
            'title' => 'User',
            'titlePage' => 'user',
            'username' => 'Managers',
        ];

        return view('dashboard.manager.verify-user', $data, compact('user', 'userDetail'));
    }

    public function updateVerificationStatus(Request $request, $userId)
    {
        $user = User::findOrFail($userId);

        if ($request->has('approve')) {
            $user->verify = 'V';
            Alert::success('Success', 'Verification has been accepted');
        } elseif ($request->has('reject')) {
            $user->verify = 'R';
            Alert::error('Rejected', 'Verification has been rejected');
        }

        $user->save();
        return redirect()->route('user');
    }
}
