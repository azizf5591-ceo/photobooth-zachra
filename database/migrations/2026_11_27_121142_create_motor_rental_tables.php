<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('motors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category'); // Matic, Maxi, Sport, Bebek
            $table->string('transmission')->default('Matic');
            $table->string('cc')->default('110cc');
            $table->string('plate_number')->unique();
            $table->unsignedInteger('price_per_day');
            $table->string('image_path')->nullable();
            $table->enum('status', ['available', 'rented'])->default('available');
            $table->timestamps();
        });

        Schema::create('motor_rentals', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_code')->unique();
            $table->foreignId('motor_id')->constrained('motors')->cascadeOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedInteger('total_days');
            $table->unsignedInteger('helm_qty')->default(1);
            $table->boolean('include_raincoat')->default(true);
            $table->string('guarantee_type');
            $table->unsignedInteger('deposit_amount')->default(0);
            $table->string('handover_type');
            $table->string('handover_location')->nullable();
            $table->text('notes')->nullable();
            $table->string('payment_method');
            $table->enum('payment_status', ['paid', 'cancelled'])->default('paid');
            $table->unsignedBigInteger('total_price');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('motor_rentals');
        Schema::dropIfExists('motors');
    }
};