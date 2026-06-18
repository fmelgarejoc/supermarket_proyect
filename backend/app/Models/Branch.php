<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $table = 'comp_branches';
    
    protected $fillable = ['company_id', 'name', 'address', 'city', 'phone'];
    
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}