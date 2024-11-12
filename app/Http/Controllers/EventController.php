<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class EventController extends Controller
{
    public function index()
    {
        return view('dashboard/events/index');
    }
    public function detail($id)
    {
        return view('dashboard/events/detail');
    }
    public function participants()
    {
        return view('dashboard/events/view-participants');
    }

    public function addSport(Request $request)
    {   
        if($request->ismethod('get')){
            return view('dashboard/events/add-sport');
        }
         // Validasi input
        $request->validate([
            'sport_type' => 'required|string',
        ]);

        // Simpan sport_type di session sementara
        session(['sport_type' => $request->sport_type]);

        // Redirect ke halaman kedua
        return redirect()->route('dashboard-event-add-map');
    }


    public function addMap(Request $request)
    {
        if($request->ismethod('get')){
            return view('dashboard/events/add-map');
        }
         // Validasi input
        $request->validate([
            'latitude' => 'required|string',
            'longitude' => 'required|string',
        ]);

        // Simpan sport_type di session sementara
        session(['latitude' => $request->latitude]);
        session(['longitude' => $request->longitude]);

        // Redirect ke halaman kedua
        return redirect()->route('dashboard-event-add');
    }

    public function addEvent()
    {
        return view('dashboard/events/add-event');
    }
    
    public function storeEvent(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_host' => 'required|string|max:255',
            'event_name' => 'required|string|max:255',
            'day' => 'required|integer|between:1,31',
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|between:' . now()->year . ',' . (now()->year + 10),
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'max_participants' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'description' => 'required|string|max:1000',
            'event_photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Max file size 2MB
        ], [
            'event_host.required' => 'Event host is required.',
            'event_name.required' => 'Event name is required.',
            'start_time.date_format' => 'Start time must be in the format HH:MM.',
            'end_time.after' => 'End time must be after start time.',
            'event_photo.image' => 'Event photo must be an image file.',
        ]);
    
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
    
        // Mendapatkan sport_type dan koordinat dari session
        $sport_type = session('sport_type');
        $latitude = session('latitude');
        $longitude = session('longitude');
    
        // Membuat tanggal event dari year, month, dan day menggunakan Carbon
        $date_of_event = Carbon::create($request->year, $request->month, $request->day)->format('Y-m-d');
    
        // Menyimpan file foto event ke storage
        if ($request->hasFile('event_photo')) {
            $photoPath = $request->file('event_photo')->store('event_photos', 'public');
        }
    
        // Menyimpan data event ke database
        Event::create([
            'sport_organizer_id' => Auth::user()->id,
            'event_host' => $request->event_host,
            'event_name' => $request->event_name,
            'date_of_event' => $date_of_event,
            'time_of_event' => "{$request->start_time} - {$request->end_time}",
            'max_participants' => $request->max_participants,
            'fee' => $request->fee,
            'description' => $request->description,
            'event_photo' => $photoPath ?? null,
            'sport_type' => $sport_type,
            'latitude' => $latitude,
            'longitude' => $longitude,
        ]);
    
        return redirect()->route('dashboard.events')->with('success', 'Event successfully created!');
    }
    

    public function eventVerify()
    {
        $data = [
            'title' => 'Event',
            'titlePage' => 'event',
            'username' => 'Managers',
        ];
        return view('dashboard/manager/event', $data);
    }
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
