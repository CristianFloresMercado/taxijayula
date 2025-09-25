<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Compania;
use Illuminate\Http\Request;

class CompaniaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $compania = Compania::first(); // Solo la primera compañía
        return view('admin.compania.index', compact('compania'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         // Validación de los campos
        $request->validate([
            'nombre' => 'required|string|max:255',
            'historia' => 'nullable|string',
            'mision' => 'nullable|string',
            'vision' => 'nullable|string',
            'telefono' => 'nullable|string|max:15',
            'whatsapp' => 'nullable|string|max:15',
            'direccion' => 'nullable|string',
            'email' => 'nullable|email',
            'fotoequipo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'mapa' => 'nullable|string',
            'user_id' => 'required|exists:users,id', // Verificar si el usuario existe
        ]);

        // Subir la foto del equipo si se proporciona
        $fotoequipoPath = null;
        if ($request->hasFile('fotoequipo')) {
            // Almacenar la foto en el directorio 'fotos_equipo' en el almacenamiento público
            $fotoequipoPath = $request->file('fotoequipo')->store('fotos_equipo', 'public');
        }

        // Crear el registro en la base de datos
        Compania::create([
            'nombre' => $request->nombre,
            'historia' => $request->historia,
            'mision' => $request->mision,
            'vision' => $request->vision,
            'telefono' => $request->telefono,
            'whatsapp' => $request->whatsapp,
            'direccion' => $request->direccion,
            'email' => $request->email,
            'fotoequipo' => $fotoequipoPath,  // Almacenar la ruta de la foto
            'mapa' => $request->mapa,
            'user_id' => $request->user_id,  // Asumiendo que el campo user_id es obligatorio
        ]);

        // Redirigir de nuevo al formulario con un mensaje de éxito
        return redirect()->route('admin.compania.index')->with('success', 'Datos guardados exitosamente.');

       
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
