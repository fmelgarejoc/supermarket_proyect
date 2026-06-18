<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('cust_redemptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('cust_customers')->onDelete('cascade');
            $table->integer('points_used');
            $table->decimal('discount_amount', 10, 2);
            $table->foreignId('sale_id')->constrained('sales_sales');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cust_redemptions');
    }
};