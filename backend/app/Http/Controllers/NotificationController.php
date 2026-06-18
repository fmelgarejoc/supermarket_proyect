<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Listar notificaciones
    public function getNotifications(Request $request)
    {
        $query = Notification::query();
        
        if ($request->recipient_type) {
            $query->where('recipient_type', $request->recipient_type);
        }
        
        if ($request->recipient_id) {
            $query->where('recipient_id', $request->recipient_id);
        }
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->notification_type) {
            $query->where('notification_type', $request->notification_type);
        }
        
        $notifications = $query->orderBy('created_at', 'desc')->get();
        
        return response()->json($notifications);
    }
    
    // Obtener notificaciones de un cliente
    public function getCustomerNotifications($customerId)
    {
        $notifications = Notification::where('recipient_type', 'customer')
            ->where('recipient_id', $customerId)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return response()->json($notifications);
    }
    
    // Obtener una notificación específica
    public function getNotification($id)
    {
        $notification = Notification::find($id);
        
        if (!$notification) {
            return response()->json(['error' => 'Notificación no encontrada'], 404);
        }
        
        return response()->json($notification);
    }
}