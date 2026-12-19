<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->boolean('only_documents')->default(false);
            $table->string('carta_porte_clave', 20)->nullable();
            $table->string('hs_code', 20)->nullable();
        });

        Schema::table('user_packages', function (Blueprint $table) {
            $table->boolean('only_documents')->default(false);
            $table->string('carta_porte_clave', 20)->nullable();
            $table->string('hs_code', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn(['only_documents', 'carta_porte_clave', 'hs_code']);
        });

        Schema::table('user_packages', function (Blueprint $table) {
            $table->dropColumn(['only_documents', 'carta_porte_clave', 'hs_code']);
        });
    }
};
