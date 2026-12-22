<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pickups', function (Blueprint $table) {
            $table->string('contact_name')->nullable()->after('address');
            $table->string('contact_phone', 40)->nullable()->after('contact_name');
            $table->time('time_to')->nullable()->after('preferred_time');
            $table->boolean('multiple_packages')->default(false)->after('packages');
            $table->decimal('weight', 8, 2)->nullable()->after('multiple_packages');
            $table->string('references')->nullable()->after('weight');
        });
    }

    public function down(): void
    {
        Schema::table('pickups', function (Blueprint $table) {
            $table->dropColumn([
                'contact_name',
                'contact_phone',
                'time_to',
                'multiple_packages',
                'weight',
                'references',
            ]);
        });
    }
};
