<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallet_transactions', function (Blueprint $table) {

            $table->id();

            $table->foreignId('wallet_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('transaction_number', 50)
                ->unique();

            $table->enum('type', [
                'credit',
                'debit',
                'recharge',
                'shipment',
                'refund',
                'adjustment',
                'commission'
            ]);

            $table->decimal('amount', 18, 2);

            $table->decimal('balance_before', 18, 2);

            $table->decimal('balance_after', 18, 2);

            $table->string('reference_type')
                ->nullable();

            $table->unsignedBigInteger('reference_id')
                ->nullable();

            $table->text('description')
                ->nullable();

            $table->json('metadata')
                ->nullable();

            $table->timestamps();

            $table->index('wallet_id');
            $table->index('type');
            $table->index('created_by');
            $table->index('reference_type');
            $table->index('reference_id');
            $table->index('transaction_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
