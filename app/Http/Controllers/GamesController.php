<?php

namespace App\Http\Controllers;

use App\Models\Event;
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

        // Find sport_enthusiast based on the user_id
        $enthusiast = SportEnthusiast::where('user_id', $user->id)->first();

        if (!$enthusiast) {
            abort(404, 'Sport Enthusiast not found');
        }

        // Get all the events that being joined by this user
        $games = EventParticipant::where('sport_enthusiast_id', $enthusiast->id)
            ->with('event') // Load relation of the event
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

        if ($user->role == 'sport_organizer') {
            Alert::info('Info', 'Access denied. Your account does not have the required permissions to view this page.');
            return back();
        }

        if (!$enthusiast) {
            return back()->withErrors('Sport Enthusiast not found.');
        }

        //  Checking whether the user have been participate in this event or not
        $existingParticipant = EventParticipant::where('event_id', $eventId)
            ->where('sport_enthusiast_id', $enthusiast->id)
            ->first();

        if ($existingParticipant) {
            Alert::info('Info', 'You have already joined this event.');
            return back()->withErrors('You have already joined this event.');
        }
        $event = Event::find($eventId);
        $currentParticipants = EventParticipant::where('event_id', $eventId)->count();

        if ($currentParticipants >= $event->max_participants) {
            Alert::info('Info', 'The event is already full.');
            return back()->withErrors('The event is already full.');
        }

        // If not, make an insert
        EventParticipant::create([
            'event_id' => $eventId, // Using $id from route
            'sport_enthusiast_id' => $enthusiast->id,
            'joined_at' => now(),
            // 'status' => 'pending',
        ]);

        Alert::success('Success', 'Successfully joined the event!');
        return redirect()->route('success-join');
    }
}
