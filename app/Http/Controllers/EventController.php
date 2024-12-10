<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\EventParticipant;
use App\Models\SportOrganizer;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Carbon;

class EventController extends Controller
{
    // Show the list of events on the dashboard
    public function index()
    {
        // Get the ID of the currently logged-in user
        $userId = Auth::user()->id;

        // Find the sport organizer associated with the logged-in user
        $organizer = SportOrganizer::where('user_id', $userId)->first();

        // Check if the organizer is found
        if ($organizer) {
            // Get the events related to the sport organizer's ID
            $event_data = Event::where('sport_organizer_id', $organizer->id)
                ->where('is_delete', false) // Make sure only events that are not deleted are retrieved
                ->orderBy('created_at', 'desc')
                ->get();


            // Pass the event data to the view
            return view('dashboard.events.index', ['event_data' => $event_data, 'title' => 'Events']);
        } else {
            // If no sport organizer is found for the user, redirect to the home page with an error message
            return redirect()->route('home')->with('error', 'Sport Organizer not found.');
        }
    }

    // Display event details based on a specific event ID
    public function detail($id)
    {
        $event = Event::where('id', $id)->first();
        // $userRole = Auth::user();
        // if ($userRole->role !== 'sport_enthusiast') {
        //     Alert::info('info', 'You cannot join this game because it is exclusively for enthusiast users.');
        //     return redirect()->route('homeDash');
        // }
        //  Check if the event is unverified
        if ($event->event_verify === 'N') {
            // Redirect to the 'dash/event' route if the event is not verified
            return redirect()->route('homeDash')->with('error', 'Event is not verified.');
        }
        return view('dashboard.events.detail', [
            'title' => 'Detail Event',
            'event' => $event,
        ]);
    }

    // Show the participants view for an event
    public function participants($id)
    {
        $event = Event::where('id', $id)->first();

        //  Get all participants for this event
        $participants = EventParticipant::where('event_id', $id)
            ->with('sportEnthusiast.user') // Make sure relation are true
            ->get();

        foreach ($participants as $participant) {
            $participant->joined_at_human = Carbon::parse($participant->joined_at)->diffForHumans();
        }

        $message = '';
        if ($participants->isEmpty()) {
            $message = 'No one join this game';
        }

        $title = 'Participants';
        return view('dashboard.events.view-participants', compact('event', 'participants', 'title', 'message'));

    }

    // Render the add sport form, or handle the sport type submission
    public function addSport(Request $request)
    {
        if ($request->ismethod('get')) {
            return view('dashboard.events.add-sport', ['title' => 'Add Sport']);
        }

        // Validate the input for sport type
        $request->validate([
            'sport_type' => 'required|string',
        ]);

        // Temporarily save the sport type in session
        session(['sport_type' => $request->sport_type]);

        // Redirect to the add map step
        return redirect()->route('dashboard-event-add-map');
    }

    // Render the add map form, or handle the map data submission
    public function addMap(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('dashboard.events.add-map', ['title' => 'Add Map']);
        }

        try {
            // Validate latitude and longitude inputs
            $request->validate([
                'address' => 'required|string',
                'latitude' => 'required|string',
                'longitude' => 'required|string',

            ], [

                'address.required' => 'Fill in the location name',
                'latitude.required' => 'Please mark the location first.',
                'longitude.required' => 'Please mark the location first.'
            ]);

            // Temporarily save latitude and longitude in session
            session(['address' => $request->address]);
            session(['latitude' => $request->latitude]);
            session(['longitude' => $request->longitude]);

            // Redirect to the final event creation form
            return redirect()->route('event-add');
        } catch (\Exception $e) {
            // Handle the exception and return an error response
            return redirect()->back()->withErrors([
                'error' => 'An error occurred while processing your request. Please try again.',
                'exception' => $e->getMessage() // Optional: To show the exception message (useful for debugging)
            ]);
        }
    }


    // Render the form to add a new event
    public function addEvent()
    {
        // dd(session('sport_type'));
        return view('dashboard.events.add-event', ['title' => 'Add Event']);
    }

    // Handle event creation and save it in the database
    public function storeEvent(Request $request)
    {
        // Validate all event input fields
        $request->validate([
            'event_host' => 'required|string|max:255',
            'event_name' => 'required|string|max:255',
            'day' => 'required|numeric|between:1,31',
            'month' => 'required|numeric|between:1,12',
            'year' => 'required|numeric|between:' . (date('Y')) . ',' . (date('Y') + 10),
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'max_participants' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'description' => 'required|string|max:1000',
            'event_photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Maximum file size 2MB
        ]);

        try {
            // Combine selected date fields into a single date (Y-m-d)
            $date_of_event = $request->year . '-' . str_pad($request->month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($request->day, 2, '0', STR_PAD_LEFT);

            // Save event photo if uploaded
            $photoPath = $request->hasFile('event_photo') ? $request->file('event_photo')->store('event_photos', 'public') : null;

            // Get the sport organizer associated with the currently authenticated user
            $sportOrganizer = Auth::user()->sportOrganizer;

            // Retrieve additional data from session (sport type, latitude, and longitude)
            $sport_type = session('sport_type');
            $address = session('address');
            $latitude = session('latitude');
            $longitude = session('longitude');

            // Save the event data in the database
            $event = Event::create([
                'sport_organizer_id' => $sportOrganizer->id,
                'event_host' => $request->event_host,
                'event_name' => $request->event_name,
                'date_of_event' => $date_of_event,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'max_participants' => $request->max_participants,
                'fee' => $request->fee,
                'description' => $request->description,
                'event_photo' => $photoPath,
                'sport_type' => $sport_type,
                'address' => $address,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'event_verify' => 'N'
            ]);

            session(['pending_verification_event' => $event->id]);

            Alert::success('Success', 'Event has been successfully created!');
            return redirect()->route('evaluation-event');

            // Redirect to the event detail page upon successful creation
            // return redirect()->route('dashboard-event-detail', ['id' => $event->id]);

        } catch (\Exception $e) {
            // Return back with an error message if event creation fails
            return back()->with('error', 'Failed to create event: ' . $e->getMessage());
        }
    }

    public function editEvent($id)
    {
        $event = Event::where('id', $id)->first();

        if (!$event) {
            Alert::warning('error', 'Event not found.');
            return redirect('homeDash');
        }

        $user = Auth::user();
        if (!$user->sportOrganizer || $user->sportOrganizer->id !== $event->sport_organizer_id) {
            Alert::warning('warning', 'You are not authorized to edit this event.');
            return back();
        }

        $date = Carbon::createFromFormat('Y-m-d', $event->date_of_event);
        $event->year = $date->format('Y');
        $event->month = $date->format('m');
        $event->day = $date->format('d');

        if ($event->event_verify === 'N') {
            return redirect('dashboard-event')->with('error', 'Event is not verified.');
        }

        return view('dashboard.events.edit-event', [
            'title' => 'Edit Event',
            'event' => $event
        ]);
    }


    // Handle event update and save changes in the database
    public function updateEvent(Request $request, $id)
    {
        // Add logic to ensure time format is H:i:s or H:i
        $startTime = $request->start_time;
        $endTime = $request->end_time;

        // If only hours and minutes are provided, automatically add seconds
        if (strlen($startTime) === 5) {
            $startTime .= ':00'; // Add seconds
        }

        if (strlen($endTime) === 5) {
            $endTime .= ':00'; // Add seconds
        }

        // Validate form data
        $request->validate([
            'event_host' => 'required|string|max:255',
            'event_name' => 'required|string|max:255',
            'day' => 'required|numeric|between:1,31',
            'month' => 'required|numeric|between:1,12',
            'year' => 'required|numeric|between:' . (date('Y')) . ',' . (date('Y') + 10),
            'start_time' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'], // Format H:i:s or H:i
            'end_time' => ['required', 'after:start_time', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'], // Format H:i:s or H:i
            'max_participants' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'description' => 'required|string|max:1000',
            'event_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Maximum file size 2MB
        ]);

        try {
            // Combine the selected day, month, and year into a single date (Y-m-d)
            $date_of_event = $request->year . '-' . str_pad($request->month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($request->day, 2, '0', STR_PAD_LEFT);

            // Retrieve the event by its ID
            $event = Event::findOrFail($id);

            // Store the event photo if uploaded
            $photoPath = null;
            if ($request->hasFile('event_photo')) {
                $photoPath = $request->file('event_photo')->store('event_photos', 'public');
            } else {
                $photoPath = $event->event_photo; // If no new photo, use the existing photo path
            }

            // Update the event data
            $event->update([
                'sport_organizer_id' => Auth::user()->sportOrganizer->id,
                'event_host' => $request->event_host,
                'event_name' => $request->event_name,
                'date_of_event' => $date_of_event,
                'start_time' => $startTime, // Hours, minutes, and seconds
                'end_time' => $endTime,     // Hours, minutes, and seconds
                'max_participants' => $request->max_participants,
                'fee' => $request->fee,
                'description' => $request->description,
                'event_photo' => $photoPath, // Updated photo if any
            ]);

            // Show success alert and redirect to event detail page
            Alert::success('Success', 'Event successfully updated!');
            return redirect()->route('dashboard-event-detail', ['id' => $event->id]);
        } catch (\Exception $e) {
            // Return error message if update fails
            return back()->with('error', 'Failed to update event: ' . $e->getMessage());
        }
    }

    // Display the event evaluation page
    public function evaluationEvent()
    {
        return view('evaluation-event', ['title' => 'Event']);
    }

    // Display the verification page for events
    public function eventVerify(Request $request)
    {
        // Retrieve the keyword and filter input
        $keyword = $request->input('keyword');
        $filter = $request->input('filter');

        // Base query: only fetch events that have not been verified
        $query = Event::where('event_verify', 'N')
            ->with(['organizer.user']);

        // If a keyword is provided, add search conditions
        if ($keyword) {
            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('event_host', 'LIKE', "%$keyword%") // Search by event_host
                    ->orWhere('event_name', 'LIKE', "%$keyword%") // Search by event_name
                    ->orWhere('sport_type', 'LIKE', "%$keyword%") // Search by sport_type
                    ->orWhere('address', 'LIKE', "%$keyword%") // Search by address
                    ->orWhereHas('organizer.user', function ($q) use ($keyword) {
                        $q->where('email', 'LIKE', "%$keyword%"); // Search by organizer email
                    });
            });
        }

        // If a filter is provided, add filter conditions
        if ($filter && $filter !== 'all') {
            $query->where('sport_type', $filter);
        }

        // Paginate the results
        $unverifyEvent = $query->paginate(10)->appends($request->query());
        $sportTypes = Event::select('sport_type')->distinct()->pluck('sport_type');
        $data = [
            'title' => 'Event',
            'titlePage' => 'Event',
            'username' => 'Managers',
            'unverifyEvent' => $unverifyEvent,
            'sportTypes' => $sportTypes,
        ];

        return view('dashboard.manager.event', $data);
    }


    // Display detailed verification page for a specific event
    public function eventVerifyDetail($id)
    {
        $event = Event::where('id', $id)->first();
        $data = [
            'title' => 'Event',
            'titlePage' => 'event',
            'username' => 'Managers',
            'event' => $event,
        ];
        return view('dashboard/manager/verify-event-detail', $data);
    }

    public function updateEventVerifyStatus(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        if ($request->has('approve')) {
            $event->event_verify = 'V';
            Alert::success('Success', 'Verification has been accepted');
        } elseif ($request->has('reject')) {
            $event->event_verify = 'R';
            Alert::error('Rejected', 'Verification has been rejected');
        }

        $event->save();
        return redirect()->route('event-verify-view');
    }

    public function checkEventVerificationStatus()
    {
        $eventId = session('pending_verification_event');
        $event = Event::find($eventId);

        if ($event && $event->event_verify === 'V') {
            return response()->json(['verified' => true]);
        }

        return response()->json(['verified' => false]);
    }

    public function softDeleteEvent($id)
    {
        try {
            $event = Event::findOrFail($id);
            $event->is_delete = true; // Change status is_delete = true
            $event->save();
            // Alert::success('Success', 'Event has been successfully deleted.');
            return response()->json(['success' => 'Event successfully deleted.']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete event.']);
        }
    }
}
