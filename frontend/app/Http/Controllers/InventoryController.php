<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function index()
    {
        $balance = $this->api->getBalance();
        $branches = $this->api->getBranches();
        $products = $this->api->getProducts();
        
        return view('inventory.index', compact('balance', 'branches', 'products'));
    }

    public function stock(Request $request)
    {
        $productId = $request->get('product_id');
        $branchId = $request->get('branch_id');
        
        if ($productId) {
            $stock = $this->api->getProductStock($productId);
            $products = $this->api->getProducts();
            $branches = $this->api->getBranches();
            return view('inventory.stock', compact('stock', 'products', 'branches', 'productId', 'branchId'));
        }
        
        $balance = $this->api->getBalance($branchId);
        $products = $this->api->getProducts();
        $branches = $this->api->getBranches();
        
        return view('inventory.stock', compact('balance', 'products', 'branches', 'branchId'));
    }

    public function kardex($productId)
    {
        $product = $this->api->getProduct($productId);
        $kardex = $this->api->getKardex($productId);
        $branches = $this->api->getBranches();
        
        return view('inventory.kardex', compact('product', 'kardex', 'branches', 'productId'));
    }

    public function addStock(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'branch_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
            'unit_cost' => 'required|numeric|min:0',
            'description' => 'nullable|string'
        ]);

        $response = $this->api->addStock($request->all());

        if (isset($response['error'])) {
            return back()->with('error', $response['message'] ?? 'Error al agregar stock');
        }

        return redirect('/inventory')->with('success', 'Stock agregado exitosamente');
    }

    public function removeStock(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'branch_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|in:loss,expired,damaged',
            'description' => 'nullable|string'
        ]);

        $response = $this->api->removeStock($request->all());

        if (isset($response['error'])) {
            return back()->with('error', $response['message'] ?? 'Error al remover stock');
        }

        return redirect('/inventory')->with('success', 'Stock removido exitosamente');
    }

    public function transfer(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'from_branch_id' => 'required|integer',
            'to_branch_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string'
        ]);

        $response = $this->api->transferStock($request->all());

        if (isset($response['error'])) {
            return back()->with('error', $response['message'] ?? 'Error en transferencia');
        }

        return redirect('/inventory')->with('success', 'Transferencia realizada');
    }

    public function loadExcel(Request $request)
    {
        $request->validate([
            'data' => 'required|array',
            'data.*.barcode' => 'required|string',
            'data.*.branch_name' => 'required|string',
            'data.*.quantity' => 'required|integer|min:0',
            'data.*.cost' => 'required|numeric|min:0'
        ]);

        $response = $this->api->loadInventory($request->all());

        if (isset($response['error'])) {
            return back()->with('error', $response['message'] ?? 'Error al cargar inventario');
        }

        $message = "Carga completada. Procesados: {$response['processed']}";
        if (count($response['errors']) > 0) {
            $message .= " - Errores: " . implode(', ', $response['errors']);
        }

        return redirect('/inventory')->with('success', $message);
    }
}