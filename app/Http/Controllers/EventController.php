<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::with('category')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('speaker', 'like', "%{$search}%");
                });
            })
            ->when($request->category, function ($query, $category) {
                $query->where('category_id', $category);
            })
            ->orderBy('event_date')
            ->paginate(6)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('events.index', compact('events', 'categories'));
    }

    public function show(Event $event)
    {
        $event->load('category', 'user');

        $taken = $event->registrations()->where('status', 'registered')->count();

        $registration = null;
        if (auth()->check()) {
            $registration = $event->registrations()
                ->where('user_id', auth()->id())
                ->where('status', 'registered')
                ->first();
        }

        return view('events.show', compact('event', 'taken', 'registration'));
    }
}