<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Branch;
use App\Models\InventoryStock;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\InventoryImport;

class InventoryController extends Controller
{
    // ========== CONSULTAS ==========
    
    // Obtener stock de un producto en todas las sucursales
    public function getProductStock($productId)
    {
        $product = Product::find($productId);
        
        if (!$product) {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }
        
        $stock = InventoryStock::with(['branch'])
            ->where('product_id', $productId)
            ->get();
        
        $total = $stock->sum('quantity');
        
        return response()->json([
            'product' => $product,
            'stock_by_branch' => $stock,
            'total_stock' => $total
        ]);
    }
    
    // Obtener balance general de inventario
    public function getBalance(Request $request)
    {
        $branchId = $request->get('branch_id');
        
        $query = InventoryStock::with(['product', 'branch']);
        
        if ($branchId) {
            $query->where('branch_id', $branchId);
        }
        
        $stock = $query->get();
        
        $totalValue = $stock->sum(function ($item) {
            return $item->quantity * $item->average_cost;
        });
        
        return response()->json([
            'stock_items' => $stock,
            'total_items' => $stock->count(),
            'total_quantity' => $stock->sum('quantity'),
            'total_value' => $totalValue
        ]);
    }
    
    // Obtener kardex de un producto
    public function getKardex($productId, Request $request)
    {
        $product = Product::find($productId);
        
        if (!$product) {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }
        
        $branchId = $request->get('branch_id');
        
        $query = InventoryMovement::with(['branch'])
            ->where('product_id', $productId)
            ->orderBy('created_at', 'desc');
        
        if ($branchId) {
            $query->where('branch_id', $branchId);
        }
        
        $movements = $query->get();
        
        // Calcular running balance
        $balance = 0;
        foreach ($movements as $movement) {
            if ($movement->type == 'input' || $movement->type == 'transfer_in') {
                $balance += $movement->quantity;
            } else {
                $balance -= $movement->quantity;
            }
            $movement->running_balance = $balance;
        }
        
        return response()->json([
            'product' => $product,
            'movements' => $movements
        ]);
    }
    
    // ========== MOVIMIENTOS ==========
    
    // Ingreso de mercadería
    public function addStock(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:prod_products,id',
            'branch_id' => 'required|exists:comp_branches,id',
            'quantity' => 'required|integer|min:1',
            'unit_cost' => 'required|numeric|min:0',
            'description' => 'nullable|string'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        DB::beginTransaction();
        
        try {
            $totalCost = $request->quantity * $request->unit_cost;
            
            // Actualizar o crear stock
            $stock = InventoryStock::firstOrNew([
                'product_id' => $request->product_id,
                'branch_id' => $request->branch_id
            ]);
            
            // Calcular nuevo costo promedio
            $previousTotalCost = $stock->quantity * $stock->average_cost;
            $newTotalCost = $previousTotalCost + $totalCost;
            $newQuantity = $stock->quantity + $request->quantity;
            $newAverageCost = $newQuantity > 0 ? $newTotalCost / $newQuantity : 0;
            
            $stock->quantity = $newQuantity;
            $stock->average_cost = $newAverageCost;
            $stock->save();
            
            // Registrar movimiento
            $movement = InventoryMovement::create([
                'product_id' => $request->product_id,
                'branch_id' => $request->branch_id,
                'type' => 'input',
                'quantity' => $request->quantity,
                'unit_cost' => $request->unit_cost,
                'total_cost' => $totalCost,
                'description' => $request->description ?? 'Ingreso de mercadería'
            ]);
            
            DB::commit();
            
            return response()->json([
                'message' => 'Stock agregado exitosamente',
                'stock' => $stock,
                'movement' => $movement
            ], 201);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Error al agregar stock: ' . $e->getMessage()], 500);
        }
    }
    
    // Baja de mercadería (pérdida, vencimiento)
    public function removeStock(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:prod_products,id',
            'branch_id' => 'required|exists:comp_branches,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|in:loss,expired,damaged',
            'description' => 'nullable|string'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        DB::beginTransaction();
        
        try {
            $stock = InventoryStock::where([
                'product_id' => $request->product_id,
                'branch_id' => $request->branch_id
            ])->first();
            
            if (!$stock || $stock->quantity < $request->quantity) {
                return response()->json(['error' => 'Stock insuficiente'], 400);
            }
            
            $stock->quantity -= $request->quantity;
            $stock->save();
            
            // Registrar movimiento
            $movement = InventoryMovement::create([
                'product_id' => $request->product_id,
                'branch_id' => $request->branch_id,
                'type' => 'output',
                'quantity' => $request->quantity,
                'description' => $request->description ?? "Baja por {$request->reason}"
            ]);
            
            DB::commit();
            
            // Verificar si hay stock bajo (menos de 10 unidades)
            if ($stock->quantity < 10) {
                // Aquí podrías disparar un evento StockLow
                // event(new StockLowEvent($stock));
            }
            
            return response()->json([
                'message' => 'Stock removido exitosamente',
                'stock' => $stock,
                'movement' => $movement
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Error al remover stock: ' . $e->getMessage()], 500);
        }
    }
    
    // Transferencia entre sucursales
    public function transferStock(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:prod_products,id',
            'from_branch_id' => 'required|exists:comp_branches,id',
            'to_branch_id' => 'required|exists:comp_branches,id',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        if ($request->from_branch_id == $request->to_branch_id) {
            return response()->json(['error' => 'Las sucursales deben ser diferentes'], 400);
        }
        
        DB::beginTransaction();
        
        try {
            // Verificar stock en origen
            $fromStock = InventoryStock::where([
                'product_id' => $request->product_id,
                'branch_id' => $request->from_branch_id
            ])->first();
            
            if (!$fromStock || $fromStock->quantity < $request->quantity) {
                return response()->json(['error' => 'Stock insuficiente en sucursal origen'], 400);
            }
            
            // Descontar de origen
            $fromStock->quantity -= $request->quantity;
            $fromStock->save();
            
            // Registrar movimiento salida
            InventoryMovement::create([
                'product_id' => $request->product_id,
                'branch_id' => $request->from_branch_id,
                'type' => 'transfer_out',
                'quantity' => $request->quantity,
                'reference_type' => 'transfer',
                'description' => $request->description ?? "Transferencia a sucursal {$request->to_branch_id}"
            ]);
            
            // Agregar a destino
            $toStock = InventoryStock::firstOrNew([
                'product_id' => $request->product_id,
                'branch_id' => $request->to_branch_id
            ]);
            
            $toStock->quantity += $request->quantity;
            $toStock->average_cost = $fromStock->average_cost; // Mantener costo promedio
            $toStock->save();
            
            // Registrar movimiento entrada
            InventoryMovement::create([
                'product_id' => $request->product_id,
                'branch_id' => $request->to_branch_id,
                'type' => 'transfer_in',
                'quantity' => $request->quantity,
                'unit_cost' => $fromStock->average_cost,
                'total_cost' => $fromStock->average_cost * $request->quantity,
                'reference_type' => 'transfer',
                'description' => $request->description ?? "Transferencia desde sucursal {$request->from_branch_id}"
            ]);
            
            DB::commit();
            
            return response()->json([
                'message' => 'Transferencia realizada exitosamente',
                'from_branch_stock' => $fromStock,
                'to_branch_stock' => $toStock
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Error en transferencia: ' . $e->getMessage()], 500);
        }
    }
    
    // ========== EXCEL ==========
    
    // Cargar inventario desde Excel (simulado)
    public function loadExcel(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'data' => 'required|array',
            'data.*.barcode' => 'required|string',
            'data.*.branch_name' => 'required|string',
            'data.*.quantity' => 'required|integer|min:0',
            'data.*.cost' => 'required|numeric|min:0'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $results = [];
        $errors = [];
        
        foreach ($request->data as $item) {
            // Buscar producto por código de barras
            $product = Product::where('barcode', $item['barcode'])->first();
            
            if (!$product) {
                $errors[] = "Producto no encontrado: {$item['barcode']}";
                continue;
            }
            
            // Buscar sucursal por nombre
            $branch = Branch::where('name', $item['branch_name'])->first();
            
            if (!$branch) {
                $errors[] = "Sucursal no encontrada: {$item['branch_name']}";
                continue;
            }
            
            // Actualizar stock
            $stock = InventoryStock::firstOrNew([
                'product_id' => $product->id,
                'branch_id' => $branch->id
            ]);
            
            $previousTotalCost = $stock->quantity * $stock->average_cost;
            $newTotalCost = $previousTotalCost + ($item['quantity'] * $item['cost']);
            $newQuantity = $stock->quantity + $item['quantity'];
            $newAverageCost = $newQuantity > 0 ? $newTotalCost / $newQuantity : 0;
            
            $stock->quantity = $newQuantity;
            $stock->average_cost = $newAverageCost;
            $stock->save();
            
            // Registrar movimiento
            InventoryMovement::create([
                'product_id' => $product->id,
                'branch_id' => $branch->id,
                'type' => 'input',
                'quantity' => $item['quantity'],
                'unit_cost' => $item['cost'],
                'total_cost' => $item['quantity'] * $item['cost'],
                'description' => 'Carga masiva desde Excel'
            ]);
            
            $results[] = [
                'product' => $product->name,
                'branch' => $branch->name,
                'quantity' => $item['quantity']
            ];
        }
        
        return response()->json([
            'message' => 'Carga de inventario completada',
            'processed' => count($results),
            'errors' => $errors,
            'results' => $results
        ]);
    }
}