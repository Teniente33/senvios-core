<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->unsignedBigInteger('quote_id')->nullable()->after('id');
            $table->string('quote_number')->nullable()->after('quote_id');

            $table->string('carrier')->nullable()->after('status');
            $table->string('provider')->nullable()->after('carrier');
            $table->string('service_code')->nullable()->after('provider');
            $table->integer('delivery_days')->nullable()->after('service_code');
            $table->decimal('carrier_cost', 12, 2)->nullable()->after('delivery_days');
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn([
                'quote_id',
                'quote_number',
                'carrier',
                'provider',
                'service_code',
                'delivery_days',
                'carrier_cost',
            ]);
        });
    }
};
