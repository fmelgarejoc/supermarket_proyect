<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'prod_categories';
    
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
        return $this->hasMany(Product::class, 'category_id');
    }
}