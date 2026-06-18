<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('notif_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('notification_type'); // email, sms, push
            $table->string('recipient_type'); // customer, user, branch
            $table->unsignedBigInteger('recipient_id');
            $table->string('subject');
            $table->text('content');
            $table->string('reference_type')->nullable(); // sale, transfer, points, promotion
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('status')->default('pending'); // pending, sent, failed
            $table->datetime('sent_at')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notif_notifications');
    }
};