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
        Schema::table('quotes', function (Blueprint $table) {

            $table->foreignId('fx_rate_id')
                ->nullable()
                ->after('user_id')
                ->constrained('fx_rates');
        });

        $fxRate =
            FxRate::latest('effective_date')
                ->first();

        $quote->fx_rate_id =
            $fxRate->id;
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quotes', function (Blueprint $table) {
            //
        });
    }
};
