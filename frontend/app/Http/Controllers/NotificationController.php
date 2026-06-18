<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function index(Request $request)
    {
        $filters = [];
        
        if ($request->recipient_type) {
            $filters['recipient_type'] = $request->recipient_type;
        }
        if ($request->recipient_id) {
            $filters['recipient_id'] = $request->recipient_id;
        }
        if ($request->status) {
            $filters['status'] = $request->status;
        }
        if ($request->notification_type) {
            $filters['notification_type'] = $request->notification_type;
        }

        $notifications = $this->api->getNotifications($filters);
        $customers = $this->api->getCustomers();
        
        return view('notifications.index', compact('notifications', 'customers'));
    }

    public function customerNotifications($customerId)
    {
        $notifications = $this->api->getNotifications([
            'recipient_type' => 'customer',
            'recipient_id' => $customerId
        ]);
        
        $customer = $this->api->getCustomer($customerId);
        
        if (isset($customer['error'])) {
            return redirect('/notifications')->with('error', 'Cliente no encontrado');
        }

        return view('notifications.customer', compact('notifications', 'customer'));
    }
}