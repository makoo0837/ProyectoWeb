<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Exhibition;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExhibitionController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->check() || !auth()->user()->isAdmin()) {
                abort(403);
            }
            return $next($request);
        });
    }

    public function index()
    {
        $exhibitions = Exhibition::withCount(['timeSlots', 'species', 'reviews'])
            ->orderBy('display_order')
            ->paginate(10);
        
        return view('admin.exhibitions.index', compact('exhibitions'));
    }

    public function create()
    {
        return view('admin.exhibitions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:exhibitions,slug',
            'description' => 'required|string|max:500',
            'long_description' => 'nullable|string',
            'capacity_max' => 'required|integer|min:1|max:500',
            'price_adult' => 'required|numeric|min:0',
            'price_child' => 'required|numeric|min:0',
            'price_senior' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'image_main' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        // Generar slug si no se proporciona
        if (empty($validated['slug'])) {
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $counter = 1;
            
            while (Exhibition::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            
            $validated['slug'] = $slug;
        }

        // Subir imagen principal
        if ($request->hasFile('image_main')) {
            $validated['image_main'] = $request->file('image_main')
                ->store('exhibitions', 'public');
        }

        Exhibition::create($validated);

        return redirect()->route('admin.exhibitions.index')
            ->with('success', 'Exhibición creada correctamente');
    }

    public function show(Exhibition $exhibition)
    {
        $exhibition->load(['timeSlots', 'species', 'reviews.user']);
        
        return view('admin.exhibitions.show', compact('exhibition'));
    }

    public function edit(Exhibition $exhibition)
    {
        return view('admin.exhibitions.edit', compact('exhibition'));
    }

    public function update(Request $request, Exhibition $exhibition)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:exhibitions,slug,' . $exhibition->id,
            'description' => 'required|string|max:500',
            'long_description' => 'nullable|string',
            'capacity_max' => 'required|integer|min:1|max:500',
            'price_adult' => 'required|numeric|min:0',
            'price_child' => 'required|numeric|min:0',
            'price_senior' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'image_main' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        // Subir nueva imagen si existe
        if ($request->hasFile('image_main')) {
            // Eliminar imagen anterior (opcional)
            if ($exhibition->image_main) {
                \Storage::disk('public')->delete($exhibition->image_main);
            }
            
            $validated['image_main'] = $request->file('image_main')
                ->store('exhibitions', 'public');
        }

        $exhibition->update($validated);

        return redirect()->route('admin.exhibitions.index')
            ->with('success', 'Exhibición actualizada correctamente');
    }

    public function destroy(Exhibition $exhibition)
    {
        // Soft delete: desactivar en lugar de eliminar
        $exhibition->update(['is_active' => false]);
        
        return redirect()->route('admin.exhibitions.index')
            ->with('success', 'Exhibición desactivada correctamente');
    }
}