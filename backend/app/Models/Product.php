<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'prod_products';
    
    protected $fillable = [
        'name',
        'barcode',
        'description',
        'image_url',  // Agregar este campo
        'category_id',
        'brand_id',
        'base_price',
        'status'
    ];
    
    protected $casts = [
        'status' => 'boolean',
        'base_price' => 'decimal:2'
    ];
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
    
    // Método helper para obtener URL de imagen por defecto
    public function getImageAttribute()
    {
        return $this->image_url ?? 'https://via.placeholder.com/300x300?text=Sin+Imagen';
    }
}