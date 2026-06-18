@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-edit me-2"></i>Editar Producto</h1>
    <a href="/products" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="/products/{{ $product['id'] }}">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Nombre *</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                           id="name" name="name" value="{{ $product['name'] }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="barcode" class="form-label">Código de Barras *</label>
                    <input type="text" class="form-control @error('barcode') is-invalid @enderror" 
                           id="barcode" name="barcode" value="{{ $product['barcode'] }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="category_id" class="form-label">Categoría *</label>
                    <select class="form-control" id="category_id" name="category_id" required>
                        @foreach($categories as $category)
                            <option value="{{ $category['id'] }}" {{ $product['category_id'] == $category['id'] ? 'selected' : '' }}>
                                {{ $category['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="brand_id" class="form-label">Marca *</label>
                    <select class="form-control" id="brand_id" name="brand_id" required>
                        @foreach($brands as $brand)
                            <option value="{{ $brand['id'] }}" {{ $product['brand_id'] == $brand['id'] ? 'selected' : '' }}>
                                {{ $brand['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="base_price" class="form-label">Precio Base *</label>
                    <input type="number" step="0.01" class="form-control" id="base_price" name="base_price" 
                           value="{{ $product['base_price'] }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label">Estado</label>
                    <select class="form-control" id="status" name="status">
                        <option value="1" {{ $product['status'] ? 'selected' : '' }}>Activo</option>
                        <option value="0" {{ !$product['status'] ? 'selected' : '' }}>Inactivo</option>
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="image_url" class="form-label">URL de Imagen</label>
                    <input type="url" class="form-control" id="image_url" name="image_url" value="{{ $product['image_url'] ?? '' }}">
                </div>
                <div class="col-md-12 mb-3">
                    <label for="description" class="form-label">Descripción</label>
                    <textarea class="form-control" id="description" name="description" rows="3">{{ $product['description'] }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i>Actualizar
            </button>
        </form>
    </div>
</div>
@endsection