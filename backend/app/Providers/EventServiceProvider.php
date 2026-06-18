<?php

namespace App\Providers;

use App\Events\SaleCompleted;
use App\Listeners\UpdateInventoryOnSale;
use App\Listeners\AssignPointsToCustomer;
use App\Listeners\SendSaleNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        SaleCompleted::class => [
            UpdateInventoryOnSale::class,
            AssignPointsToCustomer::class,
            SendSaleNotification::class,
        ],
    ];

    public function boot(): void
    {
        //
    }
}