<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with('event')->latest()->paginate(10);

        return view('admin.reservations.index', compact('reservations'));
    }

    public function create()
    {
        $events = Event::orderBy('starts_at')->get();

        return view('admin.reservations.create', compact('events'));
    }

    public function store(Request $request)
    {
        Reservation::create($this->validated($request));

        return redirect()->route('admin.reservations.index')->with('success', 'Reserva creada correctamente.');
    }

    public function edit(Reservation $reservation)
    {
        $events = Event::orderBy('starts_at')->get();

        return view('admin.reservations.edit', compact('reservation', 'events'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $reservation->update($this->validated($request));

        return redirect()->route('admin.reservations.index')->with('success', 'Reserva actualizada correctamente.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return redirect()->route('admin.reservations.index')->with('success', 'Reserva eliminada correctamente.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'phone' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
