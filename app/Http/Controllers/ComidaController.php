<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ComidaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Traemos todas las comidas con su respectivo tipo de comida (Eager Loading para optimizar)
        $comidas = \App\Models\Comida::with('tipo')->get();
        
        return view('comidas.index', compact('comidas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Traemos las categorías que insertamos con Tinker
        $tipos = \App\Models\TipoComida::all();
        
        return view('comidas.create', compact('tipos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validaciones estrictas
        $request->validate([
            'nombre_comida' => 'required|string|max:100',
            // Validamos que el ID de la categoría realmente exista en nuestra tabla tb_tipo_comidas
            'id_tipo_comida' => 'required|exists:tb_tipo_comidas,id_tipo_comida',
            'costo' => 'required|numeric|min:0',
            'detalle_comida' => 'nullable|string'
        ], [
            // Mensajes personalizados
            'nombre_comida.required' => 'Debes ingresar el nombre del platillo.',
            'nombre_comida.max' => 'El nombre no puede exceder los 100 caracteres.',
            'costo.min' => 'El costo no puede ser un número negativo.'
        ]);

        // 2. Guardar en la base de datos
        \App\Models\Comida::create($request->all());

        // 3. Redirigir con mensaje de éxito (Success)
        return redirect()->route('comidas.index')->with('success', '¡Platillo agregado al menú con éxito!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Buscamos el platillo por nuestra llave primaria personalizada
        $comida = \App\Models\Comida::findOrFail($id);
        
        // Traemos las categorías de nuevo para el menú desplegable
        $tipos = \App\Models\TipoComida::all();
        
        return view('comidas.edit', compact('comida', 'tipos'));
    }

    public function update(Request $request, string $id)
    {
        // 1. Validamos los datos exactamente igual que al crear
        $request->validate([
            'nombre_comida' => 'required|string|max:100',
            'id_tipo_comida' => 'required|exists:tb_tipo_comidas,id_tipo_comida',
            'costo' => 'required|numeric|min:0',
            'detalle_comida' => 'nullable|string'
        ]);

        // 2. Buscamos el platillo y lo actualizamos
        $comida = \App\Models\Comida::findOrFail($id);
        $comida->update($request->all());

        // 3. Regresamos con mensaje de éxito
        return redirect()->route('comidas.index')->with('success', '¡Platillo actualizado correctamente en el menú!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Buscamos el platillo y lo eliminamos de la base de datos
        $comida = \App\Models\Comida::findOrFail($id);
        $comida->delete();

        // Regresamos con mensaje de confirmación
        return redirect()->route('comidas.index')->with('success', '¡Platillo eliminado del menú!');
    }
}
