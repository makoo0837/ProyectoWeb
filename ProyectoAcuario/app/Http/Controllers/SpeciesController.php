<?php

namespace App\Http\Controllers;

use App\Models\Species;
use Illuminate\Http\Request;

class SpeciesController extends Controller
{
    public function index()
    {
        $species = Species::orderBy('common_name')->paginate(12);
        return view('species.index', compact('species'));
    }

    public function show($id)
    {
        $species = Species::with('exhibition')->findOrFail($id);
        return view('species.show', compact('species'));
    }
}