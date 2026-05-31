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
        Schema::create('shipments', function (Blueprint $table) {

            $table->id();

            $table->string('tracking_number')->nullable();

            $table->string('status')->default('draft');

            /*
            REMITENTE
            */

            $table->string('sender_name')->nullable();
            $table->string('sender_company')->nullable();
            $table->string('sender_phone')->nullable();
            $table->string('sender_email')->nullable();

            $table->string('sender_delivery_type')->nullable();

            $table->string('sender_address')->nullable();
            $table->string('sender_interior')->nullable();
            $table->string('sender_colony')->nullable();
            $table->string('sender_city')->nullable();
            $table->string('sender_state')->nullable();
            $table->string('sender_postal_code')->nullable();
            $table->string('sender_country')->nullable();
            $table->text('sender_references')->nullable();

            /*
            DESTINATARIO
            */

            $table->string('receiver_name')->nullable();
            $table->string('receiver_company')->nullable();
            $table->string('receiver_phone')->nullable();
            $table->string('receiver_email')->nullable();

            $table->string('receiver_delivery_type')->nullable();

            $table->string('receiver_address')->nullable();
            $table->string('receiver_interior')->nullable();
            $table->string('receiver_colony')->nullable();
            $table->string('receiver_city')->nullable();
            $table->string('receiver_state')->nullable();
            $table->string('receiver_postal_code')->nullable();
            $table->string('receiver_country')->nullable();
            $table->text('receiver_references')->nullable();

            /*
            PAQUETE
            */

            $table->string('package_type')->nullable();

            $table->decimal('weight',10,2)->nullable();
            $table->decimal('length',10,2)->nullable();
            $table->decimal('width',10,2)->nullable();
            $table->decimal('height',10,2)->nullable();

            $table->decimal('declared_value',10,2)->nullable();

            /*
            SERVICIO
            */

            $table->string('service_name')->nullable();

            $table->decimal('service_price',10,2)->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
