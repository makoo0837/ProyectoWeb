<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Ticket;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'tickets']);

        // Filtros opcionales
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhere('visitor_name', 'like', "%{$search}%")
                  ->orWhere('visitor_email', 'like', "%{$search}%");
            });
        }

        $bookings = $query->latest()->paginate(20);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['tickets.timeSlot.exhibition', 'user']);
        
        return view('admin.bookings.show', compact('booking'));
    }

    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
            'payment_status' => 'required|in:pending,paid,refunded',
            'payment_method' => 'nullable|in:cash,card,transfer',
            'notes' => 'nullable|string|max:500',
        ]);

        $booking->update($validated);

        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', 'Reserva actualizada correctamente');
    }

    public function destroy(Booking $booking)
    {
        // Cancelar booking y liberar tickets
        if ($booking->status !== 'cancelled') {
            $affectedSlotIds = [];
            foreach ($booking->tickets as $ticket) {
                $ticket->timeSlot->decrement('tickets_sold');
                $affectedSlotIds[] = $ticket->time_slot_id;
            }

            // Actualizar el status de cada timeslot afectado
            foreach (array_unique($affectedSlotIds) as $slotId) {
                $slot = $booking->tickets->firstWhere('time_slot_id', $slotId)?->timeSlot;
                if ($slot && $slot->status !== 'closed') {
                    $slot->update(['status' => 'available']);
                }
            }
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Reserva cancelada correctamente');
    }

    // Método adicional: Confirmar reserva
    public function confirm(Booking $booking)
    {
        $booking->update([
            'status' => 'confirmed',
        ]);

        return back()->with('success', 'Reserva confirmada');
    }

    // Método adicional: Marcar como completada
    public function complete(Booking $booking)
    {
        $booking->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return back()->with('success', 'Reserva marcada como completada');
    }
}