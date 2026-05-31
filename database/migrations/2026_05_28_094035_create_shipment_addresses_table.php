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
        Schema::create('shipment_addresses', function (Blueprint $table) {

            $table->id();

            $table->foreignId('shipment_id')
                ->constrained()
                ->onDelete('cascade');

            $table->enum('type', [
                'sender',
                'receiver'
            ]);

            $table->string('full_name');

            $table->string('company')->nullable();

            $table->string('phone');

            $table->string('email')->nullable();

            $table->string('delivery_type');

            $table->string('street')->nullable();

            $table->string('number')->nullable();

            $table->string('interior')->nullable();

            $table->string('colony')->nullable();

            $table->string('city')->nullable();

            $table->string('state')->nullable();

            $table->string('postal_code')->nullable();

            $table->string('country')->nullable();

            $table->text('references')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipment_addresses');
    }
};
