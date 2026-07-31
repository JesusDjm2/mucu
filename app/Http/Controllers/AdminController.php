<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AdminController extends Controller
{
    public function index()
    {
        Gate::authorize('view-admin-panel');

        $events = Event::orderBy('starts_at')->get();
        $reservations = Reservation::with('event')->latest()->get();

        return view('admin.dashboard', compact('events', 'reservations'));
    }

    public function storeEvent(Request $request)
    {
        Gate::authorize('view-admin-panel');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'capacity' => ['required', 'integer', 'min:1'],
            'image_url' => ['nullable', 'url'],
        ]);

        Event::create($validated);

        return redirect('/admin')->with('success', 'Evento publicado correctamente.');
    }
}
