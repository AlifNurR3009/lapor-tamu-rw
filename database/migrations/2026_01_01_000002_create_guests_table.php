<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('guests', function (Blueprint $table) {
            $table->id('guest_id');
            $table->unsignedBigInteger('user_id');
            $table->string('guest_name');
            $table->string('id_card_number', 50);
            $table->string('phone_number', 20);
            $table->text('purpose');
            $table->dateTime('arrival_date');
            $table->dateTime('departure_date');
            $table->string('id_photo_path');
            $table->string('approval_token', 50)->unique();
            $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->boolean('gate_checked_in')->default(false);
            $table->timestamps();

            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};