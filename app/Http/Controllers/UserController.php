<?php

namespace App\Http\Controllers;

use App\Models\CommunityManager;
use App\Models\SportEnthusiast;
use App\Models\SportOrganizer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // Retrieve the keyword and filter input
        $keyword = $request->input('keyword');
        $filter = $request->input('filter');

        // Base query: only fetch users that have not been verified
        $query = User::where('verify', 'N')
            ->with([
                'sportOrganizer' => function ($query) {
                    $query->select('user_id', 'company_name', 'company_phone', 'company_ssm');
                },
                'sportEnthusiast' => function ($query) {
                    $query->select('user_id', 'fullname', 'phone', 'date_birth');
                }
            ]);

        // Add filter based on role if required
        if ($filter && $filter !== 'all') {
            $role = $filter === 'sport_organizer' ? 'sport_organizer' : 'sport_enthusiast';
            $query->where('role', $role);
        } else {
            // If filter is "all role," only fetch two valid roles
            $query->whereIn('role', ['sport_organizer', 'sport_enthusiast']);
        }

        // If a keyword is provided, add search conditions
        if ($keyword) {
            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('email', 'LIKE', "%$keyword%")
                    ->orWhereHas('sportOrganizer', function ($q) use ($keyword) {
                        $q->where('company_name', 'LIKE', "%$keyword%");
                    })
                    ->orWhereHas('sportEnthusiast', function ($q) use ($keyword) {
                        $q->where('fullname', 'LIKE', "%$keyword%");
                    });
            });
        }

        // Paginate the results
        $unverifiedUsers = $query->paginate(10)->appends($request->query());

        // Send an error message if no results are found
        $message = null;
        if ($unverifiedUsers->isEmpty()) {
            $message = 'No users found for the applied filters or search term.';
        }

        $data = [
            'title' => 'User',
            'titlePage' => 'user',
            'username' => 'Managers',
            'unverifiedUsers' => $unverifiedUsers,
            'message' => $message,
        ];

        return view('dashboard.manager.user', $data);
    }


    public function profile()
    {
        $user = Auth::user();
        $organizer = null;
        $enthusiast = null;

        if ($user->role === 'sport_organizer') {
            $organizer = sportOrganizer::where('user_id', $user->id)->first();
        } elseif ($user->role === 'sport_enthusiast') {
            $enthusiast = SportEnthusiast::where('user_id', $user->id)->first();
        }
        return view('dashboard.users.profile', [
            'title' => 'Profile',
            'organizer' => $organizer,
            'enthusiast' => $enthusiast,
        ]);
    }

    public function myProfile()
    {
        $user = Auth::user();
        $organizer = null;
        $enthusiast = null;

        if ($user->role === 'sport_organizer') {
            $organizer = sportOrganizer::where('user_id', $user->id)->first();
        } elseif ($user->role === 'sport_enthusiast') {
            $enthusiast = SportEnthusiast::where('user_id', $user->id)->first();
            $date = Carbon::createFromFormat('Y-m-d', $enthusiast->date_birth);
            $enthusiast->year = $date->format('Y');
            $enthusiast->month = $date->format('m');
            $enthusiast->day = $date->format('d');
        }
        return view('dashboard.users.myprofile', [
            'title' => 'Profile',
            'organizer' => $organizer,
            'enthusiast' => $enthusiast,
        ]);
    }

    public function editPassword()
    {
        $user = Auth::user();
        $organizer = null;
        $enthusiast = null;

        if ($user->role === 'sport_organizer') {
            $organizer = sportOrganizer::where('user_id', $user->id)->first();
        } elseif ($user->role === 'sport_enthusiast') {
            $enthusiast = SportEnthusiast::where('user_id', $user->id)->first();
        }
        return view('dashboard.users.edit-password', [
            'title' => 'Change Password',
            'enthusiast' => $enthusiast,
            'organizer' => $organizer,
        ]);
    }

    public function updatePassword(Request $request, $id)
    {
        // Validate input
        $request->validate([
            'password' => 'required|string|min:8|confirmed', // Confirm password
        ]);

        // Retrieve the user by ID
        $user = User::findOrFail($id);

        // Check if the new password is the same as the old password
        if (Hash::check($request->password, $user->password)) {
            return redirect()->back()->withErrors(['password' => 'The new password must not be the same as the old password.']);
        }

        // Hash and save the new password
        $user->password = Hash::make($request->password);
        $user->save();

        // Redirect or provide a response after the update
        Alert::success('success', 'Password updated successfully!');
        if ($user->role === 'community_manager') {
            return redirect()->route('dashboard');
        }
        return redirect()->route('dashboard-user-profile');
    }


    public function saveProfileOrganizer(Request $request, $id)
    {
        // dd($request->all());
        // Validate the data
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|nullable|string|max:15',
            'preferred_sport' => 'required|nullable|string',
            'address' => 'required|nullable|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate nullable for the avatar
            'cover_profile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate nullable for cover_profile
        ]);

        // Fetch the user's data based on the ID
        $user = User::findOrFail($id);

        // Saving the email
        $user->email = $request->email;
        // dd('tes');
        // Checking whether the avatar's file have being uploaded or not
        if ($request->hasFile('avatar')) {
            // If yes, save the new image
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        } else {
            // If no, just use the old image
            $user->avatar = $user->avatar ?? null;
        }

        // Checking whether cover_profile's file have being uploaded or not
        if ($request->hasFile('cover_profile')) {
            // If yes, save the new image
            $user->cover_profile = $request->file('cover_profile')->store('cover_profiles', 'public');
        } else {
            // If no, just use the old image
            $user->cover_profile = $user->cover_profile ?? null;
        }

        //  Save the changes made in the table user
        $user->save();

        // Update or making new entry in the sport_enthusiasts's table
        SportOrganizer::updateOrCreate(
            ['user_id' => $id],
            [
                'company_name' => $request->fullname,
                'preferred_sport' => $request->preferred_sport,
                'company_phone' => $request->phone, // Make sure phone has been update
                'company_address' => $request->address, // Make sure address has been update
            ]
        );

        // Redirect or give response after the new update
        Alert::success('success', 'Profile updated successfully!');
        return redirect()->route('dashboard-user-profile');
    }

    public function saveProfileEnthusiast(Request $request, $id)
    {
        // dd($request->all());
        // Validate the data
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|nullable|string|max:15',
            'address' => 'required|nullable|string|max:255',
            'gender' => 'required|in:male,female',
            'day' => 'required|numeric|between:1,31',
            'month' => 'required|numeric|between:1,12',
            'year' => 'required|numeric|between:1970,' . date('Y'),
            'preferred_sport' => 'required|nullable|string',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate nullable for the avatar
            'cover_profile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate nullable for the cover_profile
        ]);

        $date_birth = $request->year . '-' . str_pad($request->month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($request->day, 2, '0', STR_PAD_LEFT);

        // Fetch the user's data based on the ID
        $user = User::findOrFail($id);

        // Saving the email
        $user->email = $request->email;
        // dd('tes');
        // Checking whether the avatar's file have being uploaded or not
        if ($request->hasFile('avatar')) {
            // If yes, save the new image
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        } else {
            // If no, just use the old image
            $user->avatar = $user->avatar ?? null;
        }

        // Checking whether cover_profile's file have being uploaded or not
        if ($request->hasFile('cover_profile')) {
            // If yes, save the new image
            $user->cover_profile = $request->file('cover_profile')->store('cover_profiles', 'public');
        } else {
            // If no, just use the old image
            $user->cover_profile = $user->cover_profile ?? null;
        }

        // Save the changes made in the table user
        $user->save();

        // Update or making new entry in the sport_enthusiasts's table
        SportEnthusiast::updateOrCreate(
            ['user_id' => $id],
            [
                'fullname' => $request->fullname,
                'preferred_sport' => $request->preferred_sport,
                'address' => $request->address,
                'date_birth' => $date_birth,
                'gender' => $request->gender,
                'phone' => $request->phone,
            ]
        );

        // Redirect or give response after the new update
        Alert::success('success', 'Profile updated successfully!');
        return redirect()->route('dashboard-user-profile');
    }


    public function profileManager()
    {
        $user = Auth::user();

        if (!$user->role === 'community_manager') {
            return redirect()->route('logout')->withErrors('You are not community manager, please get out!');
        }

        $manager = CommunityManager::where('user_id', $user->id)->first();
        $date = Carbon::createFromFormat('Y-m-d', $manager->date_birth);
        $manager->year = $date->format('Y');
        $manager->month = $date->format('m');
        $manager->day = $date->format('d');

        $data = [
            'title' => 'Manager Profile',
            'titlePage' => 'user',
            'username' => 'Managers',
            'manager' => $manager,
        ];
        return view('dashboard.manager.profile', $data);
    }

    public function saveProfileManager(Request $request, $id)
    {
        // Validation 
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|nullable|string|max:15',
            'gender' => 'required|in:male,female',
            'day' => 'required|numeric|between:1,31',
            'month' => 'required|numeric|between:1,12',
            'year' => 'required|numeric|between:1970,' . date('Y'),
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cover_profile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $date_birth = $request->year . '-' . str_pad($request->month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($request->day, 2, '0', STR_PAD_LEFT);

        $user = User::findOrFail($id);
        $user->email = $request->email;

        // Checking whether the avatar's file have being uploaded or not
        if ($request->hasFile('avatar')) {
            // If yes, save the new image
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        } else {
            // If no, just use the old image
            $user->avatar = $user->avatar ?? null;
        }

        // Checking whether cover_profile's file have being uploaded or not
        if ($request->hasFile('cover_profile')) {
            // If yes, save the new image
            $user->cover_profile = $request->file('cover_profile')->store('cover_profiles', 'public');
        } else {
            // If no, just use the old image
            $user->cover_profile = $user->cover_profile ?? null;
        }

        // Save on table 
        $user->save();

        // Update or making new entry in the sport_enthusiasts's table
        CommunityManager::updateOrCreate(
            ['user_id' => $id],
            [
                'phone' => $request->phone,
                'organizer_name' => $request->name,
                'gender' => $request->gender,
                'date_birth' => $date_birth,
            ]
        );

        // Redirect or give response after the new update
        Alert::success('success', 'Profile updated successfully!');
        return redirect()->route('dashboard');
    }

    public function editPasswordManager()
    {
        $user = Auth::user();
        $manager = CommunityManager::where('user_id', $user->id)->first();

        $data = [
            'title' => 'Change Password Manager',
            'titlePage' => 'user',
            'username' => 'Managers',
            'manager' => $manager,
        ];
        return view('dashboard.manager.edit-password', $data);
    }

    public function verifyUser($user_id)
    {
        // Find the user based on the ID received from the parameter
        $user = User::findOrFail($user_id);
        $organizer = null;
        $enthusiast = null;

        // Check the role and fetch related data accordingly
        if ($user->role === 'sport_enthusiast') {
            $userDetail = SportEnthusiast::where('user_id', $user_id)->first();
            $enthusiast = SportEnthusiast::where('user_id', $user->id)->first();
        } elseif ($user->role === 'sport_organizer') {
            $userDetail = SportOrganizer::where('user_id', $user_id)->first();
            $organizer = SportOrganizer::where('user_id', $user->id)->first();
        } else {
            return redirect()->back()->with('error', 'Unidentified Role');
        }

        $data = [
            'title' => 'Verify Users',
            'titlePage' => 'user',
            'username' => 'Managers',
            'organizer' => $organizer,
            'enthusiast' => $enthusiast,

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
