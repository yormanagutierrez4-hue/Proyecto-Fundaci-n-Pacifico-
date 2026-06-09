<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrdenCompra;
use App\Models\DetalleOrden;
use App\Models\Proveedor;
use App\Models\Material;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; 
use Carbon\Carbon;

class OrdenCompraController extends Controller
{
    public function index()
    {
        $ordenes = OrdenCompra::with('proveedor')->orderBy('id', 'desc')->get();
        return view('compras.index_ordenes', compact('ordenes'));
    }

    public function create()
    {
        $proveedores = Proveedor::all();
        $materiales = Material::all();
        return view('compras.create', compact('proveedores', 'materiales'));
    }

    public function store(Request $request)
    {
        // 1. Validación de datos estricta
        $request->validate([
            'proveedor_id' => 'required|exists:proveedor,id', 
            'fecha_emision' => 'required|date',
            'terminos_condiciones' => 'nullable|string|max:1000',
            'documentacion_tecnica' => 'nullable|file|mimes:pdf,step,zip|max:10240', 
            'items' => 'required|array|min:1',
            'items.*.material_id' => 'required|exists:material,id',
            'items.*.cantidad' => 'required|numeric|min:1',
            'items.*.precio_unitario' => 'required|numeric|min:0.01',
            'total_orden' => 'required|numeric|min:0.10|max:99999999.99', 
        ], [
            // Mensajes personalizados para deslumbrar
            'total_orden.max' => 'El total de la orden excede el límite permitido por el sistema financiero (99 millones).',
            'total_orden.min' => 'El total de la orden debe ser mayor a cero.',
            'total_orden.numeric' => 'El monto total detectado no es un valor numérico válido.',
            'items.required' => 'Debe agregar al menos un material a la orden de compra.'
        ]);

        // 2. Cálculo del monto total acumulado (Seguridad: Recálculo en servidor)
        $total_orden = 0;
        foreach ($request->items as $item) {
            $total_orden += $item['cantidad'] * $item['precio_unitario'];
        }

        // Validación extra de seguridad: Evitar que el recálculo supere el límite de la BD
        if ($total_orden > 99999999.99) {
            return redirect()->back()
                ->withErrors(['total_orden' => 'La suma real de los materiales supera el límite permitido por el sistema.'])
                ->withInput();
        }

        // 3. Procesamiento seguro del archivo de condiciones técnicas
        $rutaArchivo = null;
        if ($request->hasFile('documentacion_tecnica')) {
            $rutaArchivo = $request->file('documentacion_tecnica')->store('ordenes_documentos', 'public');
        }

        $fecha = Carbon::parse($request->fecha_emision);
        $anioActual = $fecha->year;

        // 4. Autogeneración ULTRA SEGURA del código correlativo
        $query = OrdenCompra::where('anio_emision', $anioActual);

        // Si usas SoftDeletes en tu proyecto, esto evita que se dupliquen códigos
        if (in_array('Illuminate\Database\Eloquent\SoftDeletes', class_uses(OrdenCompra::class))) {
            $query->withTrashed();
        }

        // Ordenamos por ID desc (La última insertada físicamente siempre tendrá el ID más alto)
        $ultimaOrden = $query->orderBy('id', 'desc')->first();

        if ($ultimaOrden) {
            $ultimoNumero = (int) substr($ultimaOrden->codigo_orden, -4);
            $siguienteNumero = $ultimoNumero + 1;
        } else {
            $siguienteNumero = 1;
        }

        $codigo_orden = 'OC-' . $anioActual . '-' . str_pad($siguienteNumero, 4, '0', STR_PAD_LEFT);

        DB::beginTransaction();

        try {
            // 5. Creación de la cabecera
            $orden = OrdenCompra::create([
                'codigo_orden' => $codigo_orden,
                'fecha_emision' => $request->fecha_emision,
                'dia_emision' => $fecha->day,
                'mes_emision' => $fecha->month,
                'anio_emision' => $fecha->year,
                'total_orden' => $total_orden, // Guardamos el recalculado seguro
                'estado_orden' => 'Emitida',
                'terminos_condiciones' => $request->terminos_condiciones,
                'documentacion_tecnica' => $rutaArchivo,
                'empleado_id' => Auth::id() ?? 1, 
                'proveedor_id' => $request->proveedor_id,
            ]);

            // 6. Registro de ítems 
            foreach ($request->items as $item) {
                DetalleOrden::create([
                    'orden_id' => $orden->id,
                    'material_id' => $item['material_id'],
                    'cantidad_material' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'dia_recep' => $fecha->day,
                    'mes_recep' => $fecha->month,
                    'anio_recep' => $fecha->year,
                ]);
            }

            DB::commit();

            return redirect()->route('ordenes.show', $orden->id)
                             ->with('success', 'Orden de Compra generada exitosamente: ' . $codigo_orden);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                             ->with('error', 'Ocurrió un error al guardar: ' . $e->getMessage())
                             ->withInput();
        }
    }

    public function show($id)
    {
        $orden = OrdenCompra::with(['proveedor', 'empleado', 'detalles.material'])->findOrFail($id);
        return view('compras.show', compact('orden'));
    }

    // ========================================================
    // FUNCIONALIDAD DE EDITAR, UPDATE Y DESTROY
    // ========================================================

    public function edit($id)
    {
        $orden = OrdenCompra::with('detalles.material')->findOrFail($id);
        $proveedores = Proveedor::all();
        $materiales = Material::all();
        
        return view('compras.edit', compact('orden', 'proveedores', 'materiales'));
    }

    public function update(Request $request, $id)
    {
        $orden = OrdenCompra::findOrFail($id);

        // 1. Validación estricta + Selector de estados obligatorios
        $request->validate([
            'proveedor_id' => 'required|exists:proveedor,id', 
            'fecha_emision' => 'required|date',
            'estado_orden' => 'required|in:Emitida,Aprobada,Denegada', 
            'terminos_condiciones' => 'nullable|string|max:1000',
            'documentacion_tecnica' => 'nullable|file|mimes:pdf,step,zip|max:10240', 
            'items' => 'required|array|min:1',
            'items.*.material_id' => 'required|exists:material,id',
            'items.*.cantidad' => 'required|numeric|min:1',
            'items.*.precio_unitario' => 'required|numeric|min:0.01',
            'total_orden' => 'required|numeric|min:0.10|max:99999999.99', 
        ], [
            'total_orden.max' => 'El total de la orden excede el límite permitido por el sistema financiero (99 millones).',
            'total_orden.min' => 'El total de la orden debe ser mayor a cero.',
            'total_orden.numeric' => 'El monto total detectado no es un valor numérico válido.',
            'items.required' => 'Debe agregar al menos un material a la orden de compra.'
        ]);

        // 2. Recálculo del monto total por si alteraron cantidades o precios
        $total_orden = 0;
        foreach ($request->items as $item) {
            $total_orden += $item['cantidad'] * $item['precio_unitario'];
        }

        // Validación extra de seguridad
        if ($total_orden > 99999999.99) {
            return redirect()->back()
                ->withErrors(['total_orden' => 'La suma real de los materiales supera el límite permitido por el sistema.'])
                ->withInput();
        }

        // 3. Procesamiento del archivo (Reemplazo seguro)
        $rutaArchivo = $orden->documentacion_tecnica;
        if ($request->hasFile('documentacion_tecnica')) {
            if ($rutaArchivo) {
                Storage::disk('public')->delete($rutaArchivo); 
            }
            $rutaArchivo = $request->file('documentacion_tecnica')->store('ordenes_documentos', 'public');
        }

        $fecha = Carbon::parse($request->fecha_emision);

        DB::beginTransaction();

        try {
            // 4. Actualización de la cabecera
            $orden->update([
                'fecha_emision' => $request->fecha_emision,
                'dia_emision' => $fecha->day,
                'mes_emision' => $fecha->month,
                'anio_emision' => $fecha->year,
                'total_orden' => $total_orden,
                'estado_orden' => $request->estado_orden, 
                'terminos_condiciones' => $request->terminos_condiciones,
                'documentacion_tecnica' => $rutaArchivo,
                'proveedor_id' => $request->proveedor_id,
            ]);

            // 5. Sincronización masiva de ítems (Estrategia Limpiar y Recrear)
            $orden->detalles()->delete();

            foreach ($request->items as $item) {
                DetalleOrden::create([
                    'orden_id' => $orden->id,
                    'material_id' => $item['material_id'],
                    'cantidad_material' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'dia_recep' => $fecha->day,
                    'mes_recep' => $fecha->month,
                    'anio_recep' => $fecha->year,
                ]);
            }

            DB::commit();

            return redirect()->route('ordenes.show', $orden->id)
                             ->with('success', 'Orden de Compra actualizada correctamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                             ->with('error', 'Ocurrió un error al actualizar: ' . $e->getMessage())
                             ->withInput();
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $orden = OrdenCompra::findOrFail($id);

            // Borrar archivo físico del Storage
            if ($orden->documentacion_tecnica) {
                Storage::disk('public')->delete($orden->documentacion_tecnica);
            }

            // Borrar hijos (Detalles) y luego el Padre (Cabecera)
            $orden->detalles()->delete();
            $orden->delete();

            DB::commit();

            return redirect()->route('ordenes.index')
                             ->with('success', 'Orden de Compra eliminada correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'No se pudo eliminar la orden: ' . $e->getMessage());
        }
    }
}