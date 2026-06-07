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
        Schema::create('recharges_recharges
s', function (Blueprint $table) {

            $table->id();

            $table->foreignId('recharges_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('reference')
                ->nullable();

            $table->decimal('amount',15,2);

            $table->decimal('fee',15,2)
                ->default(0);

            $table->decimal('net_amount',15,2);

            $table->string('payment_method');

            $table->string('status')
                ->default('pending');

            $table->string('proof_file')
                ->nullable();

            $table->foreignId('approved_by')
                ->nullable();

            $table->timestamp('approved_at')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rechargess');
    }
};
