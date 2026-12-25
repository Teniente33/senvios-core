<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carrier_accounts', function (Blueprint $table) {
            $table->integer('priority')->default(100)->after('is_active');
            $table->string('environment')->default('sandbox')->after('priority');
            $table->json('capabilities')->nullable()->after('environment');
            $table->json('settings')->nullable()->after('capabilities');
            $table->timestamp('last_tested_at')->nullable()->after('settings');
            $table->string('last_test_status')->nullable()->after('last_tested_at');
            $table->text('last_test_message')->nullable()->after('last_test_status');
            $table->index(['is_active', 'priority']);
        });
    }

    public function down(): void
    {
        Schema::table('carrier_accounts', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'priority']);
            $table->dropColumn([
                'priority', 'environment', 'capabilities', 'settings',
                'last_tested_at', 'last_test_status', 'last_test_message',
            ]);
        });
    }
};
