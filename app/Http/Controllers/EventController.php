<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Carbon;

class EventController extends Controller
{
    // Show the list of events on the dashboard
    public function index()
    {
        return view('dashboard/events/index');
    }

    // Display event details based on a specific event ID
    public function detail($id)
    {
        $event = Event::where('id', $id)->first();
        return view('dashboard.events.detail', [
            'event' => $event,
        ]);
    }

    // Show the participants view for an event
    public function participants()
    {
        return view('dashboard/events/view-participants');
    }

    // Render the add sport form, or handle the sport type submission
    public function addSport(Request $request)
    {   
        if ($request->ismethod('get')) {
            return view('dashboard/events/add-sport');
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
        if ($request->ismethod('get')) {
            return view('dashboard/events/add-map');
        }

        // Validate latitude and longitude inputs
        $request->validate([
            'latitude' => 'required|string',
            'longitude' => 'required|string',
        ]);

        // Temporarily save latitude and longitude in session
        session(['latitude' => $request->latitude]);
        session(['longitude' => $request->longitude]);

        // Redirect to the final event creation form
        return redirect()->route('dashboard-event-add');
    }

    // Render the form to add a new event
    public function addEvent()
    {
        return view('dashboard/events/add-event');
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
                'latitude' => $latitude,
                'longitude' => $longitude,
            ]);

            // Alert::success('Success', 'Event has been successfully created!');
            // return redirect()->route('evaluation-event')->with('success', 'Event successfully created!');

            // Redirect to the event detail page upon successful creation
            return redirect()->route('dashboard-event-detail', ['id' => $event->id]);

        } catch (\Exception $e) {
            // Return back with an error message if event creation fails
            return back()->with('error', 'Failed to create event: ' . $e->getMessage());
        }
    }
    
    public function editEvent($id)
    {
        $event = Event::where('id', $id)->first();
        $date = Carbon::createFromFormat('Y-m-d', $event->date_of_event);
        $event->year = $date->format('Y');
        $event->month = $date->format('m');
        $event->day = $date->format('d');

        return view('dashboard.events.edit-event', compact('event'));
    }

    // Handle event update and save changes in the database
    public function updateEvent(Request $request, $id)
    {
        // Validate all event input fields
        $request->validate([
            'event_host' => 'required|string|max:255',
            'event_name' => 'required|string|max:255',
            'day' => 'required|numeric|between:1,31',
            'month' => 'required|numeric|between:1,12',
            'year' => 'required|numeric|between:' . (date('Y')) . ',' . (date('Y') + 10),
            'start_time' => 'required|date_format:H:i:s',
            'end_time' => 'nullable|required|date_format:H:i:s|after:start_time',
            'max_participants' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'description' => 'required|string|max:1000',
            'event_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Maximum file size 2MB
        ]);

        try {
            // Combine selected date fields into a single date (Y-m-d)
            $date_of_event = $request->year . '-' . str_pad($request->month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($request->day, 2, '0', STR_PAD_LEFT);

            // Save event photo if uploaded
            $photoPath = null;
            if ($request->hasFile('event_photo')) {
                // If a new photo is uploaded, save it and update the photo path
                $photoPath = $request->file('event_photo')->store('event_photos', 'public');
            } else {
                // If no new photo is uploaded, retain the existing photo path
                $photoPath = $request->input('current_event_photo');
            }

            // Get the sport organizer associated with the currently authenticated user
            $sportOrganizer = Auth::user()->sportOrganizer;

            // Retrieve additional data from session (sport type, latitude, and longitude)
            #$sport_type = session('sport_type');
            #$latitude = session('latitude');
            #$longitude = session('longitude');

            // Find the event by its ID and update its data
            $event = Event::findOrFail($id);
            $event->update([
                'sport_organizer_id' => $sportOrganizer->id,
                'event_host' => $request->event_host,
                'event_name' => $request->event_name,
                'date_of_event' => $date_of_event,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'max_participants' => $request->max_participants,
                'fee' => $request->fee,
                'description' => $request->description,
                'event_photo' => $photoPath, // Update photo if changed
            ]);

            // Redirect to the event detail page after successful update
            Alert::success('Success', 'Event successfully updated!');
            return redirect()->route('dashboard-event');

        } catch (\Exception $e) {
            // Return back with an error message if event update fails
            return back()->with('error', 'Failed to update event: ' . $e->getMessage());
        }
    }


    // Display the event evaluation page
    public function evaluationEvent()
    {
        return view('evaluation-event');
    }
    

    // Display the verification page for events
    public function eventVerify()
    {
        $data = [
            'title' => 'Event',
            'titlePage' => 'event',
            'username' => 'Managers',
        ];
        return view('dashboard/manager/event', $data);
    }
    
    // Display detailed verification page for a specific event
    public function eventVerifyDetail($id)
    {
        $data = [
            'title' => 'Event',
            'titlePage' => 'event',
            'username' => 'Managers',
        ];
        return view('dashboard/manager/verify-event-detail', $data);
    }
}
