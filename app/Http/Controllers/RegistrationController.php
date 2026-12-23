<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;

class RegistrationController extends Controller
{
    public function index()
    {
        $registrations = Registration::with('event.category')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('registrations.index', compact('registrations'));
    }

    public function store(Event $event)
    {
        $existing = Registration::where('user_id', auth()->id())
            ->where('event_id', $event->id)
            ->first();

        if ($existing && $existing->status === 'registered') {
            return back()->with('error', 'You already registered for this event.');
        }

        $taken = $event->registrations()->where('status', 'registered')->count();

        if ($taken >= $event->capacity) {
            return back()->with('error', 'Sorry, this event is full.');
        }

        Registration::updateOrCreate(
            ['user_id' => auth()->id(), 'event_id' => $event->id],
            ['status' => 'registered']
        );

        return back()->with('success', 'You are registered. See you there!');
    }

    public function destroy(Registration $registration)
    {
        abort_if($registration->user_id !== auth()->id(), 403);

        $registration->update(['status' => 'cancelled']);

        return back()->with('success', 'Your registration is cancelled.');
    }
}