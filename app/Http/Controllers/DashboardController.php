<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user(); // Ambil data user yang login
        $data = [
            'title' => 'Dashboard',
            'titlePage' => 'Dashboard',
            'username' => 'Hello, Abu'
        ];
        return view('dashboard', $data);
    }
}
