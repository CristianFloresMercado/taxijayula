<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destino;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DestinoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $destino = Destino::all(); // Obtener todos los destinos
        return view('admin.destino.index', compact('destino'));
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
        $data = $request->validate([
            'lugar_salida' => 'required|string|max:255',
            'lugar_llegada' => 'required|string|max:255',
            'tiempoestimado' => 'nullable',
            'preciodiurno' => 'nullable|numeric',
            'precionocturno' => 'nullable|numeric',
            'preciodelivery' => 'nullable|numeric',
            'foto_salida' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'foto_llegada' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'mapa' => 'nullable|string'
        ]);

        $data['user_id'] = Auth::id(); // Asignar el ID del usuario autenticado
        // Subida de fotos
        if($request->hasFile('foto_salida')){
            $data['foto_salida'] = $request->file('foto_salida')->store('destinos','public');
        }
        if($request->hasFile('foto_llegada')){
            $data['foto_llegada'] = $request->file('foto_llegada')->store('destinos','public');
        }

        Destino::create($data);

        return redirect()->back()->with('success', 'Destino creado correctamente');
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
    public function update(Request $request, Destino $destino)
    {
        $data = $request->validate([
            'lugar_salida' => 'required|string|max:255',
            'lugar_llegada' => 'required|string|max:255',
            'tiempoestimado' => 'nullable',
            'preciodiurno' => 'nullable|numeric',
            'precionocturno' => 'nullable|numeric',
            'preciodelivery' => 'nullable|numeric',
            'foto_salida' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'foto_llegada' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'mapa' => 'nullable|string',
        ]);

        // Fotos
        if($request->hasFile('foto_salida')){
            if($destino->foto_salida){
                Storage::disk('public')->delete($destino->foto_salida);
            }
            $data['foto_salida'] = $request->file('foto_salida')->store('destinos','public');
        }

        if($request->hasFile('foto_llegada')){
            if($destino->foto_llegada){
                Storage::disk('public')->delete($destino->foto_llegada);
            }
            $data['foto_llegada'] = $request->file('foto_llegada')->store('destinos','public');
        }

        $destino->update($data);

        return redirect()->back()->with('success', 'Destino actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Destino $destino)
    {
        if($destino->foto_salida){
            Storage::disk('public')->delete($destino->foto_salida);
        }
        if($destino->foto_llegada){
            Storage::disk('public')->delete($destino->foto_llegada);
        }

        $destino->delete();

        return redirect()->back()->with('success', 'Destino eliminado correctamente');
    }

}
