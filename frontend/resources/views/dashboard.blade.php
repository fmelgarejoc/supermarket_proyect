@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="mb-4"><i class="fas fa-chart-pie me-2"></i>Dashboard</h1>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stats-card text-center">
            <h3>{{ count($products ?? []) }}</h3>
            <p><i class="fas fa-box me-1"></i>Productos</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card text-center" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <h3>{{ count($customers ?? []) }}</h3>
            <p><i class="fas fa-users me-1"></i>Clientes</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card text-center" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <h3>{{ count($branches ?? []) }}</h3>
            <p><i class="fas fa-store-alt me-1"></i>Sucursales</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card text-center" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
            <h3>Bs. {{ number_format($balance['total_value'] ?? 0, 2) }}</h3>
            <p><i class="fas fa-dollar-sign me-1"></i>Valor Inventario</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-building me-2"></i>Compañías</h5>
            </div>
            <div class="card-body">
                @if(isset($companies) && count($companies) > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nombre</th>
                                    <th>NIT</th>
                                    <th>Sucursales</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($companies as $company)
                                    <tr>
                                        <td>{{ $company['id'] }}</td>
                                        <td>{{ $company['name'] }}</td>
                                        <td>{{ $company['nit'] }}</td>
                                        <td>{{ count($company['branches'] ?? []) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center text-muted">No hay compañías registradas</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Últimas Ventas</h5>
            </div>
            <div class="card-body">
                @if(isset($sales) && count($sales) > 0)
                    @foreach(array_slice($sales, 0, 5) as $sale)
                        <div class="border-bottom py-2">
                            <strong>#{{ $sale['invoice_number'] }}</strong>
                            <span class="float-end">Bs. {{ number_format($sale['total'], 2) }}</span>
                            <br>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($sale['created_at'])->format('d/m/Y H:i') }}</small>
                        </div>
                    @endforeach
                @else
                    <p class="text-center text-muted">Sin ventas recientes</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection