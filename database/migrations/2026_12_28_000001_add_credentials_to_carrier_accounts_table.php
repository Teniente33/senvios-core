<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carrier_accounts', function (Blueprint $table) {
            $table->text('credentials')->nullable()->after('api_key');
        });
    }

    public function down(): void
    {
        Schema::table('carrier_accounts', function (Blueprint $table) {
            $table->dropColumn('credentials');
        });
    }
};