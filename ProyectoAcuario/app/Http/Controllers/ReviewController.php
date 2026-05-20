<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Exhibition;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'exhibition_id' => 'required|exists:exhibitions,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500'
        ]);

        // Verificar que el usuario no haya reseñado ya esta exhibición
        $exists = Review::where('user_id', auth()->id())
                        ->where('exhibition_id', $request->exhibition_id)
                        ->exists();
        
        if ($exists) {
            return back()->withErrors(['review' => 'Ya has dejado una reseña para esta exhibición.']);
        }

        Review::create([
            'user_id' => auth()->id(),
            'exhibition_id' => $request->exhibition_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_approved' => false // Requiere moderación del admin
        ]);

        return back()->with('success', 'Gracias por tu reseña. Será publicada tras aprobación.');
    }
}