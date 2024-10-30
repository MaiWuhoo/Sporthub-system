<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        if($request->isMethod('get')) {
            $data = ['title' => 'Login'];
            return view('auth.login', $data);
        }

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

        // Jika berhasil login, arahkan ke dashboard
        return redirect()->route('dashboard');
    }

    public function register(Request $request)
    {
        if($request->isMethod('get')) {
            $data = ['title' => 'Register'];
            return view('auth.register', $data);
        }

        // Validasi form registrasi
        $request->validate([
            'first_name' => 'required|string|max:30',
            'last_name' => 'required|string|max:30',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed', // password confirmation rule
        ],[
            'first_name.required' => 'Name is required',
            'first_name.string' => 'Name must be a valid string',
            'first_name.max' => 'Name cannot be longer than 30 characters',
            'last_name.required' => 'Name is required',
            'last_name.string' => 'Name must be a valid string',
            'last_name.max' => 'Name cannot be longer than 30 characters',
            'email.required' => 'Email is required',
            'email.email' => 'Please provide a valid email address',
            'email.unique' => 'This email is already registered',
            'password.required' => 'Password is required',
            'password.min' => 'Password must be at least 8 characters',
            'password.confirmed' => 'Password confirmation does not match',
        ]);

        // Buat user baru setelah validasi sukses
        User::create([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // hash password
            'role' => 'admin',
        ]);

        // Arahkan ke halaman login 
        Alert::success('success!', 'Berhasil Registrasi'); // alert message
        return redirect()->route('login');
    }

    public function logout()
    {
        Auth::logout();
        Alert::success('success!', 'Berhasil Log Out!');  // alert message
        return redirect()->route('login');
    }
}
