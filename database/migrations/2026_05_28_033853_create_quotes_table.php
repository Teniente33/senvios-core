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
        Schema::create('quotes', function (Blueprint $table) {

            $table->id();

            $table->string('quote_number')->unique();

            $table->foreignId('user_id')->nullable();

            // ORIGEN
            $table->string('origin_postal_code');

            // DESTINO
            $table->string('destination_postal_code');

            // PAQUETE
            $table->decimal('weight', 10, 2);
            $table->decimal('length', 10, 2);
            $table->decimal('width', 10, 2);
            $table->decimal('height', 10, 2);

            // COSTOS
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('fuel_charge', 10, 2)->default(0);
            $table->decimal('extended_zone_charge', 10, 2)->default(0);

            $table->decimal('total', 10, 2)->default(0);

            // CARRIER
            $table->string('carrier')->nullable();

            // STATUS
            $table->string('status')->default('draft');

            // RESPUESTA API
            $table->json('carrier_response')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
