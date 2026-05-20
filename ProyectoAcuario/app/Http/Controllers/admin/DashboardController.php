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
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->check() || !auth()->user()->isAdmin()) {
                abort(403, 'Acceso exclusivo para administradores');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $today = now()->toDateString();
        $thisMonth = now()->startOfMonth();

        // Estadísticas del día
        $stats = [
            'bookings_today' => Booking::whereDate('created_at', $today)->count(),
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
        $exhibitionsOccupancy = Exhibition::with([
            'timeSlots as today_slots' => fn($q) => $q->where('date', $today)
        ])
        ->withCount([
            'timeSlots as total_slots',
            'timeSlots as available_slots' => fn($q) => $q->where('status', 'available')
        ])
        ->where('is_active', true)
        ->get();

        return view('admin.dashboard', compact('stats', 'recentBookings', 'exhibitionsOccupancy'));
    }
}