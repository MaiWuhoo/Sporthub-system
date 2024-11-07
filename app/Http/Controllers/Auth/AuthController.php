<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\SportOrganizer;
use Illuminate\Support\Carbon;
use App\Models\SportEnthusiast;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function sign_in()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        try {
            // Validate login form
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ],[
                'email.required' => 'Email is required',
                'email.email' => 'Please provide a valid email address',
                'password.required' => 'Password is required',
            ]);

            $infoLogin = [
                'email' => $request->email,
                'password' => $request->password,
            ];

            // Check if email and password are correct
            if (!Auth::attempt($infoLogin)) {
                // Redirect back with an error if login fails
                return redirect()->back()->withErrors(['error' => 'Incorrect email or password!'])->withInput();
            }

            // Regenerate session to prevent session fixation attacks
            $request->session()->regenerate();
            $user = Auth::user();

            // Check Role and redirect based on user role
            if ($user->role == 'admin') {
                return redirect()->route('dashboard')->with('success', 'Login successful as Admin!');
            } elseif ($user->role == 'sport_organizer') {
                return redirect()->route('dashboard')->with('success', 'Login successful as Sport Organizer!');
            } elseif ($user->role == 'sport_enthusiast') {
                return redirect()->route('dashboard')->with('success', 'Login successful as Sport Enthusiast!');
            } elseif ($user->role == 'community_manager') {
                return redirect()->route('dashboard')->with('success', 'Login successful as Community Manager!');
            } else {
                return redirect()->route('home')->with('error', 'User role not recognized.')
                    ->withInput(); // Keeps input data after failed login
            }
        } catch (\Exception $e) {
            // Catch any unexpected errors and redirect back with a generic error message
            return redirect()->back()->with('error', 'An unexpected error occurred. Please try again.')->withInput();
        }
    }


    public function registerSportEnthusiast(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'fullname' => 'required|string|max:155',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            // 'preferred_sport' => 'nullable|string|max:100',
        ]);

        // Display error message if validation fails
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Initialize data to be saved
        $data = $request->only('fullname', 'email', 'phone', 'preferred_sport');
        
        // Reformat date_birth before saving to the database
        // $data['date_birth'] = \Carbon\Carbon::createFromFormat('Y-m-d', $request->date_birth)->format('Y-m-d');

        // Hash password and add it to $data
        $data['password'] = Hash::make($request->password);
        $data['role'] = 'sport_enthusiast';

        try {
            // Create a new user in the users table
            $user = User::create([
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $data['role'],
            ]);

            // Save additional data in the sport_enthusiasts table
            SportEnthusiast::create([
                'user_id' => $user->id,
                'fullname' => $data['fullname'],
                'phone' => $data['phone'],
                // 'date_birth' => $data['date_birth'],
                // 'gender' => $data['gender'],
                // 'preferred_sport' => 'general',
            ]);

            // Redirect to login page
            return redirect()->route('sign-in')->with('success', 'Registration successful! Please login.');

        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred during registration.')->withInput();
        }
    }

    public function registerSportOrganization(Request $request)
    {
        // Validate data received from the form
        $validator = Validator::make($request->all(), [
            'company_name' => 'required|string|max:255',
            'company_email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'company_phone_number' => 'required|string|max:20',
            'company_ssm' => 'required|string|max:50',
            'company_logo' => 'nullable|file|mimes:jpg,jpeg,png|max:5048', // 5MB
            'preferred_sport' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Initialize data to be saved
        $data = $request->only('company_name', 'company_email', 'company_phone_number', 'company_ssm', 'preferred_sport');
        
        // Hash password and add it to $data
        $data['password'] = Hash::make($request->password);
        $data['role'] = 'sport_organizer';

        // Handle logo file upload
        if ($request->hasFile('company_logo')) {
            $data['company_logo'] = $request->file('company_logo')->store('logos', 'public');
        }

        // Start registration process
        try {
            // Create a new user
            $user = User::create([
                'email' => $request->company_email,
                'password' => $data['password'],
                'role' => $data['role'],
            ]);

            // Create additional details in sport_organizers table
            SportOrganizer::create([
                'user_id' => $user->id,
                'company_name' => $data['company_name'],
                'company_phone' => $data['company_phone_number'],
                'company_ssm' => $data['company_ssm'],
                'company_logo' => $data['company_logo'] ?? null,
                'preferred_sport' => $data['preferred_sport'] ?? 'General',
            ]);

            // Redirect to success or login page
            return redirect()->route('login')->with('success', 'Registration successful! Please login.');
        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred during registration.')->withInput();
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    
        return redirect()->route('login')->with('success', 'Logout successful!');
    }
}
