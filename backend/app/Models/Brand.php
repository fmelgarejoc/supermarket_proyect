<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $table = 'prod_brands';
    
    protected $fillable = [
        'name',
        'description',
        'status'
    ];
    
    protected $casts = [
        'status' => 'boolean'
    ];
    
    public function products()
    {
        return $this->hasMany(Product::class, 'brand_id');
    }
}