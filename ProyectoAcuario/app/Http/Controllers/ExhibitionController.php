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
     * Muestra el detalle de una exhibición (Tanque de Tiburones, etc.)
     */
    public function show($slug)
    {
        $exhibition = Exhibition::where('slug', $slug)
            ->where('is_active', true)
            ->with([
                'species', // Cargar especies de ese tanque
                'reviews' => function ($query) {
                    $query->where('is_approved', true)->latest()->limit(5); // Solo reseñas aprobadas
                }
            ])
            ->firstOrFail();

        return view('exhibitions.show', compact('exhibition'));
    }
}