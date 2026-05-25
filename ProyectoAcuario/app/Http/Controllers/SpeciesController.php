<?php

namespace App\Http\Controllers;

use App\Models\Species;
use App\Models\Exhibition; // Necesario para los desplegables de hábitats
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SpeciesController extends Controller
{
    // ==========================================
    // VISTAS PÚBLICAS (Para los visitantes)
    // ==========================================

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

    // ==========================================
    // VISTAS DE ADMINISTRACIÓN (Panel de Control)
    // ==========================================

    // Listado exclusivo para el administrador
    public function adminIndex()
    {
        $species = Species::with('exhibition')->orderBy('common_name')->paginate(15);
        return view('admin.species.index', compact('species'));
    }

    // Formulario de creación
    public function create()
    {
        $exhibitions = Exhibition::orderBy('name')->get();
        return view('admin.species.create', compact('exhibitions'));
    }

    // Guardar la nueva especie
    public function store(Request $request)
{
    $validated = $request->validate([
        'common_name' => 'required|string|max:255',
        'scientific_name' => 'required|string|max:255',
        'exhibition_id' => 'required|exists:exhibitions,id',
        'conservation_status' => 'nullable|string|max:100',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    if ($request->hasFile('image')) {
        // Guardamos en la columna 'image' tal como dice tu migración
        $path = $request->file('image')->store('species', 'public');
        $validated['image'] = $path; 
    }

    Species::create($validated);

    return redirect()->route('admin.species.index')
        ->with('success', 'Especie añadida al catálogo exitosamente.');
}

    // Formulario de edición
    public function edit($id)
    {
        $species = Species::findOrFail($id);
        $exhibitions = Exhibition::orderBy('name')->get();
        return view('admin.species.edit', compact('species', 'exhibitions'));
    }

    // Actualizar la especie
    public function update(Request $request, $id)
{
    $species = Species::findOrFail($id);

    $validated = $request->validate([
        'common_name' => 'required|string|max:255',
        'scientific_name' => 'required|string|max:255',
        'exhibition_id' => 'required|exists:exhibitions,id',
        'conservation_status' => 'nullable|string|max:100',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    if ($request->hasFile('image')) {
        // Usamos la columna 'image'
        if ($species->image) {
            Storage::disk('public')->delete($species->image);
        }
        $path = $request->file('image')->store('species', 'public');
        $validated['image'] = $path;
    }

    $species->update($validated);

    return redirect()->route('admin.species.index')
        ->with('success', 'Ficha biológica actualizada correctamente.');
}

    // Eliminar especie
    public function destroy($id)
    {
        $species = Species::findOrFail($id);

        // Eliminar su foto del almacenamiento antes de borrar el registro
        if ($species->image_path) {
            Storage::disk('public')->delete($species->image_path);
        }

        $species->delete();

        return redirect()->route('admin.species.index')
            ->with('success', 'Especie removida del catálogo.');
    }
}