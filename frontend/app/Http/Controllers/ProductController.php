<?php

namespace App\Http\Controllers;

use App\Services\ApiService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $api;

    public function __construct(ApiService $api)
    {
        $this->api = $api;
    }

    // ========== PRODUCTOS ==========
    
    public function index()
    {
        $response = $this->api->getProducts();
        $products = isset($response['error']) ? [] : $response;
        
        $categoriesResponse = $this->api->getCategories();
        $categories = isset($categoriesResponse['error']) ? [] : $categoriesResponse;
        
        $brandsResponse = $this->api->getBrands();
        $brands = isset($brandsResponse['error']) ? [] : $brandsResponse;
        
        return view('products.index', compact('products', 'categories', 'brands'));
    }

    public function create()
    {
        $categoriesResponse = $this->api->getCategories();
        $categories = isset($categoriesResponse['error']) ? [] : $categoriesResponse;
        
        $brandsResponse = $this->api->getBrands();
        $brands = isset($brandsResponse['error']) ? [] : $brandsResponse;
        
        // Verificar que sean arrays
        if (!is_array($categories)) {
            $categories = [];
        }
        if (!is_array($brands)) {
            $brands = [];
        }
        
        return view('products.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'barcode' => 'required|string',
            'category_id' => 'required|integer',
            'brand_id' => 'required|integer',
            'base_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url'
        ]);

        $response = $this->api->createProduct($request->all());

        if (isset($response['error'])) {
            return back()->with('error', $response['message'] ?? 'Error al crear producto');
        }

        return redirect('/products')->with('success', 'Producto creado exitosamente');
    }

    public function edit($id)
    {
        $productResponse = $this->api->getProduct($id);
        $product = isset($productResponse['error']) ? null : $productResponse;
        
        if (!$product) {
            return redirect('/products')->with('error', 'Producto no encontrado');
        }
        
        $categoriesResponse = $this->api->getCategories();
        $categories = isset($categoriesResponse['error']) ? [] : $categoriesResponse;
        
        $brandsResponse = $this->api->getBrands();
        $brands = isset($brandsResponse['error']) ? [] : $brandsResponse;
        
        // Verificar que sean arrays
        if (!is_array($categories)) {
            $categories = [];
        }
        if (!is_array($brands)) {
            $brands = [];
        }

        return view('products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'sometimes|string',
            'barcode' => 'sometimes|string',
            'category_id' => 'sometimes|integer',
            'brand_id' => 'sometimes|integer',
            'base_price' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|boolean',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url'
        ]);

        $response = $this->api->updateProduct($id, $request->all());

        if (isset($response['error'])) {
            return back()->with('error', $response['message'] ?? 'Error al actualizar');
        }

        return redirect('/products')->with('success', 'Producto actualizado');
    }

    public function destroy($id)
    {
        $response = $this->api->deleteProduct($id);

        if (isset($response['error'])) {
            return back()->with('error', $response['message'] ?? 'Error al eliminar');
        }

        return redirect('/products')->with('success', 'Producto eliminado');
    }

    // ========== CATEGORÍAS ==========
    
    public function categories()
    {
        $response = $this->api->getCategories();
        $categories = isset($response['error']) ? [] : $response;
        
        if (!is_array($categories)) {
            $categories = [];
        }
        
        return view('products.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string'
        ]);

        $response = $this->api->createCategory($request->all());

        if (isset($response['error'])) {
            return back()->with('error', $response['message'] ?? 'Error al crear categoría');
        }

        return redirect('/categories')->with('success', 'Categoría creada');
    }

    // ========== MARCAS ==========
    
    public function brands()
    {
        $response = $this->api->getBrands();
        $brands = isset($response['error']) ? [] : $response;
        
        if (!is_array($brands)) {
            $brands = [];
        }
        
        return view('products.brands', compact('brands'));
    }

    public function storeBrand(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string'
        ]);

        $response = $this->api->createBrand($request->all());

        if (isset($response['error'])) {
            return back()->with('error', $response['message'] ?? 'Error al crear marca');
        }

        return redirect('/brands')->with('success', 'Marca creada');
    }
}