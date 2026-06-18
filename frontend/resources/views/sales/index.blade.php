@extends('layouts.app')

@section('title', 'Ventas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-shopping-cart me-2"></i>Ventas</h1>
    <a href="/sales/create" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>Nueva Venta
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if(isset($sales) && count($sales) > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Factura</th>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Sucursal</th>
                            <th>Subtotal</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sales as $sale)
                            <tr>
                                <td><strong>{{ $sale['invoice_number'] }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($sale['sale_date'])->format('d/m/Y H:i') }}</td>
                                <td>{{ $sale['customer']['full_name'] ?? 'Cliente Ocasional' }}</td>
                                <td>{{ $sale['branch']['name'] ?? 'N/A' }}</td>
                                <td>Bs. {{ number_format($sale['subtotal'], 2) }}</td>
                                <td><strong>Bs. {{ number_format($sale['total'], 2) }}</strong></td>
                                <td>
                                    <span class="badge {{ $sale['status'] == 'completed' ? 'bg-success' : ($sale['status'] == 'cancelled' ? 'bg-danger' : 'bg-warning') }}">
                                        {{ $sale['status'] }}
                                    </span>
                                </td>
                                <td>
                                    <a href="/sales/{{ $sale['id'] }}" class="btn btn-sm btn-info" title="Ver detalle">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    <!-- ✅ BOTÓN FACTURA - SOLO PARA VENTAS COMPLETADAS -->
                                    @if($sale['status'] == 'completed')
                                        <a href="/sales/{{ $sale['id'] }}/invoice" class="btn btn-sm btn-success" title="Descargar Factura" target="_blank">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                    @endif
                                    
                                    @if($sale['status'] == 'completed')
                                        <button class="btn btn-sm btn-danger" onclick="cancelSale({{ $sale['id'] }})" title="Cancelar venta">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center text-muted py-4">
                <i class="fas fa-shopping-cart fa-3x d-block mb-2"></i>
                No hay ventas registradas
            </p>
        @endif
    </div>
</div>

<script>
function cancelSale(id) {
    if(confirm('¿Estás seguro de cancelar esta venta?')) {
        fetch('/sales/' + id + '/cancel', {
            method: 'PUT',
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