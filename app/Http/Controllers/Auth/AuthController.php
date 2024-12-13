<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\SportOrganizer;
use App\Models\SportEnthusiast;
use App\Http\Controllers\Controller;
use App\Mail\SendEmail;
use App\Models\ForgotPass;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Mail;

function generateRandomString($length = 5)
{
    // Karakter yang digunakan untuk membentuk string acak
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    $charactersLength = strlen($characters);
    $randomString = '';

    // Loop untuk mengambil karakter acak dari string
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }

    return $randomString;
}

function getTime($minutesToAdd = 10)
{
    // Mendapatkan timestamp saat ini dalam detik
    $currentTimestamp = microtime(true);

    // Menambahkan menit yang diinginkan (dikonversi ke detik)
    $modifiedTimestamp = $currentTimestamp + ($minutesToAdd * 60);

    // Mengonversi ke milidetik (dikali 1000) dan mengembalikan sebagai integer
    return (int)($modifiedTimestamp * 1000);
}

class AuthController extends Controller
{
    // Display the login page for general users
    public function sign_in()
    {
        return view('auth.login', ['title' => 'Sign In']);
    }
    public function forgot_pass()
    {
        return view('auth.forgot-pass', ['title' => 'Forgot Password']);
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
    public function facebookAuth(Request $request)
    {
        try {

            return Socialite::driver('facebook')->redirect();
        } catch (\Throwable $th) {
            // Handle any errors during registration
            return back()->with('error', 'Something Wrong.');
        }
    }


    public function facebookAuthCallBack()
    {
        try {
            // $role = session("auth-google-role");
            // if (!$role) {
            //     return redirect("sign-in")->with('error', 'Role not found.');
            // }

            $facebookUser = Socialite::driver('facebook')->stateless()->user();

            $check = User::where('provider_token', $facebookUser->getId())->first();

            // if user found
            if ($check) {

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
                    'email' => $facebookUser->getEmail(),
                    'provider' => 'facebook',
                    'provider_token' => $facebookUser->getId(),
                    'verify' => 'N', // Default status is unverified,
                    'role' => "sport_enthusiast"

                ]);

                // create sport enthusiast
                // Save additional information in the `sport_enthusiasts` table
                SportEnthusiast::create([
                    'user_id' => $user->id,
                    'fullname' => $facebookUser->getName(),
                ]);

                // Redirect to the information page with success message
                return redirect()->route('information-page', ['id' => $user->id])
                    ->with('success', 'Registration successful! Please complete your information.');
            }

            return redirect('/dashboard'); // Ganti dengan route setelah login
        } catch (\Exception $e) {
            // Handle any errors during registration
            return back()->with('error', 'Something Wrong.')->withInput();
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

            $check = User::where('provider_token', $googleUser->getId())->first();
            // if user found
            if ($check) {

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
                    'provider' => 'google',
                    'provider_token' => $googleUser->getId(),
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
        } catch (\Exception $e) {
            // Handle any errors during registration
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

    public function sendEmailForgotPass(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',

        ], [
            'email.required' => 'Email is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.exists' => 'The provided email does not match our records.',
        ]);


        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            // Validate the forgot input fields


            $payload = $request->only('email');
            $code = generateRandomString();
            $timeout = getTime();
            // generate forgot pass request
            ForgotPass::create([
                'email' => $payload['email'],
                'code' => $code,
                'timeout' => $timeout
            ]);

            $data = [
                'name' => $payload['email'],
                'subject' => 'Reset Password',
                'message' => 'This is the link to reset your password, the link will expire in 10 minutes',
                'link' => 'http://localhost:8000/reset-password/' . $code
            ];

            Mail::to($payload['email'])->send(new SendEmail($data));

            Alert::success('Success', 'Reset Password Link , is Sended to your email!');
            return redirect()->route('forgotpass');
        } catch (\Throwable $e) {
            // Handle unexpected errors
            return redirect()->back()
                ->withErrors(['error' => 'An unexpected error occurred. Please try again later.'])
                ->withInput();
        }
    }

    public function resetPassword($code)
    {

        try {
            //code...
            $check = ForgotPass::where('code', $code)->first();

            // check valid code
            if (!$check) {
                // Redirect to the information page with success message

                Alert::error('Error', 'Page Not Valid');
                return redirect()->route('sign-in');
            }
            // time now
            $timenow = microtime(true);
            $timenow = (int)($timenow * 1000);

            if ($timenow > $check->timeout) {
                Alert::error('Error', 'Page Timeout');
                return redirect()->route('sign-in');
            }

            return view('auth.reset-pass', ['title' => 'Reset Password', 'code' => $code]);
        } catch (\Throwable $e) {
            // Handle unexpected errors
            return redirect()->back()
                ->withErrors(['error' => 'An unexpected error occurred. Please try again later.'])
                ->withInput();
        }
    }

    public function resetPasswordHandler(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:8|confirmed',
            'code' => 'required'
        ]);

        // Return error messages if validation fails
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            //code...
            $check = ForgotPass::where('code', $request->code)->first();

            // check valid code
            if (!$check) {
                // Redirect to the information page with success message

                Alert::error('Error', 'Page Not Valid');
                return redirect()->route('sign-in');
            }

            // time now
            $timenow = microtime(true);
            $timenow = (int)($timenow * 1000);

            if ($timenow > $check->timeout) {
                Alert::error('Error', 'Page Timeout');
                return redirect()->route('sign-in');
            }

            // payload...
            $pass = Hash::make($request->password);

            // update password
            User::where('email', $check->email)->whereNotNull('password')->update([
                "password" => $pass
            ]);

            Alert::success('Success', 'Reset password Successfully');
            return redirect()->route('sign-in');
        } catch (\Throwable $e) {
            // Handle unexpected errors
            return redirect()->back()
                ->withErrors(['error' => 'An unexpected error occurred. Please try again later.'])
                ->withInput();
        }
    }
}
