<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Reservation;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'events' => Event::count(),
            'reservations' => Reservation::count(),
            'users' => User::count(),
        ];

        $upcomingEvents = Event::orderBy('starts_at')->take(5)->get();
        $latestReservations = Reservation::with('event')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'upcomingEvents', 'latestReservations'));
    }
}
