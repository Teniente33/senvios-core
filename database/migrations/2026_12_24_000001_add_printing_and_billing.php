<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'print_format')) {
                $table->string('print_format', 20)->default('letter')->after('notification_preferences');
            }
            if (! Schema::hasColumn('users', 'print_order_detail')) {
                $table->boolean('print_order_detail')->default(true)->after('print_format');
            }
        });

        if (! Schema::hasTable('billing_profiles')) {
            Schema::create('billing_profiles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
                $table->string('person_type', 20)->default('fisica');
                $table->string('rfc', 20)->nullable();
                $table->string('legal_name')->nullable();
                $table->string('tax_regime', 10)->nullable();
                $table->string('payment_method', 10)->nullable();
                $table->string('cfdi_use', 10)->nullable();
                $table->string('street')->nullable();
                $table->string('postal_code', 10)->nullable();
                $table->boolean('auto_invoice')->default(true);
                $table->string('auto_invoice_mode', 20)->default('monthly');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('billing_profiles');

        if (Schema::hasColumn('users', 'print_format') || Schema::hasColumn('users', 'print_order_detail')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn(['print_format', 'print_order_detail']);
            });
        }
    }
};
