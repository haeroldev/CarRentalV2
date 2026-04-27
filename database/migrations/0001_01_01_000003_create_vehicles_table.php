<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('make'); // e.g., Honda, Toyota, BMW
            $table->string('model'); // e.g., Civic, Corolla, 320i
            $table->integer('year'); // Manufacturing year
            $table->string('registration_number')->unique(); // Vehicle registration plate
            $table->string('license_plate')->unique(); // License plate number
            $table->enum('vehicle_type', ['sedan', 'suv', 'truck', 'luxury', 'van', 'compact']); // Type of vehicle
            $table->enum('fuel_type', ['petrol', 'diesel', 'hybrid', 'electric']); // Fuel type
            $table->enum('transmission', ['manual', 'automatic']); // Transmission type
            $table->integer('seats'); // Number of seats
            $table->decimal('price_per_day', 8, 2); // Daily rental price
            $table->text('description')->nullable(); // Vehicle description
            $table->string('color')->nullable(); // Vehicle color
            $table->string('vin')->nullable(); // Vehicle Identification Number
            $table->integer('mileage')->default(0); // Current mileage
            $table->enum('status', ['available', 'rented', 'maintenance', 'retired'])->default('available'); // Vehicle status
            $table->string('image')->nullable(); // Vehicle image path
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
