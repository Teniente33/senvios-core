<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('organization_modules')) {
            return;
        }

        Schema::create('organization_modules', function (Blueprint $table) {
            $table->id();
            $table->string('organization', 255);
            $table->string('module', 64);
            $table->boolean('enabled')->default(false);
            $table->timestamps();

            $table->unique(['organization', 'module']);
            $table->index('module');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_modules');
    }
};