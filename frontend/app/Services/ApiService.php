<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class ApiService
{
    protected $baseUrl;
    protected $token;

    public function __construct()
    {
        //http://127.0.0.1:8000
        $this->baseUrl = env('API_BASE_URL', 'http://localhost:8000/api');
        //$this->baseUrl = env('API_BASE_URL', 'https://practicauab.whf.bz/api');
        $this->token = Session::get('api_token');
    }

    /**
     * Configurar headers con token
     */
    protected function headers()
    {
        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];

        if ($this->token) {
            $headers['Authorization'] = 'Bearer ' . $this->token;
        }

        return $headers;
    }

    /**
     * Manejar respuestas de la API
     */
    protected function handleResponse($response)
    {
        if ($response->successful()) {
            return $response->json();
        }

        // Si es error 401, redirigir a login
        if ($response->status() == 401) {
            Session::forget('api_token');
            Session::forget('user');
            return ['error' => true, 'message' => 'Sesión expirada. Inicia sesión nuevamente.'];
        }

        // Retornar error con estructura consistente
        return [
            'error' => true,
            'message' => $response->json()['message'] ?? 'Error en la petición',
            'errors' => $response->json()['errors'] ?? null
        ];
    }

    // ========== AUTH ==========
    public function login($email, $password)
    {
        $response = Http::withHeaders($this->headers())
            ->post($this->baseUrl . '/login', [
                'email' => $email,
                'password' => $password
            ]);

        if ($response->successful()) {
            $data = $response->json();
            Session::put('api_token', $data['token']);
            Session::put('user', $data['user']);
            return $data;
        }

        return $this->handleResponse($response);
    }

    public function register($data)
    {
        $response = Http::withHeaders($this->headers())
            ->post($this->baseUrl . '/register', $data);

        return $this->handleResponse($response);
    }

    public function logout()
    {
        $response = Http::withHeaders($this->headers())
            ->post($this->baseUrl . '/logout');

        Session::forget('api_token');
        Session::forget('user');

        return $this->handleResponse($response);
    }

    // ========== COMPANY ==========
    public function createCompany($data)
    {
        $response = Http::withHeaders($this->headers())
            ->post($this->baseUrl . '/company/companies', $data);

        return $this->handleResponse($response);
    }

    public function getCompanies()
    {
        $response = Http::withHeaders($this->headers())
            ->get($this->baseUrl . '/company/companies');

        return $this->handleResponse($response);
    }

    public function createBranch($data)
    {
        $response = Http::withHeaders($this->headers())
            ->post($this->baseUrl . '/company/branches', $data);

        return $this->handleResponse($response);
    }

    public function getBranches()
    {
        $response = Http::withHeaders($this->headers())
            ->get($this->baseUrl . '/company/branches');

        return $this->handleResponse($response);
    }
    public function updateCompany($id, $data)
    {
        $response = Http::withHeaders($this->headers())
            ->put($this->baseUrl . '/company/companies/' . $id, $data);

        return $this->handleResponse($response);
    }
    public function updateBranch($id, $data)
    {
        $response = Http::withHeaders($this->headers())
            ->put($this->baseUrl . '/company/branches/' . $id, $data);

        return $this->handleResponse($response);
    }
    // ========== PRODUCTS ==========
    public function createCategory($data)
    {
        $response = Http::withHeaders($this->headers())
            ->post($this->baseUrl . '/products/categories', $data);

        return $this->handleResponse($response);
    }

    public function getCategories()
    {
        $response = Http::withHeaders($this->headers())
            ->get($this->baseUrl . '/products/categories');

        $result = $this->handleResponse($response);
        
        // Si hay error, retornar array vacío
        if (isset($result['error'])) {
            return [];
        }
        
        return $result;
    }

    public function createBrand($data)
    {
        $response = Http::withHeaders($this->headers())
            ->post($this->baseUrl . '/products/brands', $data);

        return $this->handleResponse($response);
    }

    public function getBrands()
    {
        $response = Http::withHeaders($this->headers())
            ->get($this->baseUrl . '/products/brands');

        $result = $this->handleResponse($response);
        
        // Si hay error, retornar array vacío
        if (isset($result['error'])) {
            return [];
        }
        
        return $result;
    }

    public function createProduct($data)
    {
        $response = Http::withHeaders($this->headers())
            ->post($this->baseUrl . '/products', $data);

        return $this->handleResponse($response);
    }

    public function getProducts()
    {
        $response = Http::withHeaders($this->headers())
            ->get($this->baseUrl . '/products');

        $result = $this->handleResponse($response);
        
        // Si hay error, retornar array vacío
        if (isset($result['error'])) {
            return [];
        }
        
        return $result;
    }

    public function getProduct($id)
    {
        $response = Http::withHeaders($this->headers())
            ->get($this->baseUrl . '/products/' . $id);

        return $this->handleResponse($response);
    }

    public function updateProduct($id, $data)
    {
        $response = Http::withHeaders($this->headers())
            ->put($this->baseUrl . '/products/' . $id, $data);

        return $this->handleResponse($response);
    }

    public function deleteProduct($id)
    {
        $response = Http::withHeaders($this->headers())
            ->delete($this->baseUrl . '/products/' . $id);

        return $this->handleResponse($response);
    }

    // ========== INVENTORY ==========
    public function addStock($data)
    {
        $response = Http::withHeaders($this->headers())
            ->post($this->baseUrl . '/inventory/input', $data);

        return $this->handleResponse($response);
    }

    public function removeStock($data)
    {
        $response = Http::withHeaders($this->headers())
            ->post($this->baseUrl . '/inventory/output', $data);

        return $this->handleResponse($response);
    }

    public function transferStock($data)
    {
        $response = Http::withHeaders($this->headers())
            ->post($this->baseUrl . '/inventory/transfer', $data);

        return $this->handleResponse($response);
    }

    public function getBalance($branchId = null)
    {
        $url = $this->baseUrl . '/inventory/balance';
        if ($branchId) {
            $url .= '?branch_id=' . $branchId;
        }

        $response = Http::withHeaders($this->headers())
            ->get($url);

        return $this->handleResponse($response);
    }

    public function getProductStock($productId)
    {
        $response = Http::withHeaders($this->headers())
            ->get($this->baseUrl . '/inventory/stock/' . $productId);

        return $this->handleResponse($response);
    }

    public function getKardex($productId, $branchId = null)
    {
        $url = $this->baseUrl . '/inventory/kardex/' . $productId;
        if ($branchId) {
            $url .= '?branch_id=' . $branchId;
        }

        $response = Http::withHeaders($this->headers())
            ->get($url);

        return $this->handleResponse($response);
    }

    public function loadInventory($data)
    {
        $response = Http::withHeaders($this->headers())
            ->post($this->baseUrl . '/inventory/load-excel', $data);

        return $this->handleResponse($response);
    }

    // ========== SALES ==========
    public function createSale($data)
    {
        $response = Http::withHeaders($this->headers())
            ->post($this->baseUrl . '/sales', $data);

        return $this->handleResponse($response);
    }

    public function getSales($filters = [])
    {
        $url = $this->baseUrl . '/sales';
        if (!empty($filters)) {
            $url .= '?' . http_build_query($filters);
        }

        $response = Http::withHeaders($this->headers())
            ->get($url);

        return $this->handleResponse($response);
    }

    public function getSale($id)
    {
        $response = Http::withHeaders($this->headers())
            ->get($this->baseUrl . '/sales/' . $id);

        return $this->handleResponse($response);
    }

    public function cancelSale($id)
    {
        $response = Http::withHeaders($this->headers())
            ->put($this->baseUrl . '/sales/' . $id . '/cancel');

        return $this->handleResponse($response);
    }

    public function getAvailableProducts($branchId)
    {
        $response = Http::withHeaders($this->headers())
            ->get($this->baseUrl . '/sales/products/available?branch_id=' . $branchId);

        return $this->handleResponse($response);
    }

    // ========== CUSTOMERS ==========
    public function createCustomer($data)
    {
        $response = Http::withHeaders($this->headers())
            ->post($this->baseUrl . '/customers', $data);

        return $this->handleResponse($response);
    }

    public function getCustomers()
    {
        $response = Http::withHeaders($this->headers())
            ->get($this->baseUrl . '/customers');

        return $this->handleResponse($response);
    }

    public function getCustomer($id)
    {
        $response = Http::withHeaders($this->headers())
            ->get($this->baseUrl . '/customers/' . $id);

        return $this->handleResponse($response);
    }

    public function getCustomerHistory($id)
    {
        $response = Http::withHeaders($this->headers())
            ->get($this->baseUrl . '/customers/' . $id . '/history');

        return $this->handleResponse($response);
    }

    public function assignPoints($id, $data)
    {
        $response = Http::withHeaders($this->headers())
            ->post($this->baseUrl . '/customers/' . $id . '/points', $data);

        return $this->handleResponse($response);
    }

    // ========== NOTIFICATIONS ==========
    public function getNotifications($filters = [])
    {
        $url = $this->baseUrl . '/notifications';
        if (!empty($filters)) {
            $url .= '?' . http_build_query($filters);
        }

        $response = Http::withHeaders($this->headers())
            ->get($url);

        return $this->handleResponse($response);
    }
}