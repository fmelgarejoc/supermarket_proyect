<?php

namespace App\Listeners;

use App\Events\SaleCompleted;
use App\Models\Customer;
use App\Models\Notification;
use Illuminate\Support\Facades\Log;

class AssignPointsToCustomer
{
    public function handle(SaleCompleted $event)
    {
        $sale = $event->sale;
        
        // Si no tiene cliente, no asignar puntos
        if (!$sale->customer_id) {
            return;
        }
        
        $customer = Customer::find($sale->customer_id);
        
        if (!$customer) {
            return;
        }
        
        // Calcular puntos (1 punto por cada Bs. 10 gastados)
        $pointsEarned = floor($sale->total / 10);
        
        if ($pointsEarned > 0) {
            // Agregar puntos al cliente
            $customer->addPoints($pointsEarned, "Compra #{$sale->invoice_number}", $sale->id);
            
            // Actualizar total gastado
            $customer->total_spent += $sale->total;
            $customer->updateMembershipLevel();
            $customer->save();
            
            // Registrar notificación de puntos
            Notification::create([
                'notification_type' => 'email',
                'recipient_type' => 'customer',
                'recipient_id' => $customer->id,
                'subject' => 'Puntos acumulados',
                'content' => "Has ganado {$pointsEarned} puntos por tu compra #{$sale->invoice_number}\nTotal de puntos: " . $customer->total_points,
                'reference_type' => 'points',
                'reference_id' => $sale->id,
                'status' => 'sent',
                'sent_at' => now()
            ]);
            
            Log::info('Puntos asignados al cliente', [
                'customer_id' => $customer->id,
                'points' => $pointsEarned,
                'sale_id' => $sale->id
            ]);
        }
    }
}