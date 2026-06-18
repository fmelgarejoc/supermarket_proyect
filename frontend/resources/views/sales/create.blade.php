@extends('layouts.app')

@section('title', 'Nueva Venta')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-plus-circle me-2"></i>Nueva Venta</h1>
    <a href="/sales" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="/sales" id="saleForm">
            @csrf
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="branch_id" class="form-label">Sucursal *</label>
                    <select class="form-control" id="branch_id" name="branch_id" required>
                        <option value="">Seleccionar</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch['id'] }}">{{ $branch['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="customer_id" class="form-label">Cliente</label>
                    <select class="form-control" id="customer_id" name="customer_id">
                        <option value="">Cliente Ocasional</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer['id'] }}">
                                {{ $customer['full_name'] ?? $customer['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="payment_method" class="form-label">Método de Pago *</label>
                    <select class="form-control" id="payment_method" name="payment_method" required>
                        <option value="cash">Efectivo</option>
                        <option value="card">Tarjeta</option>
                        <option value="transfer">Transferencia</option>
                        <option value="points">Puntos</option>
                    </select>
                </div>
            </div>

            <h5 class="mt-4"><i class="fas fa-list me-2"></i>Productos</h5>
            <div id="itemsContainer">
                <div class="row item-row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Producto</label>
                        <select class="form-control product-select" name="items[0][product_id]" required>
                            <option value="">Seleccionar</option>
                            @foreach($products as $product)
                                <option value="{{ $product['id'] }}" data-price="{{ $product['base_price'] }}">
                                    {{ $product['name'] }} - Bs. {{ number_format($product['base_price'], 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Cantidad</label>
                        <input type="number" class="form-control quantity" name="items[0][quantity]" min="1" value="1" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Precio Unitario</label>
                        <input type="number" step="0.01" class="form-control unit-price" name="items[0][unit_price]" min="0" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-danger remove-item" style="display:none;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button type="button" class="btn btn-secondary mb-3" id="addItemBtn">
                <i class="fas fa-plus me-1"></i>Agregar Producto
            </button>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="notes" class="form-label">Notas</label>
                    <textarea class="form-control" id="notes" name="notes" rows="2"></textarea>
                </div>
            </div>

            <hr>
            <div class="row">
                <div class="col-md-6 offset-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5>Resumen</h5>
                            <table class="table">
                                <tr>
                                    <td>Subtotal:</td>
                                    <td class="text-end" id="subtotalDisplay">Bs. 0.00</td>
                                </tr>
                                <tr>
                                    <td>IVA (13%):</td>
                                    <td class="text-end" id="taxDisplay">Bs. 0.00</td>
                                </tr>
                                <tr>
                                    <td><strong>Total:</strong></td>
                                    <td class="text-end"><strong id="totalDisplay">Bs. 0.00</strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-success mt-3">
                <i class="fas fa-save me-1"></i>Registrar Venta
            </button>
        </form>
    </div>
</div>

<script>
let itemIndex = 1;

document.getElementById('addItemBtn').addEventListener('click', function() {
    const container = document.getElementById('itemsContainer');
    const newRow = container.querySelector('.item-row').cloneNode(true);
    
    newRow.querySelectorAll('select, input').forEach(el => {
        const name = el.name.replace(/\[\d+\]/, '[' + itemIndex + ']');
        el.name = name;
        el.value = '';
    });
    
    newRow.querySelector('.remove-item').style.display = 'block';
    container.appendChild(newRow);
    itemIndex++;
    
    // Actualizar eventos
    attachEvents(newRow);
});

function attachEvents(row) {
    const productSelect = row.querySelector('.product-select');
    const unitPrice = row.querySelector('.unit-price');
    
    productSelect.addEventListener('change', function() {
        const price = this.options[this.selectedIndex]?.dataset.price || 0;
        unitPrice.value = price;
        calculateTotals();
    });
    
    row.querySelector('.quantity').addEventListener('input', calculateTotals);
    unitPrice.addEventListener('input', calculateTotals);
}

function calculateTotals() {
    let subtotal = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const quantity = parseFloat(row.querySelector('.quantity').value) || 0;
        const unitPrice = parseFloat(row.querySelector('.unit-price').value) || 0;
        subtotal += quantity * unitPrice;
    });
    
    const tax = subtotal * 0.13;
    const total = subtotal + tax;
    
    document.getElementById('subtotalDisplay').textContent = 'Bs. ' + subtotal.toFixed(2);
    document.getElementById('taxDisplay').textContent = 'Bs. ' + tax.toFixed(2);
    document.getElementById('totalDisplay').textContent = 'Bs. ' + total.toFixed(2);
}

// Eliminar items
document.addEventListener('click', function(e) {
    if (e.target.closest('.remove-item')) {
        const row = e.target.closest('.item-row');
        if (document.querySelectorAll('.item-row').length > 1) {
            row.remove();
            calculateTotals();
        }
    }
});

// Inicializar eventos
document.querySelectorAll('.item-row').forEach(row => attachEvents(row));
</script>
@endsection