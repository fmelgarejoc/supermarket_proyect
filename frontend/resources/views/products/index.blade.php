@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-box me-2"></i>Productos</h1>
    <div>
        <a href="/products/create" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Nuevo Producto
        </a>
        <a href="/categories" class="btn btn-info">
            <i class="fas fa-tags me-1"></i>Categorías
        </a>
        <a href="/brands" class="btn btn-secondary">
            <i class="fas fa-trademark me-1"></i>Marcas
        </a>
    </div>
</div>

<div class="row">
    @if(isset($products) && count($products) > 0)
        @foreach($products as $product)
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100">
                    @if(isset($product['image_url']))
                        <img src="{{ $product['image_url'] }}" class="card-img-top" alt="{{ $product['name'] }}" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-light text-center py-5">
                            <i class="fas fa-box fa-3x text-muted"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $product['name'] }}</h5>
                        <p class="card-text text-muted small">
                            <i class="fas fa-barcode me-1"></i>{{ $product['barcode'] }}
                        </p>
                        <p class="card-text">
                            <span class="badge bg-primary">{{ $product['category']['name'] ?? 'Sin categoría' }}</span>
                            <span class="badge bg-secondary">{{ $product['brand']['name'] ?? 'Sin marca' }}</span>
                        </p>
                        <h4 class="text-success">Bs. {{ number_format($product['base_price'], 2) }}</h4>
                        <span class="badge {{ $product['status'] ? 'bg-success' : 'bg-danger' }}">
                            {{ $product['status'] ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                    <div class="card-footer">
                        <a href="/products/{{ $product['id'] }}/edit" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button class="btn btn-sm btn-danger" onclick="deleteProduct({{ $product['id'] }})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-box fa-4x text-muted mb-3"></i>
                <p class="text-muted">No hay productos registrados</p>
                <a href="/products/create" class="btn btn-primary">Crear Producto</a>
            </div>
        </div>
    @endif
</div>

<script>
function deleteProduct(id) {
    if(confirm('¿Estás seguro de eliminar este producto?')) {
        fetch('/products/' + id, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        }).then(response => {
            if(response.ok) {
                location.reload();
            }
        });
    }
}
</script>
@endsection