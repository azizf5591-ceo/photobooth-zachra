<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photobooth_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_code')->unique();
            $table->string('frame_name');
            $table->unsignedTinyInteger('total_shots')->default(3);
            $table->unsignedInteger('price')->default(0);
            $table->string('payment_method')->default('qris');
            $table->string('full_frame_path')->nullable();
            $table->string('gif_path')->nullable();
            $table->json('single_photos_json')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photobooth_sessions');
    }
};