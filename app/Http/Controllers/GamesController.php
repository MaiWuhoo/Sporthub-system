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
        return view('dashboard/games/index');
    }
    public function successJoin()
    {
        return view('dashboard/games/success-join');
    }

    public function join($eventId)
    {
        // Mengambil ID user yang sedang login
        $userId = Auth::user()->id;
    
        // Mengambil data dari tabel sport_enthusiasts berdasarkan user_id
        $enthusiast = SportEnthusiast::where('user_id', $userId)->first();
    
        // Pastikan data dikirim ke view
        return view('dashboard.games.join', compact('enthusiast', 'eventId'));
    }
    

    public function joinGame($eventId)
    {
        $user = Auth::user();
        $enthusiast = SportEnthusiast::where('user_id', $user->id)->first();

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
            'status' => 'pending',
        ]);

        Alert::success('Success', 'Successfully joined the event!');
        return redirect()->route('success-join');
    }
    
}
