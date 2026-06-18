@extends('layouts.app')

@section('title', 'Historial Cliente')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-history me-2"></i>Historial de Cliente</h1>
    <div>
        <a href="/customers/{{ $customer['id'] }}" class="btn btn-info">
            <i class="fas fa-user me-1"></i>Ver Cliente
        </a>
        <a href="/customers" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Volver
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i>{{ $customer['full_name'] ?? $customer['name'] . ' ' . $customer['last_name'] }}</h5>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs" id="historyTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="points-tab" data-bs-toggle="tab" href="#points">Puntos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="sales-tab" data-bs-toggle="tab" href="#sales">Compras</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="redemptions-tab" data-bs-toggle="tab" href="#redemptions">Canjes</a>
                    </li>
                </ul>
                <div class="tab-content mt-3">
                    <!-- Puntos -->
                    <div class="tab-pane fade show active" id="points">
                        <h5>Historial de Puntos</h5>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Tipo</th>
                                        <th>Puntos</th>
                                        <th>Concepto</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($history['points_history'] ?? [] as $item)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($item['created_at'])->format('d/m/Y H:i') }}</td>
                                            <td>
                                                <span class="badge {{ $item['type'] == 'earned' ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $item['type'] }}
                                                </span>
                                            </td>
                                            <td>{{ $item['points'] }}</td>
                                            <td>{{ $item['concept'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Compras -->
                    <div class="tab-pane fade" id="sales">
                        <h5>Historial de Compras</h5>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Factura</th>
                                        <th>Fecha</th>
                                        <th>Total</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($history['purchases'] ?? [] as $sale)
                                        <tr>
                                            <td>{{ $sale['invoice_number'] }}</td>
                                            <td>{{ \Carbon\Carbon::parse($sale['created_at'])->format('d/m/Y H:i') }}</td>
                                            <td>Bs. {{ number_format($sale['total'], 2) }}</td>
                                            <td>
                                                <span class="badge {{ $sale['status'] == 'completed' ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $sale['status'] }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Canjes -->
                    <div class="tab-pane fade" id="redemptions">
                        <h5>Historial de Canjes</h5>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Puntos Usados</th>
                                        <th>Descuento</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($history['redemptions'] ?? [] as $redemption)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($redemption['created_at'])->format('d/m/Y H:i') }}</td>
                                            <td>{{ $redemption['points_used'] }}</td>
                                            <td>Bs. {{ number_format($redemption['discount_amount'], 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection