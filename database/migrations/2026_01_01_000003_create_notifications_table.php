<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id('notification_id');
            $table->unsignedBigInteger('guest_id')->nullable();
            $table->string('recipient_phone', 20);
            $table->text('message_payload');
            $table->string('dispatch_status', 50);
            $table->timestamp('sent_at')->useCurrent();

            $table->foreign('guest_id')->references('guest_id')->on('guests')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};