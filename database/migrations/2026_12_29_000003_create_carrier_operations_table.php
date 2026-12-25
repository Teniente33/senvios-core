<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carrier_operations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carrier_account_id')->nullable()->constrained('carrier_accounts')->nullOnDelete();
            $table->string('provider');
            $table->string('operation');
            $table->string('idempotency_key');
            $table->string('request_hash')->nullable();
            $table->string('status')->default('pending');
            $table->unsignedInteger('attempts')->default(0);
            $table->json('response')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();

            $table->unique(['provider', 'operation', 'idempotency_key'], 'carrier_ops_idempotency_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carrier_operations');
    }
};
