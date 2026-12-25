<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carrier_webhook_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('carrier_account_id')->nullable()->constrained('carrier_accounts')->nullOnDelete();
            $table->string('provider');
            $table->string('external_id')->nullable();
            $table->string('event_type')->nullable();
            $table->string('tracking_number')->nullable();
            $table->string('status')->default('received');
            $table->json('payload')->nullable();
            $table->text('error')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->unique(['provider', 'external_id'], 'carrier_webhook_provider_external_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carrier_webhook_events');
    }
};
