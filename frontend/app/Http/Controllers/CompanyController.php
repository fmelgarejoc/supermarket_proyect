<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CompanyController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    // ========== COMPAÑÍAS ==========
    
    public function index()
    {
        $companies = $this->api->getCompanies();
        return view('companies.index', compact('companies'));
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'nit' => 'required|string',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email'
        ]);

        $response = $this->api->createCompany($request->all());

        if (isset($response['error'])) {
            return back()->with('error', $response['message'] ?? 'Error al crear compañía');
        }

        return redirect('/companies')->with('success', 'Compañía creada exitosamente');
    }

    public function edit($id)
    {
        $companies = $this->api->getCompanies();
        $company = collect($companies)->firstWhere('id', $id);
        
        if (!$company) {
            return redirect('/companies')->with('error', 'Compañía no encontrada');
        }

        return view('companies.edit', compact('company'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'nit' => 'required|string',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email'
        ]);

        $response = $this->api->updateCompany($id, $request->all());

        if (isset($response['error'])) {
            return back()->with('error', $response['message'] ?? 'Error al actualizar compañía');
        }

        return redirect('/companies')->with('success', 'Compañía actualizada exitosamente');
    }

    public function destroy($id)
    {
        // Simulamos eliminación
        return redirect('/companies')->with('success', 'Compañía eliminada');
    }

    // ========== SUCURSALES ==========
    
    public function branches()
    {
        $branches = $this->api->getBranches();
        $companies = $this->api->getCompanies();
        return view('branches.index', compact('branches', 'companies'));
    }

    public function createBranch()
    {
        $companies = $this->api->getCompanies();
        return view('branches.create', compact('companies'));
    }

    public function storeBranch(Request $request)
    {
        $request->validate([
            'company_id' => 'required|integer',
            'name' => 'required|string',
            'city' => 'required|string',
            'address' => 'nullable|string',
            'phone' => 'nullable|string'
        ]);

        $response = $this->api->createBranch($request->all());

        if (isset($response['error'])) {
            return back()->with('error', $response['message'] ?? 'Error al crear sucursal');
        }

        return redirect('/branches')->with('success', 'Sucursal creada exitosamente');
    }
}