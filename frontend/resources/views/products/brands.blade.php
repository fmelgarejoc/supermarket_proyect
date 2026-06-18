@extends('layouts.app')

@section('title', 'Marcas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-trademark me-2"></i>Marcas</h1>
    <div>
        <a href="/products" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Volver a Productos
        </a>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createBrandModal">
            <i class="fas fa-plus me-1"></i>Nueva Marca
        </button>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if(isset($brands) && count($brands) > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Productos</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($brands as $brand)
                            <tr>
                                <td>{{ $brand['id'] }}</td>
                                <td><strong>{{ $brand['name'] }}</strong></td>
                                <td>{{ $brand['description'] ?? 'Sin descripción' }}</td>
                                <td>
                                    <span class="badge bg-info">{{ count($brand['products'] ?? []) }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $brand['status'] ? 'bg-success' : 'bg-danger' }}">
                                        {{ $brand['status'] ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center text-muted py-4">No hay marcas registradas</p>
        @endif
    </div>
</div>

<!-- Modal Crear Marca -->
<div class="modal fade" id="createBrandModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Nueva Marca</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/brands">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre *</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción</label>
                        <textarea class="form-control" id="description" name="description" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Crear</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection