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
use PhpParser\Node\Stmt\TryCatch;
use RealRashid\SweetAlert\Facades\Alert;
use Laravel\Socialite\Facades\Socialite;

use function PHPUnit\Framework\isNull;

class AuthController extends Controller
{
    // Display the login page for general users
    public function sign_in()
    {
        return view('auth.login', ['title' => 'Sign In']);
    }

    // Display the login page for managers
    public function sign_in_manager()
    {
        return view('auth.login-manager', ['title' => 'Sign In']);
    }

    // Display the registration form for Sport Enthusiasts
    public function registSportEnthusiast()
    {
        return view('auth.regist-enthusiast', ['title' => 'Sign Up']);
    }

    // Display the registration form for Sport Organizations
    public function registSportOrganization()
    {
        return view('auth.regist-organization', ['title' => 'Sign Up']);
    }

    public function googleAuth(Request $request)
    {
        try {

            return Socialite::driver('google')->redirect();
        } catch (\Throwable $th) {
            // Handle any errors during registration
            return back()->with('error', 'Something Wrong.');
        }
    }

    public function googleAuthCallBack()
    {
        try {
            // $role = session("auth-google-role");
            // if (!$role) {
            //     return redirect("sign-in")->with('error', 'Role not found.');
            // }

            $googleUser = Socialite::driver('google')->user();

            $check = User::where('email', $googleUser->getEmail())->first();

            // if user found
            if ($check) {
                // check is google regist
                if (!$check->google_id) {
                    dd("masuk sini");
                    return redirect()->route("sign-in")->with('error', 'user not regist with google');
                }
                // check user verified
                if ($check->verify === 'N') {
                    session(['pending_verification_email' => $check->email]);
                    return redirect()->route('evaluation-profile')
                        ->with('success', 'Your account is pending verification. Please complete your profile.');
                }

                // login user
                Auth::login($check);
                // Regenerate session to enhance security
                return redirect()->route('homeDash')->with('success', 'Login successful as Sport Enthusiast!');
            } else {

                // creat user
                $user = User::create([
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'verify' => 'N', // Default status is unverified,
                    'role' => "sport_enthusiast"
                ]);

                // create sport enthusiast
                // Save additional information in the `sport_enthusiasts` table
                SportEnthusiast::create([
                    'user_id' => $user->id,
                    'fullname' => $googleUser->getName(),
                ]);

                // Redirect to the information page with success message
                return redirect()->route('information-page', ['id' => $user->id])
                    ->with('success', 'Registration successful! Please complete your information.');
            }

            return redirect('/dashboard'); // Ganti dengan route setelah login
        } catch (\Exception $e) {
            // Handle any errors during registration
            dd($e);
            return back()->with('error', 'Something Wrong.')->withInput();
        }
    }

    public function login_manager(Request $request)
    {
        try {
            // Validate the login input fields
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

            // Check if the user exists and is verified
            $user = User::where('email', $request->email)->first();
            if ($user->verify === 'N') {
                session(['pending_verification_email' => $user->email]);
                return redirect()->route('evaluation-profile')
                    ->with('success', 'Your account is pending verification. Please complete your profile.');
            }

            // Attempt to authenticate the user
            if (!Auth::attempt($credentials)) {
                return redirect()->back()
                    ->withErrors(['password' => 'The provided password is incorrect.'])
                    ->withInput();
            }

            // Regenerate session to enhance security
            $request->session()->regenerate();
            $loggedInUser = Auth::user();

            if ($loggedInUser->role !== 'community_manager') {
                Alert::error('Error', 'You are not Manager!!');
                return redirect()->back();
            }

            return redirect()->route('dashboard')->with('success', 'Login successful as Community Manager!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Handle validation errors
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $e) {
            // Handle unexpected errors
            return redirect()->back()
                ->withErrors(['error' => 'An unexpected error occurred. Please try again later.'])
                ->withInput();
        }
    }

    // Handle login process for all users
    public function login(Request $request)
    {
        try {
            // Validate the login input fields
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

            // Check if the user exists and is verified
            $user = User::where('email', $request->email)->first();
            if ($user->verify === 'N') {
                session(['pending_verification_email' => $user->email]);
                return redirect()->route('evaluation-profile')
                    ->with('success', 'Your account is pending verification. Please complete your profile.');
            }

            // Attempt to authenticate the user
            if (!Auth::attempt($credentials)) {
                return redirect()->back()
                    ->withErrors(['password' => 'The provided password is incorrect.'])
                    ->withInput();
            }

            // Regenerate session to enhance security
            $request->session()->regenerate();
            $loggedInUser = Auth::user();

            // Redirect user based on their role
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
            // Handle validation errors
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $e) {
            // Handle unexpected errors
            return redirect()->back()
                ->withErrors(['error' => 'An unexpected error occurred. Please try again later.'])
                ->withInput();
        }
    }

    // Handle registration process for Sport Enthusiasts
    public function registerSportEnthusiast(Request $request)
    {
        // Validate input fields
        $validator = Validator::make($request->all(), [
            'fullname' => 'required|string|max:155',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Return error messages if validation fails
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Prepare data for saving
        $data = $request->only('fullname', 'email', 'phone');
        $data['password'] = Hash::make($request->password);
        $data['role'] = 'sport_enthusiast';

        try {
            // Create a new user in the `users` table
            $user = User::create([
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $data['role'],
            ]);

            // Save additional information in the `sport_enthusiasts` table
            SportEnthusiast::create([
                'user_id' => $user->id,
                'fullname' => $data['fullname'],
                'phone' => $data['phone'],
            ]);

            // Redirect to the information page with success message
            return redirect()->route('information-page', ['id' => $user->id])
                ->with('success', 'Registration successful! Please complete your information.');
        } catch (\Exception $e) {
            // Handle any errors during registration
            return back()->with('error', 'An error occurred during registration.')->withInput();
        }
    }

    // Handle registration process for Sport Organizations
    public function registerSportOrganization(Request $request)
    {
        // Validate the input fields
        $validator = Validator::make($request->all(), [
            'company_name' => 'required|string|max:255',
            'company_email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'company_phone_number' => 'required|string|max:20',
            'company_ssm' => 'required|string|max:50',
            'company_logo' => 'nullable|file|mimes:jpg,jpeg,png|max:5048', // 5MB
            'preferred_sport' => 'nullable|string|max:100',
        ]);

        // Return error messages if validation fails
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Prepare data for saving
        $data = $request->only('company_name', 'company_email', 'company_phone_number', 'company_ssm', 'preferred_sport');
        $data['password'] = Hash::make($request->password);
        $data['role'] = 'sport_organizer';

        // Handle file upload for company logo
        if ($request->hasFile('company_logo')) {
            $data['company_logo'] = $request->file('company_logo')->store('company_logo', 'public');
        }

        try {
            // Create a new user in the `users` table
            $user = User::create([
                'email' => $request->company_email,
                'password' => $data['password'],
                'role' => $data['role'],
                'verify' => 'N', // Default status is unverified
            ]);

            // Save additional organization information in the `sport_organizers` table
            SportOrganizer::create([
                'user_id' => $user->id,
                'company_name' => $data['company_name'],
                'company_phone' => $data['company_phone_number'],
                'company_ssm' => $data['company_ssm'],
                'company_logo' => $data['company_logo'] ?? null,
                'preferred_sport' => $data['preferred_sport'] ?? 'General',
            ]);

            // Store the email in the session for verification purposes
            session(['pending_verification_email' => $request->company_email]);

            // Redirect to evaluation profile page
            return redirect()->route('evaluation-profile')->with('info', 'Your account is awaiting verification.');
        } catch (\Exception $e) {
            // Handle any errors during registration
            return back()->with('error', 'An error occurred during registration.')->withInput();
        }
    }

    // Handle user logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logout successful!');
    }
}
