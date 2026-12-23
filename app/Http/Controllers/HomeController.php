<?php

namespace App\Http\Controllers;

use App\Models\Event;

class HomeController extends Controller
{
    public function index()
    {
        $events = Event::with('category')
            ->whereDate('event_date', '>=', today())
            ->orderBy('event_date')
            ->take(3)
            ->get();

        return view('home', compact('events'));
    }
}