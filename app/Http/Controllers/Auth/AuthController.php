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
use Illuminate\Support\Facades\Log;


class AuthController extends Controller
{
    public function sign_in()
    {
        return view('auth.login');
    }
    public function sign_in_manager()
    {
        return view('auth.login-manager');
    }

    public function registSportEnthusiast()
    {
        return view('auth.regist-enthusiast');
    }

    public function registSportOrganization()
    {
        return view('auth.regist-organization');
    }

    public function login(Request $request)
    {
        try {
            // Validate login form input
            $request->validate([
                'email' => 'required|email|exists:users,email',
                'password' => 'required',
            ], [
                'email.required' => 'Email is required.',
                'email.email' => 'Please provide a valid email address.',
                'email.exists' => 'The provided email does not match our records.',
                'password.required' => 'Password is required.',
            ]);

            // Extract login credentials
            $credentials = [
                'email' => $request->email,
                'password' => $request->password,
            ];

            // Check if user exists and is verified
            $user = User::where('email', $request->email)->first();
            if ($user->verify === 'N') {
                session(['pending_verification_email' => $user->email]);
                return redirect()->route('evaluation-profile')
                    ->with('success', 'Your account is pending verification. Please complete your profile.');
            }

            // Attempt login
            if (!Auth::attempt($credentials)) {
                return redirect()->back()
                    ->withErrors(['password' => 'The provided password is incorrect.'])
                    ->withInput();
            }

            // Regenerate session to prevent session fixation attacks
            $request->session()->regenerate();
            $loggedInUser = Auth::user();

            // Redirect user based on role
            switch ($loggedInUser->role) {
                case 'sport_organizer':
                    return redirect()->route('homeDash')->with('success', 'Login successful as Sport Organizer!');
                case 'sport_enthusiast':
                    return redirect()->route('homeDash')->with('success', 'Login successful as Sport Enthusiast!');
                case 'community_manager':
                    return redirect()->route('dashboard')->with('success', 'Login successful as Community Manager!');
                default:
                    return redirect()->route('home')->withErrors(['role' => 'User role not recognized.']);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Return validation error messages to the view
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $e) {
            // Redirect back with a generic error message
            return redirect()->back()
                ->withErrors(['error' => 'An unexpected error occurred. Please try again later.'])
                ->withInput();
        }
    }

    


    public function registerSportEnthusiast(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'fullname' => 'required|string|max:155',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Tampilkan pesan error jika validasi gagal
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Siapkan data yang akan disimpan
        $data = $request->only('fullname', 'email', 'phone');
        $data['password'] = Hash::make($request->password);
        $data['role'] = 'sport_enthusiast';

        try {
            // Buat user baru di tabel users
            $user = User::create([
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $data['role'],
            ]);

            // Simpan data tambahan di tabel sport_enthusiasts
            SportEnthusiast::create([
                'user_id' => $user->id,
                'fullname' => $data['fullname'],
                'phone' => $data['phone'],
            ]);

            // Redirect ke halaman information-page dengan ID user
            return redirect()->route('information-page', ['id' => $user->id])
                ->with('success', 'Registration successful! Please complete your information.');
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
            $data['company_logo'] = $request->file('company_logo')->store('company_logo', 'public');
        }

        // Proses registrasi
        try {
            $user = User::create([
                'email' => $request->company_email,
                'password' => $data['password'],
                'role' => $data['role'],
                'verify' => 'N', // Status default belum diverifikasi
            ]);

            SportOrganizer::create([
                'user_id' => $user->id,
                'company_name' => $data['company_name'],
                'company_phone' => $data['company_phone_number'],
                'company_ssm' => $data['company_ssm'],
                'company_logo' => $data['company_logo'] ?? null,
                'preferred_sport' => $data['preferred_sport'] ?? 'General',
            ]);

            // Simpan email ke session
            session(['pending_verification_email' => $request->company_email]);

            return redirect()->route('evaluation-profile')->with('info', 'Your account is awaiting verification.');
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
