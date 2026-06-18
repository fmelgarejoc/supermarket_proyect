<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('cust_points_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('cust_customers')->onDelete('cascade');
            $table->enum('type', ['earned', 'redeemed', 'expired', 'adjusted']);
            $table->integer('points');
            $table->string('concept');
            $table->foreignId('sale_id')->nullable()->constrained('sales_sales');
            $table->date('expiration_date')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cust_points_history');
    }
};