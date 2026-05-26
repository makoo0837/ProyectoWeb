<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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

    public function profile(Request $request)
    {
        $user = $request->user();
        $totalBookings = Booking::where('user_id', $user->id)->count();
        $bookings = Booking::where('user_id', $user->id)
            ->with(['tickets.timeSlot.exhibition'])
            ->latest()
            ->paginate(5, ['*'], 'bookings_page');

        return view('customer.profile', compact('user', 'totalBookings', 'bookings'));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $rules = [
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ];

        if ($request->filled('new_password')) {
            $rules['current_password'] = ['required', function ($attr, $value, $fail) use ($user) {
                if (!Hash::check($value, $user->password)) {
                    $fail('La contraseña actual no es correcta.');
                }
            }];
            $rules['new_password'] = 'required|string|min:8|confirmed';
        }

        $validated = $request->validate($rules);

        $user->name  = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;

        if ($request->filled('new_password')) {
            $user->password = Hash::make($validated['new_password']);
        }

        $user->save();

        return back()->with('success', 'Perfil actualizado correctamente.');
    }
}
