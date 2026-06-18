<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PointsHistory extends Model
{
    protected $table = 'cust_points_history';
    
    protected $fillable = [
        'customer_id',
        'type',
        'points',
        'concept',
        'sale_id',
        'expiration_date'
    ];
    
    protected $casts = [
        'points' => 'integer',
        'expiration_date' => 'date'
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