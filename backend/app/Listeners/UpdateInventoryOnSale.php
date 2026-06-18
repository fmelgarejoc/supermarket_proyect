<?php

namespace App\Listeners;

use App\Events\SaleCompleted;
use App\Models\InventoryStock;
use App\Models\InventoryMovement;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UpdateInventoryOnSale
{
    public function handle(SaleCompleted $event)
    {
        $sale = $event->sale;
        
        DB::beginTransaction();
        
        try {
            foreach ($sale->items as $item) {
                // Buscar stock del producto en la sucursal
                $stock = InventoryStock::where('product_id', $item->product_id)
                    ->where('branch_id', $sale->branch_id)
                    ->first();
                
                if ($stock && $stock->quantity >= $item->quantity) {
                    // Descontar stock
                    $stock->quantity -= $item->quantity;
                    $stock->save();
                    
                    // Registrar movimiento
                    InventoryMovement::create([
                        'product_id' => $item->product_id,
                        'branch_id' => $sale->branch_id,
                        'type' => 'output',
                        'quantity' => $item->quantity,
                        'reference_type' => 'sale',
                        'reference_id' => $sale->id,
                        'description' => "Venta #{$sale->invoice_number}"
                    ]);
                    
                    // Verificar si hay stock bajo (menos de 10 unidades)
                    if ($stock->quantity < 10) {
                        // Registrar notificación de stock bajo
                        Notification::create([
                            'notification_type' => 'email',
                            'recipient_type' => 'user',
                            'recipient_id' => 1, // Admin
                            'subject' => 'Stock bajo - Alerta',
                            'content' => "El producto '{$item->product->name}' tiene solo {$stock->quantity} unidades en la sucursal '{$sale->branch->name}'",
                            'reference_type' => 'inventory',
                            'reference_id' => $stock->id,
                            'status' => 'pending',
                            'sent_at' => null
                        ]);
                        
                        Log::warning('Stock bajo detectado', [
                            'product_id' => $item->product_id,
                            'product_name' => $item->product->name,
                            'branch_id' => $sale->branch_id,
                            'quantity' => $stock->quantity
                        ]);
                    }
                }
            }
            
            DB::commit();
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error actualizando inventario: ' . $e->getMessage());
        }
    }
}