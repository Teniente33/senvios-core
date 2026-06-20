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
        Schema::create('quote_results', function (Blueprint $table) {

            $table->id();

            $table->foreignId('quote_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('carrier');

            $table->string('service')->nullable();

            $table->integer('delivery_days')->nullable();

            $table->decimal('carrier_cost',12,2);

            $table->decimal('commercial_factor',12,4)
                ->default(1);

            $table->decimal('final_price',12,2);

            $table->string('currency',3)
                ->default('MXN');

            $table->json('raw_response')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quote_results');
    }
};
