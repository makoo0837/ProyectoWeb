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
        $today     = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();
        $thisMonth = now()->startOfMonth();

        // Hoy
        $bookingsToday = Booking::whereDate('created_at', $today)->count();
        $ticketsToday  = Ticket::whereHas('timeSlot', fn($q) => $q->where('date', $today))->count();
        $revenueToday  = Booking::whereDate('created_at', $today)->where('payment_status', 'paid')->sum('total_amount');
        $visitorsToday = Ticket::whereHas('timeSlot', fn($q) => $q->where('date', $today))->where('is_used', true)->count();

        // Ayer
        $bookingsYest  = Booking::whereDate('created_at', $yesterday)->count();
        $ticketsYest   = Ticket::whereHas('timeSlot', fn($q) => $q->where('date', $yesterday))->count();
        $revenueYest   = Booking::whereDate('created_at', $yesterday)->where('payment_status', 'paid')->sum('total_amount');
        $visitorsYest  = Ticket::whereHas('timeSlot', fn($q) => $q->where('date', $yesterday))->where('is_used', true)->count();

        $stats = [
            'bookings_today'     => $bookingsToday,
            'tickets_sold_today' => $ticketsToday,
            'revenue_today'      => $revenueToday,
            'visitors_today'     => $visitorsToday,

            'bookings_month'     => Booking::whereDate('created_at', '>=', $thisMonth)->count(),
            'revenue_month'      => Booking::whereDate('created_at', '>=', $thisMonth)->where('payment_status', 'paid')->sum('total_amount'),
            'total_customers'    => User::where('role', 'customer')->count(),

            'trend_bookings'     => $this->trend($bookingsToday, $bookingsYest),
            'trend_tickets'      => $this->trend($ticketsToday, $ticketsYest),
            'trend_revenue'      => $this->trend($revenueToday, $revenueYest),
            'trend_visitors'     => $this->trend($visitorsToday, $visitorsYest),
        ];

        $recentBookings = Booking::with(['user', 'tickets'])->latest()->limit(10)->get();

        $exhibitionsOccupancy = Exhibition::with([
            'timeSlots' => fn($q) => $q->where('date', $today)
        ])
        ->withCount([
            'timeSlots as total_slots',
            'timeSlots as available_slots' => fn($q) => $q->where('status', 'available')
        ])
        ->where('is_active', true)
        ->get();

        return view('admin.dashboard', compact('stats', 'recentBookings', 'exhibitionsOccupancy'));
    }

    /**
     * Calcula dirección y etiqueta de tendencia respecto al día anterior.
     * direction: 'up' | 'down' | 'neutral'
     */
    private function trend(float $today, float $yesterday): array
    {
        if ($yesterday == 0 && $today == 0) {
            return ['direction' => 'neutral', 'label' => 'Sin datos ayer'];
        }

        if ($yesterday == 0) {
            return ['direction' => 'up', 'label' => 'Nuevo hoy'];
        }

        $pct = round((($today - $yesterday) / $yesterday) * 100);

        if ($pct > 0) {
            return ['direction' => 'up',      'label' => "+{$pct}% vs ayer"];
        } elseif ($pct < 0) {
            return ['direction' => 'down',    'label' => "{$pct}% vs ayer"];
        }

        return ['direction' => 'neutral', 'label' => 'Igual que ayer'];
    }
}
