<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SaleController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function index()
    {
        $sales = $this->api->getSales();
        $branches = $this->api->getBranches();
        return view('sales.index', compact('sales', 'branches'));
    }

    public function create()
    {
        $branches = $this->api->getBranches();
        $customers = $this->api->getCustomers();
        $products = $this->api->getProducts();
        return view('sales.create', compact('branches', 'customers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|integer',
            'customer_id' => 'nullable|integer',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,card,transfer,points',
            'notes' => 'nullable|string'
        ]);

        $response = $this->api->createSale($request->all());

        if (isset($response['error'])) {
            return back()->with('error', $response['error'] ?? 'Error al registrar venta');
        }

        // Guardar el ID de la venta en sesión para generar la factura
        session()->flash('sale_id', $response['sale']['id']);
        session()->flash('invoice_data', $response);

        return redirect('/sales')->with('success', 'Venta registrada exitosamente - Factura: ' . $response['invoice']['number']);
    }

    public function show($id)
    {
        $sale = $this->api->getSale($id);
        
        if (isset($sale['error'])) {
            return redirect('/sales')->with('error', 'Venta no encontrada');
        }

        return view('sales.show', compact('sale'));
    }

    public function cancel($id)
    {
        $response = $this->api->cancelSale($id);

        if (isset($response['error'])) {
            return back()->with('error', $response['error'] ?? 'Error al cancelar venta');
        }

        return redirect('/sales')->with('success', 'Venta cancelada exitosamente');
    }

    // ========== GENERAR FACTURA PDF ==========
    
    public function generateInvoice($id)
    {
        // Obtener los datos de la venta
        $sale = $this->api->getSale($id);
        
        if (isset($sale['error'])) {
            return redirect('/sales')->with('error', 'Venta no encontrada');
        }

        // Obtener datos de la compañía
        $companies = $this->api->getCompanies();
        $company = isset($companies[0]) ? $companies[0] : null;

        // Obtener datos de la sucursal
        $branch = $sale['branch'] ?? null;

        // Datos para la factura
        $data = [
            'sale' => $sale,
            'company' => $company,
            'branch' => $branch,
            'date' => now()->format('d/m/Y H:i'),
        ];

        // Generar PDF
        $pdf = Pdf::loadView('pdf.invoice', $data);
        $pdf->setPaper('A4', 'portrait');

        // Descargar el PDF
        return $pdf->download('Factura_' . $sale['invoice_number'] . '.pdf');
    }

    // Vista previa de la factura (opcional)
    public function previewInvoice($id)
    {
        $sale = $this->api->getSale($id);
        
        if (isset($sale['error'])) {
            return redirect('/sales')->with('error', 'Venta no encontrada');
        }

        $companies = $this->api->getCompanies();
        $company = isset($companies[0]) ? $companies[0] : null;
        $branch = $sale['branch'] ?? null;

        $data = [
            'sale' => $sale,
            'company' => $company,
            'branch' => $branch,
            'date' => now()->format('d/m/Y H:i'),
        ];

        return view('pdf.invoice', $data);
    }
}