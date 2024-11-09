<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GamesController extends Controller
{
    public function index()
    {
        return view('dashboard/games/index');
    }
    public function join()
    {
        return view('dashboard/games/join');
    }
}
