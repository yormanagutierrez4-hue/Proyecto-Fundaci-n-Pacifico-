<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmpleadoController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $cargo = $request->input('cargo');
        $rol = $request->input('rol');

        // Construimos la consulta con filtros avanzados
        $empleados = Empleado::query()
            ->when($search, function ($query, $search) {
                // Agrupamos el buscador de texto para que no interfiera con los otros filtros
                return $query->where(function($q) use ($search) {
                    $q->where('nombres_empleado', 'LIKE', "%{$search}%")
                      ->orWhere('apellidos_empleado', 'LIKE', "%{$search}%")
                      ->orWhere('email_empleado', 'LIKE', "%{$search}%");
                });
            })
            ->when($cargo, function ($query, $cargo) {
                return $query->where('cargo', $cargo);
            })
            ->when($rol, function ($query, $rol) {
                return $query->where('rol', $rol);
            })
            ->orderBy('id', 'asc')
            ->paginate(10); 

        return view('empleados.index', compact('empleados', 'search', 'cargo', 'rol'));
    }

    public function create()
    {
        // Seguridad: Solo administradores entran al formulario de creación
        if (auth()->user()->rol !== 'Administrador') {
            return redirect()->route('empleados.index')->with('error', 'No tienes permisos para registrar empleados.');
        }

        return view('empleados.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->rol !== 'Administrador') {
            return redirect()->route('empleados.index')->with('error', 'Acción no autorizada.');
        }

        $request->validate([
            'nombres_empleado'   => 'required|string|max:255',
            'apellidos_empleado' => 'required|string|max:255',
            'cedula'             => 'required|string|max:20|unique:empleado,cedula',
            'telefono'           => 'nullable|string|max:20',
            'email_empleado'     => 'required|email|max:255|unique:empleado,email_empleado',
            'cargo'              => 'required|string|max:100',
            'rol'                => 'required|string',
            'contrasena'         => 'required|string|min:8',
        ]);

        $data = $request->all();
        $data['contrasena'] = Hash::make($request->contrasena);

        Empleado::create($data);

        return redirect()->route('empleados.index')
            ->with('success', 'Empleado registrado y protegido exitosamente.');
    }

    public function show($id)
    {
        $empleado = Empleado::findOrFail($id);
        return view('empleados.show', compact('empleado'));
    }

    public function edit($id)
    {
        if (auth()->user()->rol !== 'Administrador') {
            return redirect()->route('empleados.index')->with('error', 'No tienes permisos para editar personal.');
        }

        $empleado = Empleado::findOrFail($id);
        return view('empleados.edit', compact('empleado'));
    }

    public function update(Request $request, $id)
    {
        // Seguridad trasera: Evita que manden peticiones HTTP PUT maliciosas
        if (auth()->user()->rol !== 'Administrador') {
            return redirect()->route('empleados.index')->with('error', 'Acción no autorizada.');
        }

        $empleado = Empleado::findOrFail($id);

        $request->validate([
            'nombres_empleado'   => 'required|string|max:255',
            'apellidos_empleado' => 'required|string|max:255',
            'cedula'             => 'required|string|max:20|unique:empleado,cedula,' . $id,
            'telefono'           => 'nullable|string|max:20',
            'email_empleado'     => 'required|email|max:255|unique:empleado,email_empleado,' . $id,
            'cargo'              => 'required|string|max:100',
            'rol'                => 'required|string',
            'contrasena'         => 'nullable|string|min:8', 
        ]);

        $datosActualizar = $request->except(['contrasena']);

        if ($request->filled('contrasena')) {
            $datosActualizar['contrasena'] = Hash::make($request->contrasena);
        }

        $empleado->update($datosActualizar);

        return redirect()->route('empleados.index')
            ->with('success', 'Datos del empleado actualizados correctamente.');
    }

    public function destroy($id)
    {
        // Seguridad trasera: Evita peticiones HTTP DELETE maliciosas
        if (auth()->user()->rol !== 'Administrador') {
            return redirect()->route('empleados.index')->with('error', 'No tienes permisos para eliminar registros.');
        }

        $empleado = Empleado::findOrFail($id);
        $empleado->delete(); 

        return redirect()->route('empleados.index')
            ->with('success', 'Empleado desincorporado correctamente.');
    }

    // =========================================================================
    // MÉTODOS DE LA PAPELERA
    // =========================================================================

    public function papelera()
    {
        if (auth()->user()->rol !== 'Administrador') {
            return redirect()->route('empleados.index')->with('error', 'Acceso denegado.');
        }

        // Trae solo los empleados que han sido eliminados de forma lógica (Soft Deletes)
        $empleadosEliminados = Empleado::onlyTrashed()->get();
        return view('empleados.papelera', compact('empleadosEliminados'));
    }

    public function restaurar($id)
    {
        if (auth()->user()->rol !== 'Administrador') abort(403);

        $empleado = Empleado::withTrashed()->findOrFail($id);
        $empleado->restore(); // Elimina el 'deleted_at' volviendo visible el registro

        return redirect()->route('empleados.papelera')->with('success', 'Empleado restaurado con éxito.');
    }

    public function destruir($id)
    {
        if (auth()->user()->rol !== 'Administrador') abort(403);

        $empleado = Empleado::withTrashed()->findOrFail($id);
        $empleado->forceDelete(); // Remueve permanentemente el registro físico de la base de datos

        return redirect()->route('empleados.papelera')->with('success', 'Registro eliminado permanentemente.');
    }

    // =========================================================================
    // PERFIL DE USUARIO
    // =========================================================================

    public function perfil()
    {
        $empleado = auth()->user();
        return view('empleados.perfil', compact('empleado'));
    }
}