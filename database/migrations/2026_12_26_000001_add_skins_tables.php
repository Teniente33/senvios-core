<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'skin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('skin', 20)->nullable()->after('company');
            });
        }

        if (! Schema::hasTable('organization_skins')) {
            Schema::create('organization_skins', function (Blueprint $table) {
                $table->id();
                $table->string('organization')->unique();
                $table->string('skin', 20)->default('classic');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_skins');

        if (Schema::hasColumn('users', 'skin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('skin');
            });
        }
    }
};
