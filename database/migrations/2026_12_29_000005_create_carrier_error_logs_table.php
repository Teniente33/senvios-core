<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carrier_error_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carrier_account_id')->nullable()->constrained('carrier_accounts')->nullOnDelete();
            $table->string('provider');
            $table->string('operation');
            $table->text('message');
            $table->json('context')->nullable();
            $table->timestamps();

            $table->index(['provider', 'operation']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carrier_error_logs');
    }
};
