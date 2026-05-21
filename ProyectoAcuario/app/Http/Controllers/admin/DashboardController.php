<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Ticket;
use App\Models\Exhibition;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $thisMonth = now()->startOfMonth();

        // Estadísticas del día
        $stats = [
            'bookings_today' => Booking::whereDate('created_at', $today)->count(),
            // 🛠️ CORREGIDO: 'timeSlot' a 'timeSlot' si en Ticket usas CamelCase (revisa si tu relación en Ticket es con S mayúscula)
            'tickets_sold_today' => Ticket::whereHas('timeSlot', fn($q) => $q->where('date', $today))->count(),
            'revenue_today' => Booking::whereDate('created_at', $today)
                ->where('payment_status', 'paid')
                ->sum('total_amount'),
            'visitors_today' => Ticket::whereHas('timeSlot', fn($q) => $q->where('date', $today))
                ->where('is_used', true)
                ->count(),
        ];

        // Estadísticas del mes
        $stats['bookings_month'] = Booking::whereDate('created_at', '>=', $thisMonth)->count();
        $stats['revenue_month'] = Booking::whereDate('created_at', '>=', $thisMonth)
            ->where('payment_status', 'paid')
            ->sum('total_amount');

        // Total de usuarios
        $stats['total_customers'] = User::where('role', 'customer')->count();

        // Reservas recientes
        $recentBookings = Booking::with(['user', 'tickets'])
            ->latest()
            ->limit(10)
            ->get();

        // Ocupación por exhibición (hoy)
        // 🛠️ CORREGIDO: Se quitó el "as today_slots" del with() porque rompía Eloquent.
        // Ahora se cargan los 'timeSlots' filtrados por hoy correctamente.
        $exhibitionsOccupancy = Exhibition::with([
            'timeSlots' => fn($q) => $q->where('date', $today)
        ])
        ->withCount([
            'timeSlots as total_slots', // 🛠️ CORREGIDO: S mayúscula
            'timeSlots as available_slots' => fn($q) => $q->where('status', 'available') // 🛠️ CORREGIDO: S mayúscula
        ])
        ->where('is_active', true)
        ->get();

        return view('admin.dashboard', compact('stats', 'recentBookings', 'exhibitionsOccupancy'));
    }
}