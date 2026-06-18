<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    // ========== PRODUCTOS ==========
    
    public function createProduct(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'barcode' => 'required|string|unique:prod_products',
            'category_id' => 'required|exists:prod_categories,id',
            'brand_id' => 'required|exists:prod_brands,id',
            'base_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url'  // Validar que sea una URL válida
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $product = Product::create($request->all());
        $product->load(['category', 'brand']);
        
        return response()->json([
            'message' => 'Producto creado exitosamente',
            'product' => $product
        ], 201);
    }
    
    public function getProducts()
    {
        $products = Product::with(['category', 'brand'])->get();
        return response()->json($products);
    }
    
    public function getProduct($id)
    {
        $product = Product::with(['category', 'brand'])->find($id);
        
        if (!$product) {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }
        
        return response()->json($product);
    }
    
    public function updateProduct(Request $request, $id)
    {
        $product = Product::find($id);
        
        if (!$product) {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }
        
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'barcode' => 'sometimes|string|unique:prod_products,barcode,' . $id,
            'category_id' => 'sometimes|exists:prod_categories,id',
            'brand_id' => 'sometimes|exists:prod_brands,id',
            'base_price' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|boolean',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url'  // Agregar validación
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $product->update($request->all());
        $product->load(['category', 'brand']);
        
        return response()->json([
            'message' => 'Producto actualizado exitosamente',
            'product' => $product
        ]);
    }
    
    public function deleteProduct($id)
    {
        $product = Product::find($id);
        
        if (!$product) {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }
        
        $product->delete();
        
        return response()->json(['message' => 'Producto eliminado exitosamente']);
    }
    
    // ========== CATEGORÍAS ==========
    
    public function createCategory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:prod_categories',
            'description' => 'nullable|string'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $category = Category::create($request->all());
        
        return response()->json([
            'message' => 'Categoría creada exitosamente',
            'category' => $category
        ], 201);
    }
    
    public function getCategories()
    {
        $categories = Category::with('products')->get();
        return response()->json($categories);
    }
    
    public function getCategory($id)
    {
        $category = Category::with('products')->find($id);
        
        if (!$category) {
            return response()->json(['error' => 'Categoría no encontrada'], 404);
        }
        
        return response()->json($category);
    }
    
    public function updateCategory(Request $request, $id)
    {
        $category = Category::find($id);
        
        if (!$category) {
            return response()->json(['error' => 'Categoría no encontrada'], 404);
        }
        
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|unique:prod_categories,name,' . $id,
            'description' => 'nullable|string',
            'status' => 'sometimes|boolean'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $category->update($request->all());
        
        return response()->json([
            'message' => 'Categoría actualizada exitosamente',
            'category' => $category
        ]);
    }
    
    public function deleteCategory($id)
    {
        $category = Category::find($id);
        
        if (!$category) {
            return response()->json(['error' => 'Categoría no encontrada'], 404);
        }
        
        // Verificar si tiene productos asociados
        if ($category->products()->count() > 0) {
            return response()->json(['error' => 'No se puede eliminar la categoría porque tiene productos asociados'], 400);
        }
        
        $category->delete();
        
        return response()->json(['message' => 'Categoría eliminada exitosamente']);
    }
    
    // ========== MARCAS ==========
    
    public function createBrand(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:prod_brands',
            'description' => 'nullable|string'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $brand = Brand::create($request->all());
        
        return response()->json([
            'message' => 'Marca creada exitosamente',
            'brand' => $brand
        ], 201);
    }
    
    public function getBrands()
    {
        $brands = Brand::with('products')->get();
        return response()->json($brands);
    }
    
    public function getBrand($id)
    {
        $brand = Brand::with('products')->find($id);
        
        if (!$brand) {
            return response()->json(['error' => 'Marca no encontrada'], 404);
        }
        
        return response()->json($brand);
    }
    
    public function updateBrand(Request $request, $id)
    {
        $brand = Brand::find($id);
        
        if (!$brand) {
            return response()->json(['error' => 'Marca no encontrada'], 404);
        }
        
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|unique:prod_brands,name,' . $id,
            'description' => 'nullable|string',
            'status' => 'sometimes|boolean'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $brand->update($request->all());
        
        return response()->json([
            'message' => 'Marca actualizada exitosamente',
            'brand' => $brand
        ]);
    }
    
    public function deleteBrand($id)
    {
        $brand = Brand::find($id);
        
        if (!$brand) {
            return response()->json(['error' => 'Marca no encontrada'], 404);
        }
        
        // Verificar si tiene productos asociados
        if ($brand->products()->count() > 0) {
            return response()->json(['error' => 'No se puede eliminar la marca porque tiene productos asociados'], 400);
        }
        
        $brand->delete();
        
        return response()->json(['message' => 'Marca eliminada exitosamente']);
    }
}