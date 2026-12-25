<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carrier_providers', function (Blueprint $table) {
            $table->id();
            $table->string('provider_key')->unique();
            $table->string('name');
            $table->string('category')->default('direct');
            $table->string('adapter')->nullable();
            $table->boolean('is_enabled')->default(false);
            $table->integer('priority')->default(100);
            $table->json('capabilities')->nullable();
            $table->json('settings')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carrier_providers');
    }
};
