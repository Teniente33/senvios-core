<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            if (! Schema::hasColumn('shipments', 'provider_shipment_id')) {
                $table->string('provider_shipment_id')->nullable()->after('service_price');
            }
            if (! Schema::hasColumn('shipments', 'master_tracking_number')) {
                $table->string('master_tracking_number')->nullable()->after('provider_shipment_id');
            }
            if (! Schema::hasColumn('shipments', 'label_url')) {
                $table->text('label_url')->nullable()->after('master_tracking_number');
            }
            if (! Schema::hasColumn('shipments', 'tracking_url')) {
                $table->text('tracking_url')->nullable()->after('label_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            foreach (['tracking_url', 'label_url', 'master_tracking_number', 'provider_shipment_id'] as $column) {
                if (Schema::hasColumn('shipments', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
