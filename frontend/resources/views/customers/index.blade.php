@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-users me-2"></i>Clientes</h1>
    <a href="/customers/create" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>Nuevo Cliente
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if(isset($customers) && count($customers) > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Nivel</th>
                            <th>Puntos</th>
                            <th>Gastado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                            <tr>
                                <td>{{ $customer['id'] }}</td>
                                <td>
                                    <strong>{{ $customer['full_name'] ?? $customer['name'] . ' ' . $customer['last_name'] }}</strong>
                                </td>
                                <td>{{ $customer['email'] }}</td>
                                <td>{{ $customer['phone'] ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge {{ $customer['membership_level'] == 'platinum' ? 'bg-primary' : ($customer['membership_level'] == 'gold' ? 'bg-warning' : ($customer['membership_level'] == 'silver' ? 'bg-secondary' : 'bg-info')) }}">
                                        {{ $customer['membership_level'] }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $customer['total_points'] }}</span>
                                </td>
                                <td>Bs. {{ number_format($customer['total_spent'], 2) }}</td>
                                <td>
                                    <a href="/customers/{{ $customer['id'] }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="/customers/{{ $customer['id'] }}/history" class="btn btn-sm btn-secondary">
                                        <i class="fas fa-history"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center text-muted py-4">
                <i class="fas fa-users fa-3x d-block mb-2"></i>
                No hay clientes registrados
            </p>
        @endif
    </div>
</div>
@endsection