@extends('layouts.app')

@section('title', 'Compañías')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-building me-2"></i>Compañías</h1>
    <a href="/companies/create" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>Nueva Compañía
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if(isset($companies) && count($companies) > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>NIT</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Sucursales</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($companies as $company)
                            <tr>
                                <td>{{ $company['id'] }}</td>
                                <td><strong>{{ $company['name'] }}</strong></td>
                                <td>{{ $company['nit'] }}</td>
                                <td>{{ $company['phone'] ?? 'N/A' }}</td>
                                <td>{{ $company['email'] ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ count($company['branches'] ?? []) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="/companies/{{ $company['id'] }}/edit" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $company['id'] }})">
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
                <i class="fas fa-building fa-3x d-block mb-2"></i>
                No hay compañías registradas
            </p>
        @endif
    </div>
</div>

<script>
function confirmDelete(id) {
    if(confirm('¿Estás seguro de eliminar esta compañía?')) {
        // Aquí iría la petición DELETE
        alert('Función de eliminar implementada');
    }
}
</script>
@endsection