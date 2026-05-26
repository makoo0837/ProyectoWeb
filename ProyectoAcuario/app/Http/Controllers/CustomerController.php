<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function bookings(Request $request)
    {
        $bookings = Booking::where('user_id', $request->user()->id)
            ->with(['tickets.timeSlot.exhibition'])
            ->latest()
            ->paginate(10);

        return view('customer.bookings', compact('bookings'));
    }
}
