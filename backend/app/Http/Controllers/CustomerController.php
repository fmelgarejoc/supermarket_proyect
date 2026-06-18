<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\PointsHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    // Registrar cliente
    public function createCustomer(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:cust_customers',
            'phone' => 'nullable|string',
            'document_number' => 'required|string|unique:cust_customers',
            'address' => 'nullable|string',
            'birth_date' => 'nullable|date'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $customer = Customer::create([
            'name' => $request->name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'document_number' => $request->document_number,
            'address' => $request->address,
            'birth_date' => $request->birth_date,
            'registration_date' => now(),
            'total_points' => 0,
            'total_spent' => 0,
            'status' => true
        ]);
        
        return response()->json([
            'message' => 'Cliente registrado exitosamente',
            'customer' => $customer
        ], 201);
    }
    
    // Listar clientes
    public function getCustomers(Request $request)
    {
        $query = Customer::query();
        
        if ($request->membership_level) {
            $query->where('membership_level', $request->membership_level);
        }
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        $customers = $query->orderBy('name')->get();
        
        return response()->json($customers);
    }
    
    // Obtener cliente específico
    public function getCustomer($id)
    {
        $customer = Customer::find($id);
        
        if (!$customer) {
            return response()->json(['error' => 'Cliente no encontrado'], 404);
        }
        
        return response()->json($customer);
    }
    
    // Actualizar cliente
    public function updateCustomer(Request $request, $id)
    {
        $customer = Customer::find($id);
        
        if (!$customer) {
            return response()->json(['error' => 'Cliente no encontrado'], 404);
        }
        
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:cust_customers,email,' . $id,
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'status' => 'sometimes|boolean'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $customer->update($request->all());
        
        return response()->json([
            'message' => 'Cliente actualizado exitosamente',
            'customer' => $customer
        ]);
    }
    
    // Obtener historial del cliente
    public function getCustomerHistory($id)
    {
        $customer = Customer::with(['pointsHistory', 'redemptions', 'sales'])->find($id);
        
        if (!$customer) {
            return response()->json(['error' => 'Cliente no encontrado'], 404);
        }
        
        return response()->json([
            'customer' => $customer,
            'points_history' => $customer->pointsHistory,
            'redemptions' => $customer->redemptions,
            'purchases' => $customer->sales,
            'total_points' => $customer->total_points,
            'total_spent' => $customer->total_spent,
            'membership_level' => $customer->membership_level
        ]);
    }
    
    // Asignar puntos manualmente
    public function assignPoints(Request $request, $id)
    {
        $customer = Customer::find($id);
        
        if (!$customer) {
            return response()->json(['error' => 'Cliente no encontrado'], 404);
        }
        
        $validator = Validator::make($request->all(), [
            'points' => 'required|integer|min:1',
            'concept' => 'required|string'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $customer->addPoints($request->points, $request->concept);
        
        return response()->json([
            'message' => 'Puntos asignados exitosamente',
            'customer' => $customer,
            'points_assigned' => $request->points,
            'total_points' => $customer->total_points
        ]);
    }
    
    // Redimir puntos
    public function redeemPoints(Request $request, $id)
    {
        $customer = Customer::find($id);
        
        if (!$customer) {
            return response()->json(['error' => 'Cliente no encontrado'], 404);
        }
        
        $validator = Validator::make($request->all(), [
            'points' => 'required|integer|min:100',
            'sale_id' => 'nullable|exists:sales_sales,id'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        if ($customer->total_points < $request->points) {
            return response()->json([
                'error' => 'Puntos insuficientes',
                'available_points' => $customer->total_points,
                'requested_points' => $request->points
            ], 400);
        }
        
        $discountAmount = $customer->redeemPoints($request->points, $request->sale_id);
        
        return response()->json([
            'message' => 'Puntos redimidos exitosamente',
            'points_used' => $request->points,
            'discount_amount' => $discountAmount,
            'remaining_points' => $customer->total_points
        ]);
    }
}