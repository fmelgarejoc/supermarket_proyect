<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $table = 'comp_companies';
    
    protected $fillable = ['name', 'nit', 'address', 'phone', 'email'];
    
    public function branches()
    {
        return $this->hasMany(Branch::class, 'company_id');
    }
}
