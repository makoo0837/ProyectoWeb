<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TicketController extends Controller
{
    /**
     * Valida si un QR es válido para entrar
     * Se llama vía AJAX o desde una vista de staff
     */
    public function validateQr(Request $request)
    {
        $request->validate(['qr_code' => 'required|string']);

        $ticket = Ticket::where('qr_code', $request->qr_code)->first();

        if (!$ticket) {
            return response()->json([
                'status' => 'error',
                'message' => 'Código QR no encontrado en el sistema.'
            ], 404);
        }

        // Validar si ya fue usado
        if ($ticket->is_used) {
            return response()->json([
                'status' => 'error',
                'message' => 'ESTE TICKET YA FUE USADO. Intento de reuso.',
                'used_at' => $ticket->used_at
            ], 403);
        }

        // Validar fecha (opcional: permitir entrada solo el día de hoy)
        // if ($ticket->timeSlot->date != now()->toDateString()) { ... }

        // Marcar como usado
        $ticket->update([
            'is_used' => true,
            'used_at' => now()
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Entrada Válida. Bienvenido al Acuario.',
            'details' => [
                'type' => $ticket->ticket_type,
                'exhibition' => $ticket->timeSlot->exhibition->name
            ]
        ]);
    }
}