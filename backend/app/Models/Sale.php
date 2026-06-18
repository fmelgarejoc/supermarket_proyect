<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $table = 'sales_sales';
    
    protected $fillable = [
        'invoice_number',
        'customer_id',
        'branch_id',
        'user_id',
        'sale_date',
        'status',
        'subtotal',
        'discount',
        'tax',
        'total',
        'notes'
    ];
    
    protected $casts = [
        'sale_date' => 'datetime',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2'
    ];
    
    public function items()
    {
        return $this->hasMany(SaleItem::class, 'sale_id');
    }
    
    public function payments()
    {
        return $this->hasMany(SalePayment::class, 'sale_id');
    }
    
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
    
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}