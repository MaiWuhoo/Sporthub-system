<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        // $user = Auth::user(); // Ambil data user yang login    
        $data = [
            'title' => 'User',
            'titlePage' => 'user',
            'username' => 'Managers', // Cek apakah communityManager ada
        ];
        
        return view('dashboard.manager.user', $data);
    }

    public function verifyUser()
    {
        $data = [
            'title' => 'User',
            'titlePage' => 'user',
            'username' => 'Managers', // Cek apakah communityManager ada
        ];
        return view('dashboard.manager.verify-user', $data);
    }
    
}
