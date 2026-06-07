<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use App\Models\Material;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    /**
     * Muestra la lista de proveedores.
     */
    public function index()
    {
        $proveedores = Proveedor::all();
        // Asegúrate de tener creada la carpeta 'proveedores' y el archivo 'index.blade.php'
        return view('proveedores.index', compact('proveedores'));
    }

    /**
     * Muestra el formulario para crear un nuevo proveedor.
     */
    public function create()
    {
        // Traemos los materiales para el select de tu interfaz
        $materiales = Material::all(); 
        
        return view('proveedores.create', compact('materiales'));
    }

    /**
     * Almacena un proveedor recién creado en la base de datos.
     */
    public function store(Request $request)
    {
        // 1. Unimos el RIF manualmente (Letra + Número)
        $rif_completo = $request->rif_letra . '-' . $request->rif_numero;
        
        // 2. Agregamos el RIF unido al request para que la validación lo vea
        $request->merge(['rif' => $rif_completo]);

        // 3. Validación de los datos
        $request->validate([
            'razon_social'       => 'required|string|max:255',
            // OJO: Usamos 'proveedores' en plural porque así se llama tu tabla en BD
            'rif'                => 'required|string|max:20|unique:proveedor,rif', 
            'telefono_proveedor' => 'required|string|max:50',
            'correo_proveedor'   => 'required|email|max:255',
            'direccion'          => 'required|string',
            'materiales'         => 'required|array|min:1', // Obliga a seleccionar al menos uno
        ]);

        // 4. Creación del proveedor con Eloquent
        Proveedor::create([
            'razon_social'       => $request->razon_social,
            'rif'                => $request->rif,
            'telefono_proveedor' => $request->telefono_proveedor,
            'correo_proveedor'   => $request->correo_proveedor,
            'direccion'          => $request->direccion,
        ]);

        /* * NOTA PARA EL FUTURO:
         * Como estás validando el arreglo 'materiales', más adelante aquí
         * deberás agregar la lógica para guardar esos materiales en tu 
         * tabla pivote (Proveedor_material).
         */

        // 5. Redirección con mensaje de éxito
        return redirect()->route('proveedores.index')
                        ->with('success', '¡Proveedor registrado exitosamente!');
    }
}