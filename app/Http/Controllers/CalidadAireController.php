<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalidadAireController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(\App\Models\CalidadAire::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sensor_id' => 'required|string',
            'pm25' => 'nullable|numeric',
            'pm10' => 'nullable|numeric',
            'co2' => 'nullable|numeric',
            'voc' => 'nullable|numeric',
        ]);

        $calidad = \App\Models\CalidadAire::create($validated);

        return response()->json($calidad, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = \App\Models\CalidadAire::find($id);
        if (!$item) {
            return response()->json(['error' => 'No encontrado'], 404);
        }
        return response()->json($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Opcional: implementar si se necesita
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Opcional: implementar si se necesita
    }
}
