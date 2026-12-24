<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'api_token_hash')) {
                $table->string('api_token_hash', 64)->nullable()->unique()->after('password');
            }
            if (! Schema::hasColumn('users', 'api_token_last4')) {
                $table->string('api_token_last4', 4)->nullable()->after('api_token_hash');
            }
            if (! Schema::hasColumn('users', 'api_token_created_at')) {
                $table->timestamp('api_token_created_at')->nullable()->after('api_token_last4');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'api_token_hash')) {
                $table->dropUnique(['api_token_hash']);
            }
            $table->dropColumn(['api_token_hash', 'api_token_last4', 'api_token_created_at']);
        });
    }
};
