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
        // Validasi form login 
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

        // Cek apakah email dan password benar
        if(!Auth::attempt($infoLogin)){
            return redirect()->back()->withErrors(['error' => 'Incorrect email or password!'])->withInput();
        }
        // dd($user);
        $request->session()->regenerate();
        $user = Auth::user();

        // Check Role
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
                ->withInput(); // This will keep the input data after failed login
        }
        
        // return redirect()->route('home')->with('success', 'Login berhasil sebagai Sport Enthusiast!');
    }

    public function registerSportEnthusiast(Request $request)
    {
        // dd($request->all());
        // Validasi input
        $validator = Validator::make($request->all(), [
            'fullname' => 'required|string|max:155',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:3|confirmed',
            'date_birth' => 'required|date|date_format:Y-m-d|before:today',
            'gender' => 'required|string|in:male,female,other',
            'preferred_sport' => 'nullable|string|max:100',
        ]);

        // Tampilkan pesan error jika validasi gagal
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Inisialisasi data yang akan disimpan
        $data = $request->only('fullname', 'email', 'phone', 'date_birth', 'gender', 'preferred_sport');
        
        // Format ulang date_birth sebelum menyimpan ke database
        $data['date_birth'] = \Carbon\Carbon::createFromFormat('Y-m-d', $request->date_birth)->format('Y-m-d');

        // Hash password dan tambahkan ke $data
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
                'date_birth' => $data['date_birth'],
                'gender' => $data['gender'],
                'preferred_sport' => $data['preferred_sport'] ?? 'General',
            ]);

            // Redirect ke halaman sukses atau login
            return redirect()->route('sign-in')->with('success', 'Registrasi berhasil! Silakan login.');

        } catch (\Exception $e) {
            // dd($e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat registrasi.')->withInput();
        }
    }

    public function registerSportOrganization(Request $request)
    {
        // Validasi data yang diterima dari form
        $validator = Validator::make($request->all(), [
            'company_name' => 'required|string|max:255',
            'company_email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:3|confirmed',
            'company_phone_number' => 'required|string|max:20',
            'company_ssm' => 'required|string|max:50',
            'company_logo' => 'nullable|file|mimes:jpg,jpeg,png|max:5048', // 5MB
            'preferred_sport' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Inisialisasi data yang akan disimpan
        $data = $request->only('company_name', 'company_email', 'company_phone_number', 'company_ssm', 'preferred_sport');
        
        // Hash password dan tambahkan ke $data
        $data['password'] = Hash::make($request->password);
        $data['role'] = 'sport_organizer';

        // Menghandle upload file logo
        if ($request->hasFile('company_logo')) {
            $data['company_logo'] = $request->file('company_logo')->store('logos', 'public');
        }

        // Mulai proses registrasi
        try {
            // Buat user baru
            $user = User::create([
                'email' => $request->company_email,
                'password' => $data['password'],
                'role' => $data['role'],
            ]);

            // Buat detail tambahan di tabel sport_organizers
            SportOrganizer::create([
                'user_id' => $user->id,
                'company_name' => $data['company_name'],
                'company_phone' => $data['company_phone_number'],
                'company_ssm' => $data['company_ssm'],
                'company_logo' => $data['company_logo'] ?? null,
                'preferred_sport' => $data['preferred_sport'] ?? 'General',
            ]);

            // Redirect ke halaman sukses atau login
            return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat registrasi.')->withInput();
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    
        return redirect()->route('login')->with('success', 'Logout berhasil!');
    }
}
