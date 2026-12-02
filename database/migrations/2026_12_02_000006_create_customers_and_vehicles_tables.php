<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('document_number', 30)->nullable()->unique();
            $table->string('phone', 40)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('address', 255)->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['name', 'is_active']);
        });

        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->string('plate', 30)->unique();
            $table->string('brand_model', 120); // Ej: Toyota Hilux 2.8
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('engine_type', 40)->nullable(); // Gasolina, Diésel, Híbrido, Maquinaria
            $table->string('recommended_viscosity', 40)->nullable(); // Ej: 15W-40, 5W-30
            $table->unsignedInteger('last_mileage')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('customer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
        Schema::dropIfExists('customers');
    }
};
