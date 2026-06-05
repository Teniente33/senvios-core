<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('fx_rates')) {
            return;
        }

        Schema::create('fx_rates', function (Blueprint $table) {

            $table->id();

            $table->string('source',50);

            $table->string('currency_from',3);
            $table->string('currency_to',3);

            $table->decimal('rate',12,6);

            $table->date('effective_date');

            $table->json('payload')->nullable();

            $table->timestamps();

            $table->unique([
                'currency_from',
                'currency_to',
                'effective_date'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fx_rates');
    }
};
