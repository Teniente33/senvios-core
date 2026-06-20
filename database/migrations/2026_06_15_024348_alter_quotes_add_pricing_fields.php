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

            $table->string('quote_type')
                ->default('parcel')
                ->after('user_id');

            $table->string('transport_mode')
                ->default('ground')
                ->after('quote_type');

            $table->foreignId('rate_tier_id')
                ->nullable()
                ->after('transport_mode');

            $table->foreignId('zone_id')
                ->nullable()
                ->after('rate_tier_id');

            $table->string('currency', 3)
                ->default('MXN')
                ->after('zone_id');

            $table->decimal('exchange_rate', 12, 6)
                ->nullable()
                ->after('currency');

            $table->decimal('exchange_spread', 12, 6)
                ->nullable()
                ->after('exchange_rate');

            $table->decimal('carrier_cost', 12, 2)
                ->default(0)
                ->after('exchange_spread');

            $table->decimal('commercial_factor', 12, 4)
                ->default(1)
                ->after('carrier_cost');

            $table->decimal('insurance_charge', 12, 2)
                ->default(0)
                ->after('commercial_factor');

            $table->decimal('handling_charge', 12, 2)
                ->default(0)
                ->after('insurance_charge');

            $table->decimal('documentation_charge', 12, 2)
                ->default(0)
                ->after('handling_charge');

            $table->decimal('high_priority_charge', 12, 2)
                ->default(0)
                ->after('documentation_charge');

            $table->decimal('marketing_charge', 12, 2)
                ->default(0)
                ->after('high_priority_charge');

            $table->timestamp('quoted_at')
                ->nullable();

            $table->timestamp('approved_at')
                ->nullable();

            $table->timestamp('converted_at')
                ->nullable();

            $table->timestamp('expired_at')
                ->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quotes', function (Blueprint $table) {

            $table->dropColumn([
                'quote_type',
                'transport_mode',
                'rate_tier_id',
                'zone_id',
                'currency',
                'exchange_rate',
                'exchange_spread',
                'carrier_cost',
                'commercial_factor',
                'insurance_charge',
                'handling_charge',
                'documentation_charge',
                'high_priority_charge',
                'marketing_charge',
                'quoted_at',
                'approved_at',
                'converted_at',
                'expired_at'
            ]);
        });
    }
};
