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
        // Validasi inputan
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
            'event_photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Max file size 2MB
        ]);
    
        try {
            // Gabungkan tanggal yang dipilih (day, month, year) menjadi format Y-m-d
            $date_of_event = $request->year . '-' . str_pad($request->month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($request->day, 2, '0', STR_PAD_LEFT);
    
            // Simpan file foto event jika ada
            $photoPath = $request->hasFile('event_photo') ? $request->file('event_photo')->store('event_photos', 'public') : null;
    
            // Ambil data sport organizer yang terkait dengan user yang login
            $sportOrganizer = Auth::user()->sportOrganizer;
    
            // Dapatkan data tambahan dari session
            $sport_type = session('sport_type');
            $latitude = session('latitude');
            $longitude = session('longitude');
    
            // Simpan data event ke database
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
            return redirect()->route('dashboard-event-detail', ['id' => $event->id]);

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to create event: ' . $e->getMessage());
        }
    }
    

    public function evaluationEvent()
    {
        return view('evaluation-event');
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
