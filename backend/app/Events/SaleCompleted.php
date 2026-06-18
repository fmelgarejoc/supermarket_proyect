<?php

namespace App\Events;

use App\Models\Sale;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SaleCompleted
{
    use Dispatchable, SerializesModels;
    
    public $sale;
    
    public function __construct(Sale $sale)
    {
        $this->sale = $sale;
    }
}