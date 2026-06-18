@extends('layouts.app')

@section('title', 'Detalle de Venta')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-file-invoice me-2"></i>Detalle de Venta</h1>
    <div>
        <a href="/sales" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Volver
        </a>
        <!-- ✅ BOTÓN FACTURA -->
        @if($sale['status'] == 'completed')
            <a href="/sales/{{ $sale['id'] }}/invoice" class="btn btn-success" target="_blank">
                <i class="fas fa-file-pdf me-1"></i>Descargar Factura
            </a>
        @endif
        
        @if($sale['status'] == 'completed')
            <button class="btn btn-danger" onclick="cancelSale({{ $sale['id'] }})">
                <i class="fas fa-times me-1"></i>Cancelar Venta
            </button>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-file-invoice me-2"></i>Factura #{{ $sale['invoice_number'] }}</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Fecha:</strong> {{ \Carbon\Carbon::parse($sale['created_at'])->format('d/m/Y H:i') }}
                    </div>
                    <div class="col-md-6 text-md-end">
                        <span class="badge {{ $sale['status'] == 'completed' ? 'bg-success' : 'bg-danger' }} fs-6">
                            {{ strtoupper($sale['status']) }}
                        </span>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Cliente:</strong>
                        {{ $sale['customer']['full_name'] ?? $sale['customer']['name'] . ' ' . $sale['customer']['last_name'] ?? 'Cliente Ocasional' }}
                    </div>
                    <div class="col-md-6">
                        <strong>Sucursal:</strong> {{ $sale['branch']['name'] ?? 'N/A' }}
                    </div>
                    <div class="col-md-6">
                        <strong>Vendedor:</strong> {{ $sale['user']['name'] ?? 'N/A' }}
                    </div>
                    <div class="col-md-6">
                        <strong>Método de Pago:</strong>
                        @if(isset($sale['payments']) && count($sale['payments']) > 0)
                            {{ $sale['payments'][0]['payment_method'] ?? 'N/A' }}
                        @endif
                    </div>
                </div>
                <hr>
                <h6>Productos</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th class="text-end">Cantidad</th>
                                <th class="text-end">Precio Unit.</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sale['items'] as $item)
                                <tr>
                                    <td>{{ $item['product']['name'] ?? 'N/A' }}</td>
                                    <td class="text-end">{{ $item['quantity'] }}</td>
                                    <td class="text-end">Bs. {{ number_format($item['unit_price'], 2) }}</td>
                                    <td class="text-end">Bs. {{ number_format($item['subtotal'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Subtotal:</th>
                                <th class="text-end">Bs. {{ number_format($sale['subtotal'], 2) }}</th>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">IVA (13%):</th>
                                <th class="text-end">Bs. {{ number_format($sale['tax'], 2) }}</th>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Descuento:</th>
                                <th class="text-end">Bs. {{ number_format($sale['discount'], 2) }}</th>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end"><strong>TOTAL:</strong></th>
                                <th class="text-end"><strong>Bs. {{ number_format($sale['total'], 2) }}</strong></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @if($sale['notes'])
                    <div class="alert alert-info mt-3">
                        <strong>Notas:</strong> {{ $sale['notes'] }}
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-credit-card me-2"></i>Pagos</h5>
            </div>
            <div class="card-body">
                @if(isset($sale['payments']) && count($sale['payments']) > 0)
                    @foreach($sale['payments'] as $payment)
                        <div class="border-bottom py-2">
                            <strong>{{ $payment['payment_method'] }}</strong>
                            <span class="float-end">Bs. {{ number_format($payment['amount'], 2) }}</span>
                            <br>
                            <small class="text-muted">{{ $payment['reference'] ?? 'Sin referencia' }}</small>
                        </div>
                    @endforeach
                    <div class="mt-3">
                        <strong>Total Pagado:</strong>
                        <span class="float-end">Bs. {{ number_format($sale['total'], 2) }}</span>
                    </div>
                @else
                    <p class="text-muted">No hay pagos registrados</p>
                @endif
            </div>
        </div>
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