<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\TimeSlot;
use App\Models\Ticket;
use App\Models\Exhibition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    /**
     * Procesa la compra de tickets
     */
    public function store(Request $request)
    {
        // Validar datos de entrada
        $validated = $request->validate([
            'time_slot_id' => 'required|exists:time_slots,id',
            'quantity_adult' => 'required|integer|min:0',
            'quantity_child' => 'required|integer|min:0',
            'quantity_senior' => 'required|integer|min:0',
            'visitor_name' => 'required|string|max:100',
            'visitor_email' => 'required|email|max:100',
            'visitor_phone' => 'nullable|string|max:20',
        ]);

        // Verificar que al menos compre una entrada
        if ($validated['quantity_adult'] + $validated['quantity_child'] + $validated['quantity_senior'] === 0) {
            return back()->withErrors(['quantity' => 'Debes seleccionar al menos una entrada.']);
        }

        // Usamos transacción para evitar que dos personas compren el último cupo al mismo tiempo
        try {
            return DB::transaction(function () use ($validated) {

            // 1. Bloquear el TimeSlot para lectura/escritura (Pessimistic Locking)
            $timeSlot = TimeSlot::where('id', $validated['time_slot_id'])->lockForUpdate()->firstOrFail();
            $exhibition = $timeSlot->exhibition;

            $totalTickets = $validated['quantity_adult'] + $validated['quantity_child'] + $validated['quantity_senior'];

            // 2. Validar cupo disponible
            $availableSpots = $exhibition->capacity_max - $timeSlot->tickets_sold;
            if ($totalTickets > $availableSpots) {
                throw new \Exception("Lo sentimos, solo quedan $availableSpots lugares disponibles para este horario.");
            }

            // 3. Calcular precio total
            $totalPrice = ($validated['quantity_adult'] * $exhibition->price_adult) +
                          ($validated['quantity_child'] * $exhibition->price_child) +
                          ($validated['quantity_senior'] * $exhibition->price_senior);

            // 4. Crear la Reserva (Booking)
            $booking = Booking::create([
                'user_id' => auth()->id(), // Puede ser null si es invitado
                'booking_code' => 'AQR-' . strtoupper(Str::random(6)), // Ej: AQR-X9Z2M1
                'total_amount' => $totalPrice,
                'status' => 'confirmed',
                'payment_status' => 'paid', // Simulamos pago inmediato
                'payment_method' => 'card', // O lo que venga del form
                'visitor_name' => $validated['visitor_name'],
                'visitor_email' => $validated['visitor_email'],
                'visitor_phone' => $validated['visitor_phone'],
                'booked_at' => now(),
            ]);

            // 5. Crear los Tickets individuales
            // Adultos
            for ($i = 0; $i < $validated['quantity_adult']; $i++) {
                Ticket::create([
                    'booking_id' => $booking->id,
                    'time_slot_id' => $timeSlot->id,
                    'ticket_type' => 'adult',
                    'price_paid' => $exhibition->price_adult,
                    'qr_code' => Str::uuid()->toString(), // Genera código único
                    'is_used' => false
                ]);
            }
            // Niños
            for ($i = 0; $i < $validated['quantity_child']; $i++) {
                Ticket::create([
                    'booking_id' => $booking->id,
                    'time_slot_id' => $timeSlot->id,
                    'ticket_type' => 'child',
                    'price_paid' => $exhibition->price_child,
                    'qr_code' => Str::uuid()->toString(),
                    'is_used' => false
                ]);
            }
            // Seniors
            for ($i = 0; $i < $validated['quantity_senior']; $i++) {
                Ticket::create([
                    'booking_id' => $booking->id,
                    'time_slot_id' => $timeSlot->id,
                    'ticket_type' => 'senior',
                    'price_paid' => $exhibition->price_senior,
                    'qr_code' => Str::uuid()->toString(),
                    'is_used' => false
                ]);
            }

            // 6. Actualizar el contador de vendidos
            $timeSlot->increment('tickets_sold', $totalTickets);
            if ($timeSlot->tickets_sold >= $exhibition->capacity_max) {
                $timeSlot->update(['status' => 'full']);
            }

            // 7. Redirigir a la vista de confirmación
            return redirect()->route('bookings.show', $booking)
                             ->with('success', '¡Compra exitosa! Aquí están tus entradas.');
            });
        } catch (\Exception $e) {
            return back()->withErrors(['quantity' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Muestra la confirmación de compra (con los QR)
     */
    public function show(Booking $booking)
    {
        $booking->load('tickets.timeSlot.exhibition');

        return view('bookings.show', compact('booking'));
    }

    /**
     * Cancela una reserva propia del usuario autenticado.
     */
    public function cancel(Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);

        if (!$booking->canBeCancelled()) {
            return back()->with('error', 'Esta reserva no puede cancelarse porque ya fue completada o está cancelada.');
        }

        DB::transaction(function () use ($booking) {
            $booking->load('tickets.timeSlot');

            foreach ($booking->tickets->groupBy('time_slot_id') as $slotId => $slotTickets) {
                $slot = $slotTickets->first()->timeSlot;
                $slot->decrement('tickets_sold', $slotTickets->count());
                if ($slot->status === 'full') {
                    $slot->update(['status' => 'available']);
                }
            }

            $booking->update(['status' => 'cancelled']);
        });

        return redirect()->route('customer.bookings')
            ->with('success', "Reserva {$booking->booking_code} cancelada correctamente.");
    }
}