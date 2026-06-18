@extends('layouts.app')

@section('title', 'Stock por Producto')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-boxes me-2"></i>Stock por Producto</h1>
    <a href="/inventory" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="row mb-4">
            <div class="col-md-4">
                <label for="product_id" class="form-label">Producto</label>
                <select class="form-control" id="product_id" name="product_id">
                    <option value="">Seleccionar</option>
                    @foreach($products ?? [] as $product)
                        <option value="{{ $product['id'] }}" {{ request('product_id') == $product['id'] ? 'selected' : '' }}>
                            {{ $product['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="branch_id" class="form-label">Sucursal</label>
                <select class="form-control" id="branch_id" name="branch_id">
                    <option value="">Todas</option>
                    @foreach($branches ?? [] as $branch)
                        <option value="{{ $branch['id'] }}" {{ request('branch_id') == $branch['id'] ? 'selected' : '' }}>
                            {{ $branch['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-1"></i>Consultar
                </button>
            </div>
        </form>

        @if(isset($stock) && !isset($stock['error']))
            <div class="alert alert-success">
                <h5>{{ $stock['product']['name'] ?? 'Producto' }}</h5>
                <p><strong>Stock Total:</strong> {{ $stock['total_stock'] ?? 0 }} unidades</p>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Sucursal</th>
                            <th>Cantidad</th>
                            <th>Costo Promedio</th>
                            <th>Valor Total</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stock['stock_by_branch'] ?? [] as $item)
                            <tr>
                                <td>{{ $item['branch']['name'] ?? 'N/A' }}</td>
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
        @elseif(isset($balance))
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Sucursal</th>
                            <th>Cantidad</th>
                            <th>Costo Promedio</th>
                            <th>Valor Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($balance['stock_items'] ?? [] as $item)
                            @php
                                $product = collect($products ?? [])->firstWhere('id', $item['product_id']);
                                $branch = collect($branches ?? [])->firstWhere('id', $item['branch_id']);
                            @endphp
                            <tr>
                                <td>{{ $product['name'] ?? 'N/A' }}</td>
                                <td>{{ $branch['name'] ?? 'N/A' }}</td>
                                <td>{{ $item['quantity'] }}</td>
                                <td>Bs. {{ number_format($item['average_cost'], 2) }}</td>
                                <td>Bs. {{ number_format($item['quantity'] * $item['average_cost'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center text-muted py-4">
                <i class="fas fa-boxes fa-3x d-block mb-2"></i>
                Selecciona un producto para ver su stock
            </p>
        @endif
    </div>
</div>
@endsection