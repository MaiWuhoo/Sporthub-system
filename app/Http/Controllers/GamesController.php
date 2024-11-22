<?php

namespace App\Http\Controllers;

use App\Models\EventParticipant;
use App\Models\SportEnthusiast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class GamesController extends Controller
{
    public function index()
    {
        $user = Auth::user();
    
        // Cari sport_enthusiast berdasarkan user_id
        $enthusiast = SportEnthusiast::where('user_id', $user->id)->first();
    
        if (!$enthusiast) {
            abort(404, 'Sport Enthusiast not found');
        }
    
        // Ambil event-event yang diikuti user ini
        $games = EventParticipant::where('sport_enthusiast_id', $enthusiast->id)
            ->with('event') // Load relasi event
            ->get();
    
        return view('dashboard.games.index', [
            'title' => 'Games',
            'games' => $games,
        ]);
    }
    
    public function successJoin()
    {
        return view('dashboard.games.success-join', ['title' => 'Success Joinend']);
    }

    public function joinGame($eventId)
    {
        $user = Auth::user();
        $enthusiast = SportEnthusiast::where('user_id', $user->id)->first();
        
        if($user->role == 'sport_organizer'){
            Alert::info('Info', 'Access denied. Your account does not have the required permissions to view this page.');
            return back();
        }
        
        if (!$enthusiast) {
            return back()->withErrors('Sport Enthusiast not found.');
        }

        // Periksa apakah user sudah mendaftar untuk event ini
        $existingParticipant = EventParticipant::where('event_id', $eventId)
                                            ->where('sport_enthusiast_id', $enthusiast->id)
                                            ->first();

        if ($existingParticipant) {
            Alert::info('Info', 'You have already joined this event.');
            return back()->withErrors('You have already joined this event.');
        }

        // Jika belum mendaftar, maka lakukan insert
        EventParticipant::create([
            'event_id' => $eventId, // Gunakan $id dari route
            'sport_enthusiast_id' => $enthusiast->id,
            'joined_at' => now(),
            // 'status' => 'pending',
        ]);

        Alert::success('Success', 'Successfully joined the event!');
        return redirect()->route('success-join');
    }
    
}
