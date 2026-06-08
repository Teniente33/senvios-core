<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('number_sequences', function (Blueprint $table) {
            $table->id();

            $table->string('code', 80)->unique();
            $table->string('module', 80);
            $table->string('prefix', 20);

            $table->unsignedBigInteger('current_number')->default(0);

            $table->unsignedTinyInteger('padding')->default(6);

            $table->string('date_format')->nullable();

            $table->timestamps();

            $table->index('module');
            $table->index('prefix');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('number_sequences');
    }
};
