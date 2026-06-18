<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('inv_stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('prod_products');
            $table->foreignId('branch_id')->constrained('comp_branches');
            $table->integer('quantity')->default(0);
            $table->decimal('average_cost', 10, 2)->default(0);
            $table->timestamps();
            
            // Un producto no puede tener duplicado la misma sucursal
            $table->unique(['product_id', 'branch_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('inv_stock');
    }
};