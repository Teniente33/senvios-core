<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
Schema::table('shipments', function (Blueprint $table) {

$table->unsignedBigInteger('quote_id')->nullable()->after('id');

$table->string('carrier')->nullable();

$table->string('provider')->nullable();

$table->string('service_code')->nullable();

$table->integer('delivery_days')->nullable();

$table->decimal('carrier_cost',12,2)->nullable();

});
}

public function down(): void
{
Schema::table('shipments', function (Blueprint $table) {

$table->dropColumn([
'quote_id',
'carrier',
'provider',
'service_code',
'delivery_days',
'carrier_cost'
]);

});
}
};
