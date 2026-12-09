<?php

namespace App\Http\Controllers;

use App\Models\Booking;

class UserController extends Controller
{
    public function index()
    {
        $bookings = Booking::where('user_id', auth()->id())
        ->latest()
        ->get();

        return view('user.dashboard', compact('bookings'));
    }
}