<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Ticket;
use App\Models\Exhibition;
use App\Models\Species;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    private function parseRange(Request $request): array
    {
        $from = $request->from ?? now()->startOfMonth()->toDateString();
        $to   = $request->to   ?? now()->toDateString();
        // Ensure from <= to
        if ($from > $to) [$from, $to] = [$to, $from];
        return [$from, $to];
    }

    private function buildData(string $from, string $to): array
    {
        $toEnd = $to . ' 23:59:59';

        $totalBookings = Booking::whereBetween('created_at', [$from, $toEnd])->count();
        $totalRevenue  = Booking::whereBetween('created_at', [$from, $toEnd])
                            ->where('payment_status', 'paid')->sum('total_amount');
        $totalTickets  = Ticket::whereHas('timeSlot', fn($q) => $q->whereBetween('date', [$from, $to]))->count();
        $totalVisitors = Ticket::whereHas('timeSlot', fn($q) => $q->whereBetween('date', [$from, $to]))
                            ->where('is_used', true)->count();

        $bookingsByStatus = Booking::whereBetween('created_at', [$from, $toEnd])
            ->select('status', DB::raw('COUNT(*) as count'), DB::raw('SUM(total_amount) as total'))
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $exhibitionStats = Exhibition::select('id', 'name', 'is_active')
            ->with(['timeSlots' => fn($q) => $q->whereBetween('date', [$from, $to])->with('tickets')])
            ->get()
            ->map(function ($ex) {
                $tickets = $ex->timeSlots->flatMap->tickets;
                return [
                    'name'     => $ex->name,
                    'active'   => $ex->is_active,
                    'slots'    => $ex->timeSlots->count(),
                    'tickets'  => $tickets->count(),
                    'revenue'  => $tickets->sum('price_paid'),
                    'visitors' => $tickets->where('is_used', true)->count(),
                ];
            })
            ->filter(fn($ex) => $ex['slots'] > 0)
            ->sortByDesc('revenue')
            ->values();

        $dailyTrend = Booking::whereBetween('created_at', [$from, $toEnd])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        $recentBookings = Booking::with('user')
            ->whereBetween('created_at', [$from, $toEnd])
            ->latest()
            ->limit(100)
            ->get();

        $speciesByStatus = Species::select('conservation_status', DB::raw('COUNT(*) as count'))
            ->groupBy('conservation_status')
            ->orderBy('conservation_status')
            ->get();

        $totalSpecies    = Species::count();
        $totalCustomers  = User::where('role', 'customer')->count();

        return compact(
            'totalBookings', 'totalRevenue', 'totalTickets', 'totalVisitors',
            'bookingsByStatus', 'exhibitionStats', 'dailyTrend',
            'recentBookings', 'speciesByStatus', 'totalSpecies', 'totalCustomers'
        );
    }

    public function index(Request $request)
    {
        [$from, $to] = $this->parseRange($request);
        $data = $this->buildData($from, $to);

        return view('admin.reports.index', array_merge($data, compact('from', 'to')));
    }

    public function downloadCsv(Request $request)
    {
        [$from, $to] = $this->parseRange($request);
        $data = $this->buildData($from, $to);

        $filename = 'reporte_acuario_' . str_replace('-', '', $from) . '_' . str_replace('-', '', $to) . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($data, $from, $to) {
            $f = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($f, "\xEF\xBB\xBF");

            fputcsv($f, ['REPORTE ACUARIO KAIYO']);
            fputcsv($f, ['Período', $from . ' a ' . $to]);
            fputcsv($f, ['Generado', now()->format('d/m/Y H:i')]);
            fputcsv($f, []);

            // --- Resumen ---
            fputcsv($f, ['=== RESUMEN GENERAL ===']);
            fputcsv($f, ['Métrica', 'Valor']);
            fputcsv($f, ['Total Reservas', $data['totalBookings']]);
            fputcsv($f, ['Total Ingresos (pagados)', '$' . number_format($data['totalRevenue'], 2)]);
            fputcsv($f, ['Total Tickets Vendidos', $data['totalTickets']]);
            fputcsv($f, ['Visitantes Confirmados (QR escaneado)', $data['totalVisitors']]);
            fputcsv($f, ['Clientes Registrados', $data['totalCustomers']]);
            fputcsv($f, ['Total Especies en Catálogo', $data['totalSpecies']]);
            fputcsv($f, []);

            // --- Reservas por estado ---
            fputcsv($f, ['=== RESERVAS POR ESTADO ===']);
            fputcsv($f, ['Estado', 'Cantidad', 'Monto Total']);
            $statusLabels = [
                'pending'   => 'Pendiente',
                'confirmed' => 'Confirmada',
                'completed' => 'Completada',
                'cancelled' => 'Cancelada',
            ];
            foreach ($statusLabels as $key => $label) {
                $row = $data['bookingsByStatus']->get($key);
                fputcsv($f, [$label, $row ? $row->count : 0, '$' . number_format($row ? $row->total : 0, 2)]);
            }
            fputcsv($f, []);

            // --- Exhibiciones ---
            fputcsv($f, ['=== RENDIMIENTO POR EXHIBICIÓN ===']);
            fputcsv($f, ['Exhibición', 'Franjas Horarias', 'Tickets Vendidos', 'Ingresos', 'Visitantes (QR)']);
            foreach ($data['exhibitionStats'] as $ex) {
                fputcsv($f, [
                    $ex['name'],
                    $ex['slots'],
                    $ex['tickets'],
                    '$' . number_format($ex['revenue'], 2),
                    $ex['visitors'],
                ]);
            }
            fputcsv($f, []);

            // --- Tendencia diaria ---
            fputcsv($f, ['=== TENDENCIA DIARIA DE RESERVAS ===']);
            fputcsv($f, ['Fecha', 'Reservas', 'Ingresos']);
            foreach ($data['dailyTrend'] as $day) {
                fputcsv($f, [$day->date, $day->count, '$' . number_format($day->revenue, 2)]);
            }
            fputcsv($f, []);

            // --- Detalle de reservas ---
            fputcsv($f, ['=== DETALLE DE RESERVAS ===']);
            fputcsv($f, ['Código', 'Nombre Visitante', 'Email', 'Teléfono', 'Fecha Reserva', 'Estado', 'Pago', 'Total']);
            foreach ($data['recentBookings'] as $b) {
                fputcsv($f, [
                    $b->booking_code,
                    $b->visitor_name,
                    $b->visitor_email,
                    $b->visitor_phone ?? '-',
                    $b->created_at->format('d/m/Y H:i'),
                    $statusLabels[$b->status] ?? $b->status,
                    $b->payment_status === 'paid' ? 'Pagado' : 'Pendiente',
                    '$' . number_format($b->total_amount, 2),
                ]);
            }
            fputcsv($f, []);

            // --- Especies ---
            fputcsv($f, ['=== ESPECIES POR ESTADO DE CONSERVACIÓN ===']);
            fputcsv($f, ['Estado IUCN', 'Cantidad de Especies']);
            foreach ($data['speciesByStatus'] as $sp) {
                fputcsv($f, [$sp->conservation_status ?: 'Sin clasificar', $sp->count]);
            }

            fclose($f);
        };

        return response()->streamDownload($callback, $filename, $headers);
    }
}
