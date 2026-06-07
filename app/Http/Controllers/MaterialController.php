<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function create()
    {
        return view('materiales.create');
    }

    public function store(Request $request)
    {
        // 1. Validamos los datos
        $request->validate([
            'nombre_material' => 'required|string|max:255',
            'marca'           => 'required|string|max:255',
            'modelo'          => 'required|string|max:255',
            'unidad_medida'   => 'required|string|max:50',
        ]);

        // 2. Guardamos en la BD
        Material::create($request->all());

        // 3. Redirigimos (podemos enviarlo directo a crear proveedor para agilizar tu flujo)
        return redirect()->route('proveedores.create')
                        ->with('success', '¡Material registrado! Ya puedes seleccionarlo en la lista.');
    }
}