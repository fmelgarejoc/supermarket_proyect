<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function index()
    {
        $customers = $this->api->getCustomers();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'required|email',
            'document_number' => 'required|string',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'birth_date' => 'nullable|date'
        ]);

        $response = $this->api->createCustomer($request->all());

        if (isset($response['error'])) {
            return back()->with('error', $response['message'] ?? 'Error al crear cliente');
        }

        return redirect('/customers')->with('success', 'Cliente registrado exitosamente');
    }

    public function show($id)
    {
        $customer = $this->api->getCustomer($id);
        $history = $this->api->getCustomerHistory($id);
        
        if (isset($customer['error'])) {
            return redirect('/customers')->with('error', 'Cliente no encontrado');
        }

        return view('customers.show', compact('customer', 'history'));
    }

    public function history($id)
    {
        $history = $this->api->getCustomerHistory($id);
        $customer = $this->api->getCustomer($id);
        
        if (isset($history['error'])) {
            return redirect('/customers')->with('error', 'Cliente no encontrado');
        }

        return view('customers.history', compact('history', 'customer'));
    }

    public function assignPoints(Request $request, $id)
    {
        $request->validate([
            'points' => 'required|integer|min:1',
            'concept' => 'required|string'
        ]);

        $response = $this->api->assignPoints($id, $request->all());

        if (isset($response['error'])) {
            return back()->with('error', $response['message'] ?? 'Error al asignar puntos');
        }

        return back()->with('success', "Se asignaron {$request->points} puntos al cliente");
    }
}