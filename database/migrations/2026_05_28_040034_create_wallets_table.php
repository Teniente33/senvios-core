<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallets', function (Blueprint $table) {

            $table->id();

            $table->foreignId('company_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('wallet_number', 50)->unique();

            $table->string('name');

            $table->string('currency', 3)
                ->default('MXN');

            $table->decimal('balance', 18, 2)
                ->default(0);

            $table->enum('status', [
                'active',
                'suspended',
                'closed'
            ])->default('active');

            $table->timestamps();

            $table->index('company_id');
            $table->index('user_id');
            $table->index('wallet_number');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
