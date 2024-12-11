<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\SportEnthusiast;
use App\Models\User;
use App\Providers\Traits\HasProfileImage;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Display the home page
    public function index(Request $request)
    {
        // Capture filter and search parameters
        $searchTerm = $request->input('search_event'); // Event name
        $place = $request->input('place'); // Location
        $time = $request->input('time'); // Time
        $dayType = $request->input('day_type'); // Weekdays or Weekend
        $sportType = $request->input('sport_type'); // Sport type
        $limit = $request->input('limit', 3); // Default: fetch 3 events
        $offset = $request->input('offset', 0); // Default: start from 0

        $eventsQuery = Event::where('date_of_event', '>', Carbon::now())
            ->where('is_delete', false)
            ->where('event_verify', 'V');

        // Filter by event name
        if ($searchTerm) {
            $eventsQuery = $eventsQuery->where('event_name', 'like', '%' . $searchTerm . '%');
        }

        // Filter by location
        if ($place) {
            $eventsQuery = $eventsQuery->where('address', 'like', '%' . $place . '%');
        }

        // Filter by time
        if ($time) {
            $eventsQuery = $eventsQuery->where('start_time', 'like', '%' . $time . '%');
        }

        // Filter by weekdays or weekends
        if ($dayType) {
            $eventsQuery = $eventsQuery->where(function ($query) use ($dayType) {
                if ($dayType == 'weekdays') {
                    $query->whereRaw('DAYOFWEEK(date_of_event) BETWEEN 2 AND 6'); // Monday-Friday
                } elseif ($dayType == 'weekend') {
                    $query->whereRaw('DAYOFWEEK(date_of_event) IN (1, 7)'); // Saturday-Sunday
                }
            });
        }

        // Filter by sport type
        if ($sportType) {
            $eventsQuery = $eventsQuery->where('sport_type', $sportType);
        }

        // Apply limit and offset
        $events = $eventsQuery->offset($offset)->limit($limit)->get();

        // Add the number of participants to each event
        foreach ($events as $event) {
            $event->participants_count = $event->participants()->count();
        }

        // Fetch sport types for the dropdown menu
        $sportTypes = Event::select('sport_type')->distinct()->pluck('sport_type');

        // Check if no events are found (only for initial search)
        $message = '';
        if ($offset == 0 && $events->isEmpty()) {
            $message = 'Event not found. Please try again with different search criteria.';
        }

        // Respond with JSON if the request is AJAX
        if ($request->ajax()) {
            return response()->json([
                'events' => $events,
            ]);
        }

        $title = 'Home';

        // Pass data to the view
        return view('home', compact('events', 'sportTypes', 'message', 'title', 'searchTerm', 'place', 'time', 'dayType', 'sportType'));
    }

    // Display the dashboard with filtered events
    public function homeDash(Request $request)
    {
        // Capture filter and search parameters
        $searchTerm = $request->input('search_event'); // Event name
        $place = $request->input('place'); // Location
        $time = $request->input('time'); // Time
        $dayType = $request->input('day_type'); // Weekdays or Weekend
        $sportType = $request->input('sport_type'); // Sport type
        $limit = $request->input('limit', 3); // Default: fetch 3 events
        $offset = $request->input('offset', 0); // Default: start from 0

        $eventsQuery = Event::where('date_of_event', '>', Carbon::now())
            ->where('is_delete', false)
            ->where('event_verify', 'V');

        // Filter by event name
        if ($searchTerm) {
            $eventsQuery = $eventsQuery->where('event_name', 'like', '%' . $searchTerm . '%');
        }

        // Filter by location
        if ($place) {
            $eventsQuery = $eventsQuery->where('address', 'like', '%' . $place . '%');
        }

        // Filter by time
        if ($time) {
            $eventsQuery = $eventsQuery->where('start_time', 'like', '%' . $time . '%');
        }

        // Filter by weekdays or weekends
        if ($dayType) {
            $eventsQuery = $eventsQuery->where(function ($query) use ($dayType) {
                if ($dayType == 'weekdays') {
                    $query->whereRaw('DAYOFWEEK(date_of_event) BETWEEN 2 AND 6'); // Monday-Friday
                } elseif ($dayType == 'weekend') {
                    $query->whereRaw('DAYOFWEEK(date_of_event) IN (1, 7)'); // Saturday-Sunday
                }
            });
        }

        // Filter by sport type
        if ($sportType) {
            $eventsQuery = $eventsQuery->where('sport_type', $sportType);
        }

        // Apply limit and offset
        $events = $eventsQuery->offset($offset)->limit($limit)->get();

        // Add the number of participants to each event
        foreach ($events as $event) {
            $event->participants_count = $event->participants()->count();
        }

        // Fetch sport types for the dropdown menu
        $sportTypes = Event::select('sport_type')->distinct()->pluck('sport_type');

        // Check if no events are found (only for initial search)
        $message = '';
        if ($offset == 0 && $events->isEmpty()) {
            $message = 'Event not found. Please try again with different search criteria.';
        }

        // Respond with JSON if the request is AJAX
        if ($request->ajax()) {
            return response()->json([
                'events' => $events,
            ]);
        }

        $title = 'Home';

        // Pass data to the view
        return view('dashboard.home', compact('events', 'sportTypes', 'message', 'title', 'searchTerm', 'place', 'time', 'dayType', 'sportType'));
    }

    public function loadMoreEvents(Request $request)
    {
        // Capture filter and pagination parameters
        $searchTerm = $request->input('search_event');
        $place = $request->input('place');
        $time = $request->input('time');
        $dayType = $request->input('day_type');
        $sportType = $request->input('sport_type');
        $offset = $request->input('offset', 0);
        $limit = $request->input('limit', 3); // Default limit

        $eventsQuery = Event::where('date_of_event', '>', Carbon::now())
            ->where('is_delete', false)
            ->where('event_verify', 'V');

        // Apply filters
        if ($searchTerm) {
            $eventsQuery->where('event_name', 'like', '%' . $searchTerm . '%');
        }
        if ($place) {
            $eventsQuery->where('address', 'like', '%' . $place . '%');
        }
        if ($time) {
            $eventsQuery->where('start_time', 'like', '%' . $time . '%');
        }
        if ($dayType) {
            $eventsQuery->where(function ($query) use ($dayType) {
                if ($dayType == 'weekdays') {
                    $query->whereRaw('DAYOFWEEK(date_of_event) BETWEEN 2 AND 6');
                } elseif ($dayType == 'weekend') {
                    $query->whereRaw('DAYOFWEEK(date_of_event) IN (1, 7)');
                }
            });
        }
        if ($sportType) {
            $eventsQuery->where('sport_type', $sportType);
        }

        // Apply pagination
        $events = $eventsQuery->offset($offset)->limit($limit)->get();

        // Return the filtered and paginated results
        return response()->json([
            'events' => $events,
        ]);
    }

    // Display the information page for a specific user
    public function informationPage($id)
    {
        $user = User::findOrFail($id);
        $sportEnthusiast = SportEnthusiast::where('user_id', $id)->first();

        return view('information-page', [
            'title' => 'Information Enthusiast',
            'user' => $user,
            'sportEnthusiast' => $sportEnthusiast,
        ]);
    }

    // Submit and save user information from the information page
    public function submitInformationPage(Request $request, $id)
    {
        // Validate input data
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|string|max:20',
            'gender' => 'required|in:male,female',
            'date_birth' => 'required|date',
            'preferred_sport' => 'required|string',
            'address' => 'required|string|max:300',
        ]);

        $user = User::findOrFail($id);
        $user->email = $request->email;
        $user->save();

        // Update or create sport enthusiast details
        SportEnthusiast::updateOrCreate(
            ['user_id' => $id],
            [
                'fullname' => $request->fullname,
                'gender' => $request->gender,
                'phone' => $request->phone,
                'date_birth' => $request->date_birth,
                'preferred_sport' => $request->preferred_sport,
                'address' => $request->address,
            ]
        );

        // Save email in session for verification purposes
        session(['pending_verification_email' => $request->email]);

        return redirect()->route('evaluation-profile')->with('success', 'Information updated successfully!');
    }

    // Display the evaluation profile page
    public function evaluationProfile()
    {
        $email = session('pending_verification_email');

        // Debug: Check if email exists in session
        if (!$email) {
            return redirect()->route('sign-in')->with('error', 'Please register first.');
        }

        $user = User::where('email', $email)->first();

        if ($user && $user->verify === 'V') {
            // Clear the session if the user is verified
            session()->forget('pending_verification_email');
            return redirect()->route('login')->with('success', 'Your account has been verified. Please log in.');
        }
        $title = 'Evaluation Profile';
        // Pass user data to the evaluation profile view
        return view('evaluation-profile', compact('user', 'title'));
    }

    public function aboutPage()
    {
        return view('all/about', [
            'title' => 'About-Us',
        ]);
    }
    public function contactPage()
    {
        return view('all/contact', [
            'title' => 'Contact-Us',
        ]);
    }
    public function faqPage()
    {
        return view('all/faq', [
            'title' => 'FAQ',
        ]);
    }
    public function helpPage()
    {
        return view('all/help', [
            'title' => 'Help Center',
        ]);
    }
    public function termsPage()
    {
        return view('all/terms', [
            'title' => 'Terms',
        ]);
    }
    public function privacyPage()
    {
        return view('all/privacy', [
            'title' => 'Privacy',
        ]);
    }
}
