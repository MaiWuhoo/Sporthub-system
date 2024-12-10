<?php

namespace App\Http\Controllers;

use App\Models\CommunityManager;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userLog = Auth::user(); // Get the data from the user that log in
        $userNoVerify = User::where('verify', 'N')->count();
        $manager = CommunityManager::where('user_id', $userLog->id)->first(); // Get the data from the user that log in

        $eventNoVerify = Event::where('event_verify', 'N')->count();
        $data = [
            'title' => 'Dashboard',
            'titlePage' => 'Dashboard',
            'username' => 'Abu',
            'event_no_verify' => $eventNoVerify,
            'user_no_verify' => $userNoVerify,
            'manager' => $manager,
        ];
        return view('dashboard', $data);
    }
}
