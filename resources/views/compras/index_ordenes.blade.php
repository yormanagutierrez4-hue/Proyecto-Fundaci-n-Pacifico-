@extends('layouts.app')

@section('title', 'Órdenes de Compra - Fundición Pacífico')

@section('content')
<div class="container-fluid animate-fade-in">
    
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="fw-black text-dark m-0" style="font-size: 1.85rem; letter-spacing: -0.02em;">
                Órdenes de Compra
            </h1>
            <p class="text-secondary small mb-0 mt-1">Gestión y control de pedidos emitidos a proveedores.</p>
        </div>
        <div>
            <a href="{{ route('ordenes.create') }}" class="btn btn-primary d-flex align-items-center gap-2 fw-bold shadow-sm">
                <span class="material-symbols-outlined fs-5">add_shopping_cart</span>
                Nueva Orden
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
            <span class="fw-medium">{{ session('success') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
            <span class="fw-medium">{{ session('error') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-light-subtle rounded-3 shadow-sm bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="table-light border-bottom">
                    <tr>
                        <th class="text-secondary text-uppercase fw-bold ps-4" style="font-size: 0.75rem;">Código OC</th>
                        <th class="text-secondary text-uppercase fw-bold" style="font-size: 0.75rem;">Fecha Emisión</th>
                        <th class="text-secondary text-uppercase fw-bold" style="font-size: 0.75rem;">Proveedor</th>
                        <th class="text-secondary text-uppercase fw-bold" style="font-size: 0.75rem;">Monto Total</th>
                        <th class="text-secondary text-uppercase fw-bold text-center" style="font-size: 0.75rem;">Estado</th>
                        <th class="text-secondary text-uppercase fw-bold text-center pe-4" style="font-size: 0.75rem;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ordenes as $orden)
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold text-dark">
                                {{ $orden->codigo_orden }}
                            </span>
                        </td>
                        <td class="text-secondary small">
                            {{ \Carbon\Carbon::parse($orden->fecha_emision)->format('d/m/Y') }}
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $orden->proveedor->razon_social ?? 'Proveedor Eliminado' }}</div>
                            <span class="text-secondary" style="font-size: 0.75rem;">RIF: {{ $orden->proveedor->rif ?? 'N/A' }}</span>
                        </td>
                        <td class="fw-bold text-dark">
                            ${{ number_format($orden->total_orden, 2) }}
                        </td>
                        <td class="text-center">
                            @php
                                $badgeStyle = match($orden->estado_orden) {
                                    'Aprobada' => 'bg-success-subtle text-success border border-success-subtle',
                                    'Denegada' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                    default    => 'bg-warning-subtle text-warning border border-warning-subtle', // Emitida
                                };
                            @endphp
                            <span class="badge {{ $badgeStyle }} px-2 py-1 rounded-2 fw-semibold" style="font-size: 0.75rem;">
                                {{ $orden->estado_orden }}
                            </span>
                        </td>
                        <td class="text-center pe-4">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('ordenes.show', $orden->id) }}" class="btn btn-sm btn-light border text-primary" title="Ver Detalle">
                                    <span class="material-symbols-outlined fs-6">visibility</span>
                                </a>
                                <a href="{{ route('ordenes.edit', $orden->id) }}" class="btn btn-sm btn-light border text-warning" title="Editar">
                                    <span class="material-symbols-outlined fs-6">edit</span>
                                </a>
                                <form action="{{ route('ordenes.destroy', $orden->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de eliminar esta orden de compra? Esta acción no se puede deshacer.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border text-danger" title="Eliminar">
                                        <span class="material-symbols-outlined fs-6">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-secondary">
                            <span class="material-symbols-outlined fs-1 text-muted opacity-50 mb-2">inbox</span>
                            <p class="mb-0 fw-medium">No hay órdenes de compra registradas aún.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection