<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Reservation;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $events = Event::orderBy('starts_at')->get();

        return view('welcome', compact('events'));
    }

    public function storeReservation(Request $request)
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'phone' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        Reservation::create($validated);

        return redirect('/')->with('success', 'Reserva enviada correctamente.');
    }
}
