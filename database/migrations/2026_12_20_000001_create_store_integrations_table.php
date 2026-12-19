<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_integrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('store', 40);
            $table->string('status', 20)->default('connected');
            $table->text('credentials')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'store']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_integrations');
    }
};
