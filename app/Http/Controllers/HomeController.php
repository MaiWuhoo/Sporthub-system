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
    public function index()
    {
        return view('home');
    }

    // public function homeDash(Request $request)
    // {
    //     // Menangkap parameter pencarian
    //     $searchTerm = $request->input('search_event');
    //     $place = $request->input('place');
    //     $time = $request->input('time');
    //     $limit = $request->input('limit', 3); // Default ambil 3 event
    //     $offset = $request->input('offset', 0); // Default mulai dari 0

    //     // Query dasar untuk event yang belum dimulai
    //     $eventsQuery = Event::where('date_of_event', '>', Carbon::now());

    //     // Jika ada pencarian berdasarkan nama event
    //     if ($searchTerm) {
    //         $eventsQuery = $eventsQuery->where('event_name', 'like', '%' . $searchTerm . '%');
    //     }

    //     // Jika ada pencarian berdasarkan tempat
    //     if ($place) {
    //         $eventsQuery = $eventsQuery->where('address', 'like', '%' . $place . '%');
    //     }

    //     // Jika ada pencarian berdasarkan waktu
    //     if ($time) {
    //         $eventsQuery = $eventsQuery->where('start_time', 'like', '%' . $time . '%');
    //     }

    //     // Tambahkan limit dan offset
    //     $events = $eventsQuery->offset($offset)->limit($limit)->get();

    //     // Menambahkan jumlah peserta ke setiap event
    //     foreach ($events as $event) {
    //         $event->participants_count = $event->participants()->count();
    //     }

    //     // Cek jika tidak ada event yang ditemukan (untuk pencarian awal saja)
    //     $message = '';
    //     if ($offset == 0 && $events->isEmpty()) {
    //         $message = 'Event not found. Please try again with different search criteria.';
    //     }

    //     // Kirim response JSON jika request melalui AJAX
    //     if ($request->ajax()) {
    //         return response()->json([
    //             'events' => $events,
    //         ]);
    //     }

    //     // Kirim data ke view
    //     return view('dashboard.home', compact('events', 'message'));
    // }

    public function homeDash(Request $request)
    {
        // Menangkap parameter filter dan pencarian
        $searchTerm = $request->input('search_event'); // Nama event
        $place = $request->input('place'); // Lokasi
        $time = $request->input('time'); // Waktu
        $dayType = $request->input('day_type'); // Weekdays atau Weekend
        $sportType = $request->input('sport_type'); // Jenis olahraga
        $limit = $request->input('limit', 3); // Default ambil 3 event
        $offset = $request->input('offset', 0); // Default mulai dari 0

        // Query dasar untuk event yang belum dimulai
        $eventsQuery = Event::where('date_of_event', '>', Carbon::now());

        // Filter berdasarkan pencarian nama event
        if ($searchTerm) {
            $eventsQuery = $eventsQuery->where('event_name', 'like', '%' . $searchTerm . '%');
        }

        // Filter berdasarkan lokasi
        if ($place) {
            $eventsQuery = $eventsQuery->where('address', 'like', '%' . $place . '%');
        }

        // Filter berdasarkan waktu
        if ($time) {
            $eventsQuery = $eventsQuery->where('start_time', 'like', '%' . $time . '%');
        }

        // Filter berdasarkan Weekdays atau Weekend
        if ($dayType) {
            $eventsQuery = $eventsQuery->where(function ($query) use ($dayType) {
                if ($dayType == 'weekdays') {
                    $query->whereRaw('DAYOFWEEK(date_of_event) BETWEEN 2 AND 6'); // Senin-Jumat
                } elseif ($dayType == 'weekend') {
                    $query->whereRaw('DAYOFWEEK(date_of_event) IN (1, 7)'); // Sabtu-Minggu
                }
            });
        }

        // Filter berdasarkan Sport Type
        if ($sportType) {
            $eventsQuery = $eventsQuery->where('sport_type', $sportType);
        }

        // Tambahkan limit dan offset
        $events = $eventsQuery->offset($offset)->limit($limit)->get();

        // Menambahkan jumlah peserta ke setiap event
        foreach ($events as $event) {
            $event->participants_count = $event->participants()->count();
        }

        // Sport types untuk dropdown
        $sportTypes = Event::select('sport_type')->distinct()->pluck('sport_type');

        // Cek jika tidak ada event yang ditemukan (untuk pencarian awal saja)
        $message = '';
        if ($offset == 0 && $events->isEmpty()) {
            $message = 'Event not found. Please try again with different search criteria.';
        }

        // Kirim response JSON jika request melalui AJAX
        if ($request->ajax()) {
            return response()->json([
                'events' => $events,
            ]);
        }

        // Kirim data ke view
        return view('dashboard.home', compact('events', 'sportTypes', 'message'));
    }


    // Load more
    public function loadMoreEvents(Request $request)
    {
        $offset = $request->get('offset', 0);
        $limit = 3; // Jumlah event yang ditampilkan setiap load more

        $events = Event::orderBy('date_of_event', 'asc') // Urutkan sesuai kebutuhan
            ->skip($offset)
            ->take($limit)
            ->get();

        return response()->json([
            'events' => $events
        ]);
    }
    

    public function informationPage($id)
    {
        $user = User::findOrFail($id);
        $sportEnthusiast = SportEnthusiast::where('user_id', $id)->first();

        return view('information-page', [
            'user' => $user,
            'sportEnthusiast' => $sportEnthusiast,
        ]);
    }


    public function submitInformationPage(Request $request, $id)
    {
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

        SportEnthusiast::updateOrCreate(
            ['user_id' => $id],
            [
                'fullname' => $request->fullname,
                'gender' => $request->gender,
                'date_birth' => $request->date_birth,
                'preferred_sport' => $request->preferred_sport,
                'address' => $request->address,
            ]
        );

        session(['pending_verification_email' => $request->email]);

        return redirect()->route('evaluation-profile')->with('success', 'Information updated successfully!');
    }



    public function evaluationProfile()
    {
        $email = session('pending_verification_email');

        // Debug: Periksa apakah email ada di sesi
        if (!$email) {
            return redirect()->route('sign-in')->with('error', 'Please register first.');
        }

        $user = User::where('email', $email)->first();

        if ($user && $user->verify === 'V') {
            session()->forget('pending_verification_email');
            return redirect()->route('login')->with('success', 'Your account has been verified. Please log in.');
        }

        return view('evaluation-profile', compact('user'));
    }
}
