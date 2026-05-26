<?php

namespace App\Http\Controllers;

use App\Models\Species;

class PageController extends Controller
{
    public function oceanLearn()
    {
        $species = Species::with('exhibition')
            ->orderBy('conservation_status')
            ->orderBy('common_name')
            ->get();

        return view('pages.ocean-learn', compact('species'));
    }
}
