<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('rider_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('item_details');
            $table->decimal('item_budget', 10, 2);
            $table->string('store_location');
            $table->string('delivery_location');
            $table->string('contact_number');
            $table->text('notes')->nullable();
            $table->decimal('distance_km', 8, 2)->default(0);
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->string('payment_method')->default('COD');
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};