<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('cust_customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('document_number')->unique();
            $table->string('address')->nullable();
            $table->date('birth_date')->nullable();
            $table->datetime('registration_date');
            $table->enum('membership_level', ['bronze', 'silver', 'gold', 'platinum'])->default('bronze');
            $table->integer('total_points')->default(0);
            $table->decimal('total_spent', 12, 2)->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cust_customers');
    }
};