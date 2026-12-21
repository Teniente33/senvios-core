<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('carrier_accounts')) {
            DB::table('carrier_accounts')->where('carrier', '123vuela')->update(['carrier' => 'senvios']);

            if (Schema::hasColumn('carrier_accounts', 'name')) {
                DB::table('carrier_accounts')
                    ->where('name', 'like', '%123Vuela%')
                    ->update(['name' => DB::raw("REPLACE(name, '123Vuela', 'Senvios')")]);
            }
        }

        if (Schema::hasTable('shipments') && Schema::hasColumn('shipments', 'service_name')) {
            DB::table('shipments')
                ->where('service_name', 'like', '%123Vuela%')
                ->update(['service_name' => DB::raw("REPLACE(service_name, '123Vuela', 'Senvios')")]);
        }
    }

    public function down(): void
    {
        // No reversible: el branding anterior 123Vuela se elimina.
    }
};
