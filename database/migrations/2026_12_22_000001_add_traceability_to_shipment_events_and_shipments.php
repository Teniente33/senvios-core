<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipment_events', function (Blueprint $table) {
            $table->string('provider_id')->nullable()->after('shipment_id');
            $table->string('external_event_id')->nullable()->after('provider_id');
            $table->string('original_status')->nullable()->after('status');
            $table->string('normalized_status')->nullable()->after('original_status');
            $table->text('original_description')->nullable()->after('description');
            $table->string('event_timezone')->nullable()->after('event_date');
            $table->string('country')->nullable()->after('location');
            $table->string('province')->nullable()->after('country');
            $table->string('city')->nullable()->after('province');
            $table->string('logistics_center')->nullable()->after('city');
            $table->string('source')->nullable()->after('logistics_center');
            $table->timestamp('received_at')->nullable()->after('source');
            $table->string('idempotency_key')->nullable()->unique()->after('received_at');
        });

        Schema::table('shipments', function (Blueprint $table) {
            $table->timestamp('last_synced_at')->nullable()->after('service_price');
            $table->text('sync_error')->nullable()->after('last_synced_at');
        });
    }

    public function down(): void
    {
        Schema::table('shipment_events', function (Blueprint $table) {
            $table->dropColumn([
                'provider_id', 'external_event_id', 'original_status', 'normalized_status',
                'original_description', 'event_timezone', 'country', 'province', 'city',
                'logistics_center', 'source', 'received_at', 'idempotency_key',
            ]);
        });

        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn(['last_synced_at', 'sync_error']);
        });
    }
};