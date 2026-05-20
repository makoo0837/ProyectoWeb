<?php

namespace App\Http\Controllers;

use App\Models\Exhibition;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TimeslotController extends Controller
{
     /**
     * API: Obtener franjas disponibles para una fecha (AJAX)
     */
    public function index(Request $request, string $exhibitionSlug): JsonResponse
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
        ]);

        $exhibition = Exhibition::where('slug', $exhibitionSlug)->firstOrFail();
        
        $slots = $exhibition->timeSlots()
            ->where('date', $request->date)
            ->where('status', 'available')
            ->get()
            ->map(fn($slot) => [
                'id' => $slot->id,
                'time' => date('H:i', strtotime($slot->time_start)) . ' - ' . date('H:i', strtotime($slot->time_end)),
                'available' => $slot->getRemainingCapacity(),
                'total' => $exhibition->capacity_max,
                'price_adult' => $exhibition->price_adult,
                'price_child' => $exhibition->price_child,
                'price_senior' => $exhibition->price_senior,
            ]);

        return response()->json(['slots' => $slots]);
    }
}
