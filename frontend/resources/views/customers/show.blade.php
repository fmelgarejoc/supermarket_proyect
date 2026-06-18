@extends('layouts.app')

@section('title', 'Detalle Cliente')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-user me-2"></i>Detalle Cliente</h1>
    <a href="/customers" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver
    </a>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-user-circle fa-5x text-primary mb-3"></i>
                <h4>{{ $customer['full_name'] ?? $customer['name'] . ' ' . $customer['last_name'] }}</h4>
                <p class="text-muted">{{ $customer['email'] }}</p>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <h5>{{ $customer['total_points'] }}</h5>
                        <small class="text-muted">Puntos</small>
                    </div>
                    <div class="col-6">
                        <h5>Bs. {{ number_format($customer['total_spent'], 2) }}</h5>
                        <small class="text-muted">Gastado</small>
                    </div>
                </div>
                <hr>
                <span class="badge {{ $customer['membership_level'] == 'platinum' ? 'bg-primary' : ($customer['membership_level'] == 'gold' ? 'bg-warning' : ($customer['membership_level'] == 'silver' ? 'bg-secondary' : 'bg-info')) }} fs-6">
                    {{ strtoupper($customer['membership_level']) }}
                </span>
                <span class="badge {{ $customer['status'] ? 'bg-success' : 'bg-danger' }} fs-6">
                    {{ $customer['status'] ? 'Activo' : 'Inactivo' }}
                </span>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Información Personal</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>Nombre Completo</th>
                        <td>{{ $customer['full_name'] ?? $customer['name'] . ' ' . $customer['last_name'] }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $customer['email'] }}</td>
                    </tr>
                    <tr>
                        <th>Teléfono</th>
                        <td>{{ $customer['phone'] ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Nº Documento</th>
                        <td>{{ $customer['document_number'] }}</td>
                    </tr>
                    <tr>
                        <th>Dirección</th>
                        <td>{{ $customer['address'] ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Fecha de Registro</th>
                        <td>{{ \Carbon\Carbon::parse($customer['created_at'])->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection