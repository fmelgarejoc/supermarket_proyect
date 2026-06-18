<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'cust_customers';
    
    protected $fillable = [
        'name',
        'last_name',
        'email',
        'phone',
        'document_number',
        'address',
        'birth_date',
        'registration_date',
        'membership_level',
        'total_points',
        'total_spent',
        'status'
    ];
    
    protected $casts = [
        'birth_date' => 'date',
        'registration_date' => 'datetime',
        'total_points' => 'integer',
        'total_spent' => 'decimal:2',
        'status' => 'boolean'
    ];
    
    public function pointsHistory()
    {
        return $this->hasMany(PointsHistory::class);
    }
    
    public function redemptions()
    {
        return $this->hasMany(Redemption::class);
    }
    
    public function sales()
    {
        return $this->hasMany(Sale::class, 'customer_id');
    }
    
    // Método para agregar puntos
    public function addPoints($points, $concept, $saleId = null)
    {
        $this->total_points += $points;
        $this->save();
        
        PointsHistory::create([
            'customer_id' => $this->id,
            'type' => 'earned',
            'points' => $points,
            'concept' => $concept,
            'sale_id' => $saleId,
            'expiration_date' => now()->addMonths(12)
        ]);
    }
    
    // Método para redimir puntos
    public function redeemPoints($points, $saleId)
    {
        if ($this->total_points < $points) {
            throw new \Exception('Puntos insuficientes');
        }
        
        $discountAmount = $points / 100; // 100 puntos = 1 unidad monetaria
        
        $this->total_points -= $points;
        $this->save();
        
        PointsHistory::create([
            'customer_id' => $this->id,
            'type' => 'redeemed',
            'points' => $points,
            'concept' => 'Canje de puntos por descuento',
            'sale_id' => $saleId
        ]);
        
        Redemption::create([
            'customer_id' => $this->id,
            'points_used' => $points,
            'discount_amount' => $discountAmount,
            'sale_id' => $saleId
        ]);
        
        return $discountAmount;
    }
    
    // Actualizar nivel de membresía
    public function updateMembershipLevel()
    {
        if ($this->total_spent >= 10000) {
            $this->membership_level = 'platinum';
        } elseif ($this->total_spent >= 5000) {
            $this->membership_level = 'gold';
        } elseif ($this->total_spent >= 1000) {
            $this->membership_level = 'silver';
        } else {
            $this->membership_level = 'bronze';
        }
        $this->save();
    }
    
    // Obtener nombre completo
    public function getFullNameAttribute()
    {
        return $this->name . ' ' . $this->last_name;
    }
}