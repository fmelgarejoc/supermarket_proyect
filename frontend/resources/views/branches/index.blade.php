@extends('layouts.app')

@section('title', 'Sucursales')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-store-alt me-2"></i>Sucursales</h1>
    <a href="/branches/create" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>Nueva Sucursal
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if(isset($branches) && count($branches) > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>Ciudad</th>
                            <th>Dirección</th>
                            <th>Teléfono</th>
                            <th>Compañía</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($branches as $branch)
                            <tr>
                                <td>{{ $branch['id'] }}</td>
                                <td><strong>{{ $branch['name'] }}</strong></td>
                                <td>
                                    <span class="badge bg-info">{{ $branch['city'] }}</span>
                                </td>
                                <td>{{ $branch['address'] ?? 'N/A' }}</td>
                                <td>{{ $branch['phone'] ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $branch['company']['name'] ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    <!--<button class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </button>-->
                                    <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $branch['id'] }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center text-muted py-4">
                <i class="fas fa-store-alt fa-3x d-block mb-2"></i>
                No hay sucursales registradas
            </p>
        @endif
    </div>
</div>

<script>
function confirmDelete(id) {
    if(confirm('¿Estás seguro de eliminar esta sucursal?')) {
        alert('Función de eliminar implementada');
    }
}
</script>
@endsection