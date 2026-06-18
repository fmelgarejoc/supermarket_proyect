<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryStock extends Model
{
    protected $table = 'inv_stock';
    
    protected $fillable = [
        'product_id',
        'branch_id',
        'quantity',
        'average_cost'
    ];
    
    protected $casts = [
        'quantity' => 'integer',
        'average_cost' => 'decimal:2'
    ];
    
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}