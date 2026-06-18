@extends('layouts.app')

@section('title', 'Inventario')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-warehouse me-2"></i>Inventario</h1>
    <div>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addStockModal">
            <i class="fas fa-plus me-1"></i>Ingresar Stock
        </button>
        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#removeStockModal">
            <i class="fas fa-minus me-1"></i>Baja
        </button>
        <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#transferModal">
            <i class="fas fa-exchange-alt me-1"></i>Transferir
        </button>
        <!--<button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#loadExcelModal">
            <i class="fas fa-file-excel me-1"></i>Cargar Excel
        </button>-->
    </div>
</div>

<!-- Resumen -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stats-card text-center">
            <h3>{{ $balance['total_items'] ?? 0 }}</h3>
            <p><i class="fas fa-boxes me-1"></i>Productos en stock</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card text-center" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <h3>{{ $balance['total_quantity'] ?? 0 }}</h3>
            <p><i class="fas fa-cubes me-1"></i>Unidades totales</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card text-center" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <h3>Bs. {{ number_format($balance['total_value'] ?? 0, 2) }}</h3>
            <p><i class="fas fa-dollar-sign me-1"></i>Valor total</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card text-center" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
            <h3>{{ count($branches ?? []) }}</h3>
            <p><i class="fas fa-store-alt me-1"></i>Sucursales</p>
        </div>
    </div>
</div>

<!-- Tabla de stock -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Stock por Sucursal</h5>
    </div>
    <div class="card-body">
        @if(isset($balance['stock_items']) && count($balance['stock_items']) > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Sucursal</th>
                            <th>Cantidad</th>
                            <th>Costo Promedio</th>
                            <th>Valor Total</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($balance['stock_items'] as $item)
                            @php
                                $product = collect($products ?? [])->firstWhere('id', $item['product_id']);
                                $branch = collect($branches ?? [])->firstWhere('id', $item['branch_id']);
                            @endphp
                            <tr>
                                <td>{{ $product['name'] ?? 'N/A' }}</td>
                                <td>{{ $branch['name'] ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge {{ $item['quantity'] < 10 ? 'bg-danger' : 'bg-success' }}">
                                        {{ $item['quantity'] }}
                                    </span>
                                </td>
                                <td>Bs. {{ number_format($item['average_cost'], 2) }}</td>
                                <td>Bs. {{ number_format($item['quantity'] * $item['average_cost'], 2) }}</td>
                                <td>
                                    @if($item['quantity'] < 10)
                                        <span class="badge bg-danger">Stock Bajo</span>
                                    @elseif($item['quantity'] < 30)
                                        <span class="badge bg-warning">Stock Medio</span>
                                    @else
                                        <span class="badge bg-success">Stock Normal</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center text-muted py-4">
                <i class="fas fa-boxes fa-3x d-block mb-2"></i>
                No hay stock registrado
            </p>
        @endif
    </div>
</div>

<!-- Modales -->
@include('inventory.modals')
@endsection