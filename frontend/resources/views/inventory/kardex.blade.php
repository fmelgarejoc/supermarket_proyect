@extends('layouts.app')

@section('title', 'Kardex de Producto')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-book me-2"></i>Kardex del Producto</h1>
    <a href="/inventory" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver
    </a>
</div>

<div class="card">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0">{{ $product['name'] ?? 'Producto' }} - {{ $product['barcode'] ?? 'Sin código' }}</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Sucursal</th>
                        <th>Tipo</th>
                        <th>Cantidad</th>
                        <th>Costo Unit.</th>
                        <th>Costo Total</th>
                        <th>Saldo</th>
                        <th>Descripción</th>
                    </tr>
                </thead>
                <tbody>
                    @php $balance = 0; @endphp
                    @foreach($kardex['movements'] ?? [] as $movement)
                        @php
                            if ($movement['type'] == 'input' || $movement['type'] == 'transfer_in') {
                                $balance += $movement['quantity'];
                            } else {
                                $balance -= $movement['quantity'];
                            }
                            $branch = collect($branches ?? [])->firstWhere('id', $movement['branch_id']);
                        @endphp
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($movement['created_at'])->format('d/m/Y H:i') }}</td>
                            <td>{{ $branch['name'] ?? 'N/A' }}</td>
                            <td>
                                <span class="badge {{ $movement['type'] == 'input' || $movement['type'] == 'transfer_in' ? 'bg-success' : 'bg-danger' }}">
                                    {{ $movement['type'] }}
                                </span>
                            </td>
                            <td>{{ $movement['quantity'] }}</td>
                            <td>{{ $movement['unit_cost'] ? 'Bs. ' . number_format($movement['unit_cost'], 2) : 'N/A' }}</td>
                            <td>{{ $movement['total_cost'] ? 'Bs. ' . number_format($movement['total_cost'], 2) : 'N/A' }}</td>
                            <td><strong>{{ $balance }}</strong></td>
                            <td>{{ $movement['description'] ?? 'Sin descripción' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection