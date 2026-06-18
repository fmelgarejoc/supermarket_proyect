<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('inv_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('prod_products');
            $table->foreignId('branch_id')->constrained('comp_branches');
            $table->enum('type', ['input', 'output', 'transfer_in', 'transfer_out', 'adjustment']);
            $table->integer('quantity');
            $table->decimal('unit_cost', 10, 2)->nullable();
            $table->decimal('total_cost', 10, 2)->nullable();
            $table->string('reference_type')->nullable(); // sale, purchase, transfer
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->index(['product_id', 'branch_id', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('inv_movements');
    }
};