<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SalePayment;
use App\Models\Product;
use App\Models\InventoryStock;
use App\Events\SaleCompleted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SaleController extends Controller
{
    // Registrar una venta
    public function createSale(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'branch_id' => 'required|exists:comp_branches,id',
            'customer_id' => 'nullable|exists:cust_customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:prod_products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,card,transfer,points',
            'notes' => 'nullable|string'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        DB::beginTransaction();
        
        try {
            // Verificar stock antes de procesar
            foreach ($request->items as $item) {
                $stock = InventoryStock::where('product_id', $item['product_id'])
                    ->where('branch_id', $request->branch_id)
                    ->first();
                
                if (!$stock || $stock->quantity < $item['quantity']) {
                    $product = Product::find($item['product_id']);
                    return response()->json([
                        'error' => "Stock insuficiente para el producto: {$product->name}",
                        'available' => $stock ? $stock->quantity : 0,
                        'requested' => $item['quantity']
                    ], 400);
                }
            }
            
            // Calcular totales
            $subtotal = 0;
            foreach ($request->items as $item) {
                $subtotal += $item['quantity'] * $item['unit_price'];
            }
            
            $discount = 0;
            // Aplicar descuento por puntos si es cliente
            if ($request->customer_id) {
                // Aquí iría lógica de descuento por puntos
            }
            
            $tax = $subtotal * 0.13; // 13% IVA
            $total = $subtotal - $discount + $tax;
            
            // Generar número de factura
            $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            
            // Crear venta
            $sale = Sale::create([
                'invoice_number' => $invoiceNumber,
                'customer_id' => $request->customer_id,
                'branch_id' => $request->branch_id,
                'user_id' => Auth::id(),
                'sale_date' => now(),
                'status' => 'completed',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'total' => $total,
                'notes' => $request->notes
            ]);
            
            // Crear items de venta
            foreach ($request->items as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount' => 0,
                    'subtotal' => $item['quantity'] * $item['unit_price']
                ]);
            }
            
            // Registrar pago
            SalePayment::create([
                'sale_id' => $sale->id,
                'payment_method' => $request->payment_method,
                'amount' => $total,
                'reference' => 'Pago de venta ' . $invoiceNumber
            ]);
            
            DB::commit();
            
            // Disparar evento para actualizar inventario, puntos y notificaciones
            event(new SaleCompleted($sale));
            
            // Cargar relaciones
            $sale->load(['items.product', 'customer', 'branch', 'payments']);
            
            return response()->json([
                'message' => 'Venta registrada exitosamente',
                'sale' => $sale,
                'invoice' => [
                    'number' => $invoiceNumber,
                    'date' => now()->format('d/m/Y H:i'),
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'tax' => $tax,
                    'total' => $total
                ]
            ], 201);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Error al procesar venta: ' . $e->getMessage()], 500);
        }
    }
    
    // Listar ventas
    public function getSales(Request $request)
    {
        $query = Sale::with(['items.product', 'customer', 'branch', 'user', 'payments']);
        
        // Filtros
        if ($request->branch_id) {
            $query->where('branch_id', $request->branch_id);
        }
        
        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->start_date) {
            $query->whereDate('sale_date', '>=', $request->start_date);
        }
        
        if ($request->end_date) {
            $query->whereDate('sale_date', '<=', $request->end_date);
        }
        
        $sales = $query->orderBy('created_at', 'desc')->get();
        
        return response()->json($sales);
    }
    
    // Obtener una venta específica
    public function getSale($id)
    {
        $sale = Sale::with(['items.product', 'items.product.category', 'items.product.brand', 'customer', 'branch', 'user', 'payments'])
            ->find($id);
        
        if (!$sale) {
            return response()->json(['error' => 'Venta no encontrada'], 404);
        }
        
        return response()->json($sale);
    }
    
    // Cancelar venta
    public function cancelSale($id)
    {
        $sale = Sale::find($id);
        
        if (!$sale) {
            return response()->json(['error' => 'Venta no encontrada'], 404);
        }
        
        if ($sale->status == 'cancelled') {
            return response()->json(['error' => 'La venta ya está cancelada'], 400);
        }
        
        DB::beginTransaction();
        
        try {
            // Revertir inventario (devolver stock)
            foreach ($sale->items as $item) {
                $stock = InventoryStock::where('product_id', $item->product_id)
                    ->where('branch_id', $sale->branch_id)
                    ->first();
                
                if ($stock) {
                    $stock->quantity += $item->quantity;
                    $stock->save();
                }
            }
            
            $sale->status = 'cancelled';
            $sale->save();
            
            DB::commit();
            
            return response()->json([
                'message' => 'Venta cancelada exitosamente',
                'sale' => $sale
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Error al cancelar venta: ' . $e->getMessage()], 500);
        }
    }
    
    // Obtener productos disponibles para venta
    public function getAvailableProducts(Request $request)
    {
        $branchId = $request->branch_id;
        
        if (!$branchId) {
            return response()->json(['error' => 'Se requiere branch_id'], 400);
        }
        
        $products = Product::with(['category', 'brand'])
            ->where('status', true)
            ->get();
        
        foreach ($products as $product) {
            $stock = InventoryStock::where('product_id', $product->id)
                ->where('branch_id', $branchId)
                ->first();
            
            $product->available_stock = $stock ? $stock->quantity : 0;
        }
        
        // Filtrar productos con stock > 0
        $products = $products->filter(function ($product) {
            return $product->available_stock > 0;
        });
        
        return response()->json($products->values());
    }
}