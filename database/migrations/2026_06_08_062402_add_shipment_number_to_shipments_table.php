<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            if (! Schema::hasColumn('shipments', 'shipment_number')) {
                $table->string('shipment_number', 50)
                    ->nullable()
                    ->unique()
                    ->after('id');
            }

            if (Schema::hasColumn('shipments', 'tracking_number')) {
                $table->index('tracking_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            if (Schema::hasColumn('shipments', 'shipment_number')) {
                $table->dropUnique('shipments_shipment_number_unique');
                $table->dropColumn('shipment_number');
            }

            if (Schema::hasColumn('shipments', 'tracking_number')) {
                $table->dropIndex(['tracking_number']);
            }
        });
    }
};
