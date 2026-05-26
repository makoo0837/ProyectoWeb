<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Exhibition;
use App\Models\TimeSlot;
use Illuminate\Http\Request;

class TimeSlotController extends Controller
{
   
    public function index(Request $request)
    {
        $query = TimeSlot::with('exhibition');

        if ($request->filled('exhibition_id')) {
            $query->where('exhibition_id', $request->exhibition_id);
        }

        if ($request->filled('date')) {
            $query->where('date', $request->date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $timeSlots = $query->latest('date')->latest('time_start')->paginate(20);
        $exhibitions = Exhibition::where('is_active', true)->get();

        return view('admin.timeslots.index', compact('timeSlots', 'exhibitions'));
    }

    public function create()
    {
        $exhibitions = Exhibition::where('is_active', true)->get();
        
        return view('admin.timeslots.create', compact('exhibitions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'exhibition_id' => 'required|exists:exhibitions,id',
            'date' => 'required|date|after_or_equal:today',
            'time_start' => 'required',
            'time_end' => 'required|after:time_start',
            'status' => 'required|in:available,full,closed',
        ]);

        // Verificar que no exista duplicado
        $exists = TimeSlot::where('exhibition_id', $validated['exhibition_id'])
            ->where('date', $validated['date'])
            ->where('time_start', $validated['time_start'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['time_start' => 'Esta franja horaria ya existe para esta fecha']);
        }

        TimeSlot::create($validated);

        return redirect()->route('admin.timeslots.index')
            ->with('success', 'Franja horaria creada correctamente');
    }

    public function show(TimeSlot $timeSlot)
    {
        $timeSlot->load(['exhibition', 'tickets.booking']);
        
        return view('admin.timeslots.show', compact('timeSlot'));
    }

    public function edit(TimeSlot $timeSlot)
    {
        $exhibitions = Exhibition::where('is_active', true)->get();
        
        return view('admin.timeslots.edit', compact('timeSlot', 'exhibitions'));
    }

    public function update(Request $request, TimeSlot $timeSlot)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'time_start' => 'required',
            'time_end' => 'required|after:time_start',
            'status' => 'required|in:available,full,closed',
        ]);

        $timeSlot->update($validated);

        return redirect()->route('admin.timeslots.index')
            ->with('success', 'Franja horaria actualizada correctamente');
    }

    public function destroy(TimeSlot $timeSlot)
    {
        // Solo permitir eliminar si no tiene tickets vendidos
        if ($timeSlot->tickets_sold > 0) {
            return back()->withErrors(['delete' => 'No se puede eliminar: ya tiene tickets vendidos']);
        }

        $timeSlot->delete();

        return redirect()->route('admin.timeslots.index')
            ->with('success', 'Franja horaria eliminada correctamente');
    }

    /**
     * Generar franjas horarias automáticas para múltiples días
     */
    public function generateBulk(Request $request)
    {
        $mode = $request->input('generation_mode', 'range');

        $rules = [
            'exhibition_id'   => 'required|exists:exhibitions,id',
            'date_from'       => 'required|date|after_or_equal:today',
            'date_to'         => 'required|date|after_or_equal:date_from',
            'time_start'      => 'required',
            'interval'        => 'required|integer|min:15|max:480',
            'generation_mode' => 'required|in:range,count',
        ];

        if ($mode === 'range') {
            $rules['time_end'] = 'required|after:time_start';
        } else {
            $rules['slot_count'] = 'required|integer|min:1|max:100';
        }

        $validated = $request->validate($rules);

        $exhibition = Exhibition::findOrFail($validated['exhibition_id']);
        $interval   = (int) $validated['interval'];
        $cursor     = \Carbon\Carbon::createFromTimeString($validated['time_start']);

        $slots = [];

        if ($mode === 'count') {
            $count = (int) $validated['slot_count'];
            for ($i = 0; $i < $count; $i++) {
                $slotEnd = $cursor->copy()->addMinutes($interval);
                $slots[] = ['start' => $cursor->format('H:i:s'), 'end' => $slotEnd->format('H:i:s')];
                $cursor->addMinutes($interval);
            }
        } else {
            $dayEnd = \Carbon\Carbon::createFromTimeString($validated['time_end']);
            while ($cursor->copy()->addMinutes($interval)->lte($dayEnd)) {
                $slotEnd = $cursor->copy()->addMinutes($interval);
                $slots[] = ['start' => $cursor->format('H:i:s'), 'end' => $slotEnd->format('H:i:s')];
                $cursor->addMinutes($interval);
            }
        }

        if (empty($slots)) {
            return back()->withErrors(['time_start' => 'El rango horario no permite generar ninguna franja con ese intervalo.']);
        }

        $generated = 0;
        $skipped   = 0;

        foreach (\Carbon\CarbonPeriod::create($validated['date_from'], $validated['date_to']) as $date) {
            foreach ($slots as $slot) {
                $exists = TimeSlot::where('exhibition_id', $exhibition->id)
                    ->where('date', $date->toDateString())
                    ->where('time_start', $slot['start'])
                    ->exists();

                if (!$exists) {
                    TimeSlot::create([
                        'exhibition_id' => $exhibition->id,
                        'date'          => $date->toDateString(),
                        'time_start'    => $slot['start'],
                        'time_end'      => $slot['end'],
                        'tickets_sold'  => 0,
                        'status'        => 'available',
                    ]);
                    $generated++;
                } else {
                    $skipped++;
                }
            }
        }

        return redirect()->route('admin.timeslots.index')
            ->with('success', "Se generaron {$generated} franjas horarias ({$skipped} omitidas por duplicadas).");
    }

    /**
     * Cerrar una franja horaria (no permitir más reservas)
     */
    public function close(TimeSlot $timeSlot)
    {
        $timeSlot->update(['status' => 'closed']);
        
        return back()->with('success', 'Franja horaria cerrada');
    }

    /**
     * Abrir una franja horaria (permitir reservas)
     */
    public function open(TimeSlot $timeSlot)
    {
        $exhibition = $timeSlot->exhibition;
        $status = $timeSlot->tickets_sold >= $exhibition->capacity_max ? 'full' : 'available';
        
        $timeSlot->update(['status' => $status]);
        
        return back()->with('success', 'Franja horaria abierta');
    }
}