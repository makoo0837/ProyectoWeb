<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Exhibition;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ExhibitionController extends Controller
{
    public function index(Request $request)
    {
        $query = Exhibition::withCount(['timeSlots', 'species', 'reviews']);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->has('active') && $request->active !== '') {
            $query->where('is_active', (bool) $request->active);
        }

        $exhibitions = $query->orderBy('display_order')->paginate(10)->withQueryString();

        return view('admin.exhibitions.index', compact('exhibitions'));
    }

    public function create()
    {
        return view('admin.exhibitions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:exhibitions,slug',
            'description'      => 'required|string|max:500',
            'long_description' => 'nullable|string',
            'capacity_max'     => 'required|integer|min:1|max:500',
            'price_adult'      => 'required|numeric|min:0',
            'price_child'      => 'required|numeric|min:0',
            'price_senior'     => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'image_main'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'display_order'    => 'nullable|integer|min:0',
            'is_active'        => 'nullable|boolean',
        ]);

        // Asegurar booleano real (0 o 1)
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        // Auto-generar slug si viene vacío
        if (empty($validated['slug'])) {
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $counter = 1;
            while (Exhibition::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }
            $validated['slug'] = $slug;
        }

        // Manejo de la imagen
        if ($request->hasFile('image_main')) {
            $validated['image_main'] = $request->file('image_main')->store('exhibitions', 'public');
        }

        Exhibition::create($validated);

        return redirect()->route('admin.exhibitions.index')
            ->with('success', 'Exhibición creada correctamente');
    }

    public function show(Exhibition $exhibition)
    {
        // 🛠️ CORREGIDO: 'timeSlots' con S mayúscula para evitar errores al inspeccionar una exhibición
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
            'name'             => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:exhibitions,slug,' . $exhibition->id,
            'description'      => 'required|string|max:500',
            'long_description' => 'nullable|string',
            'capacity_max'     => 'required|integer|min:1|max:500',
            'price_adult'      => 'required|numeric|min:0',
            'price_child'      => 'required|numeric|min:0',
            'price_senior'     => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'image_main'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'display_order'    => 'nullable|integer|min:0',
            'is_active'        => 'nullable|boolean', // 🛠️ OPTIMIZADO: cambiado a nullable para manejar el switch correctamente
        ]);

        // 🛠️ CONTROLADO: Si el switch no se manda en el update, lo seteamos como 0 (desactivado)
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        // Subir nueva imagen si el usuario seleccionó una
        if ($request->hasFile('image_main')) {
            // Eliminar la imagen anterior del disco para no acumular basura
            if ($exhibition->image_main) {
                Storage::disk('public')->delete($exhibition->image_main);
            }
            
            $validated['image_main'] = $request->file('image_main')->store('exhibitions', 'public');
        }

        $exhibition->update($validated);

        return redirect()->route('admin.exhibitions.index')
            ->with('success', 'Exhibición actualizada correctamente');
    }

    public function destroy(Exhibition $exhibition)
    {
        // Soft delete conceptual: desactivar la exhibición
        $exhibition->update(['is_active' => false]);
        
        return redirect()->route('admin.exhibitions.index')
            ->with('success', 'Exhibición desactivada correctamente');
    }
}