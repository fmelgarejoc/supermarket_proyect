<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Redemption extends Model
{
    protected $table = 'cust_redemptions';
    
    protected $fillable = [
        'customer_id',
        'points_used',
        'discount_amount',
        'sale_id'
    ];
    
    protected $casts = [
        'points_used' => 'integer',
        'discount_amount' => 'decimal:2'
    ];
    
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}