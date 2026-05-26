<?php

namespace App\Http\Controllers;

use App\Models\Exhibition;
use Illuminate\Http\Request;

class ExhibitionController extends Controller
{
    /**
     * Muestra el listado de exhibiciones (Homepage)
     */
    public function index()
    {
        // Solo traemos las activas, ordenadas
        $exhibitions = Exhibition::where('is_active', true)
            ->orderBy('display_order')
            ->get(); // O ->paginate(12) si son muchas

        return view('exhibitions.index', compact('exhibitions'));
    }

    /**
     * Muestra el detalle público de una exhibición con formulario de reserva.
     */
    public function show(string $slug)
    {
        $exhibition = Exhibition::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $exhibition->load('species');

        return view('exhibitions.show', compact('exhibition'));
    }
}