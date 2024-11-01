<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }
    public function registSportEnthusiast()
    {
        return view('auth/regist-enthusiast');
    }
    public function registSportOrganization()
    {
        return view('auth/regist-organization');
    }
}
