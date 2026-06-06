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
        Schema::create('client_addresses', function (Blueprint $table) {

            $table->id();

            $table->foreignId('client_id');

            $table->enum(
                'address_type',
                [
                    'billing',
                    'shipping',
                    'branch'
                ]
            );

            $table->string('country')
                ->default('MX');

            $table->string('state');

            $table->string('city');

            $table->string(
                'postal_code',
                10
            );

            $table->string('neighborhood');

            $table->string('street');

            $table->string('number');

            $table->string(
                'references'
            )->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_addresses');
    }
};
