<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
    public function addSport()
    {
        return view('dashboard/events/add-sport');
    }
    public function addMap()
    {
        return view('dashboard/events/add-map');
    }
    public function addEvent()
    {
        return view('dashboard/events/add-event');
    }
}
