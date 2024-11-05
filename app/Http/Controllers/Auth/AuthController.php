<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\SportEnthusiast;
use App\Models\SportOrganizer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class AuthController extends Controller
{
    public function registerSportOrganization(Request $request)
    {
        // Validasi data yang diterima dari form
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

        // Inisialisasi data yang akan disimpan
        $data = $request->only('company_name', 'company_email', 'company_phone_number', 'company_ssm', 'preferred_sport');
        
        // Hash password dan tambahkan ke $data
        $data['password'] = Hash::make($request->password);
        $data['role'] = 'Sport Organizer';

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

    public function registerSportEnthusiast(Request $request)
{
    // dd($request->all());
    // Validasi input
    $validator = Validator::make($request->all(), [
        'fullname' => 'required|string|max:155',
        'phone' => 'required|string|max:20',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:8|confirmed',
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
    $data['role'] = 'Sport Enthusiast';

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
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');

    } catch (\Exception $e) {
        // dd($e->getMessage());
        return back()->with('error', 'Terjadi kesalahan saat registrasi.')->withInput();
    }
}



    public function login(Request $request)
    {
        return view('auth.login');
    }

    public function logout()
    {
        Auth::logout();
        Alert::success('success!', 'Berhasil Log Out!');  // alert message
        return redirect()->route('login');
    }
}
