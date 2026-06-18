<!-- Modal: Agregar Stock -->
<div class="modal fade" id="addStockModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Ingresar Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/inventory/input">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="product_id" class="form-label">Producto</label>
                        <select class="form-control" id="product_id" name="product_id" required>
                            <option value="">Seleccionar</option>
                            @foreach($products ?? [] as $product)
                                <option value="{{ $product['id'] }}">{{ $product['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="branch_id" class="form-label">Sucursal</label>
                        <select class="form-control" id="branch_id" name="branch_id" required>
                            <option value="">Seleccionar</option>
                            @foreach($branches ?? [] as $branch)
                                <option value="{{ $branch['id'] }}">{{ $branch['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Cantidad</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="unit_cost" class="form-label">Costo Unitario</label>
                        <div class="input-group">
                            <span class="input-group-text">Bs.</span>
                            <input type="number" step="0.01" class="form-control" id="unit_cost" name="unit_cost" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción</label>
                        <input type="text" class="form-control" id="description" name="description" placeholder="Ej: Compra inicial">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Agregar Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Remover Stock -->
<div class="modal fade" id="removeStockModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-minus me-2"></i>Baja de Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/inventory/output">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="product_id" class="form-label">Producto</label>
                        <select class="form-control" id="product_id" name="product_id" required>
                            <option value="">Seleccionar</option>
                            @foreach($products ?? [] as $product)
                                <option value="{{ $product['id'] }}">{{ $product['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="branch_id" class="form-label">Sucursal</label>
                        <select class="form-control" id="branch_id" name="branch_id" required>
                            <option value="">Seleccionar</option>
                            @foreach($branches ?? [] as $branch)
                                <option value="{{ $branch['id'] }}">{{ $branch['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Cantidad</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="reason" class="form-label">Motivo</label>
                        <select class="form-control" id="reason" name="reason" required>
                            <option value="loss">Pérdida</option>
                            <option value="expired">Vencimiento</option>
                            <option value="damaged">Dañado</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción</label>
                        <input type="text" class="form-control" id="description" name="description">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Remover Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Transferir Stock -->
<div class="modal fade" id="transferModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title"><i class="fas fa-exchange-alt me-2"></i>Transferir Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/inventory/transfer">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="product_id" class="form-label">Producto</label>
                        <select class="form-control" id="product_id" name="product_id" required>
                            <option value="">Seleccionar</option>
                            @foreach($products ?? [] as $product)
                                <option value="{{ $product['id'] }}">{{ $product['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="from_branch_id" class="form-label">Sucursal Origen</label>
                        <select class="form-control" id="from_branch_id" name="from_branch_id" required>
                            <option value="">Seleccionar</option>
                            @foreach($branches ?? [] as $branch)
                                <option value="{{ $branch['id'] }}">{{ $branch['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="to_branch_id" class="form-label">Sucursal Destino</label>
                        <select class="form-control" id="to_branch_id" name="to_branch_id" required>
                            <option value="">Seleccionar</option>
                            @foreach($branches ?? [] as $branch)
                                <option value="{{ $branch['id'] }}">{{ $branch['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Cantidad</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Descripción</label>
                        <input type="text" class="form-control" id="description" name="description">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning">Transferir</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Cargar Excel -->
<div class="modal fade" id="loadExcelModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-file-excel me-2"></i>Cargar Inventario desde Excel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="/inventory/load">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Simula la carga de un archivo Excel. Completa los datos en formato JSON.
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Datos de Inventario (JSON)</label>
                        <textarea class="form-control" name="data" rows="10" required>[
    {"barcode": "7891234567890", "branch_name": "Central", "quantity": 100, "cost": 20.00},
    {"barcode": "7891234567891", "branch_name": "Central", "quantity": 80, "cost": 10.00}
]</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-info">Cargar</button>
                </div>
            </form>
        </div>
    </div>
</div>