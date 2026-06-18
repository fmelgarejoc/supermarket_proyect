<?php

namespace App\Listeners;

use App\Events\SaleCompleted;
use App\Models\Customer;
use App\Models\Notification;
use Illuminate\Support\Facades\Log;

class SendSaleNotification
{
    public function handle(SaleCompleted $event)
    {
        $sale = $event->sale;
        
        // Obtener el cliente si existe
        $customer = null;
        if ($sale->customer_id) {
            $customer = Customer::find($sale->customer_id);
        }
        
        // Preparar contenido de la notificación
        $content = "Venta registrada exitosamente\n";
        $content .= "Factura: {$sale->invoice_number}\n";
        $content .= "Fecha: {$sale->sale_date->format('d/m/Y H:i')}\n";
        $content .= "Total: Bs. " . number_format($sale->total, 2) . "\n";
        $content .= "Sucursal: {$sale->branch->name}\n";
        
        if ($customer) {
            $content .= "\nCliente: {$customer->full_name}\n";
            $content .= "Puntos acumulados: " . $customer->total_points . " pts\n";
        }
        
        // Registrar notificación por correo (simulado)
        if ($customer) {
            Notification::create([
                'notification_type' => 'email',
                'recipient_type' => 'customer',
                'recipient_id' => $customer->id,
                'subject' => 'Confirmación de compra - ' . $sale->invoice_number,
                'content' => $content,
                'reference_type' => 'sale',
                'reference_id' => $sale->id,
                'status' => 'sent',
                'sent_at' => now()
            ]);
        }
        
        // Registrar notificación SMS (simulado)
        if ($customer && $customer->phone) {
            Notification::create([
                'notification_type' => 'sms',
                'recipient_type' => 'customer',
                'recipient_id' => $customer->id,
                'subject' => 'Compra confirmada',
                'content' => "Compra por Bs. {$sale->total} registrada. Factura: {$sale->invoice_number}",
                'reference_type' => 'sale',
                'reference_id' => $sale->id,
                'status' => 'sent',
                'sent_at' => now()
            ]);
        }
        
        // Log de la notificación
        Log::info('Notificación de venta enviada', [
            'sale_id' => $sale->id,
            'customer_id' => $sale->customer_id,
            'notification_type' => 'sale_completed'
        ]);
    }
}