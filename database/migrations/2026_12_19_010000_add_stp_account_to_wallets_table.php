<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wallets', function (Blueprint $table) {
            $table->string('stp_account_number', 20)->nullable()->after('currency');
            $table->string('stp_clabe', 18)->nullable()->after('stp_account_number');
        });
    }

    public function down(): void
    {
        Schema::table('wallets', function (Blueprint $table) {
            $table->dropColumn(['stp_account_number', 'stp_clabe']);
        });
    }
};
