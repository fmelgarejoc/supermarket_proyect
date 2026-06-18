<?php

namespace App\Http\Controllers;

use App\Services\ApiService;

class DashboardController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    public function index()
    {
        // Obtener datos para el dashboard
        $companies = $this->api->getCompanies();
        $products = $this->api->getProducts();
        $branches = $this->api->getBranches();
        $balance = $this->api->getBalance();
        $customers = $this->api->getCustomers();
        $sales = $this->api->getSales();

        return view('dashboard', compact('companies', 'products', 'branches', 'balance', 'customers', 'sales'));
    }
}