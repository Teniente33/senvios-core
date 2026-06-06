Schema::create('carrier_api_logs', function (Blueprint $table) {

$table->id();

$table->unsignedBigInteger('carrier_id');

$table->string('action');

$table->longText('request');

$table->longText('response');

$table->integer('status_code');

$table->timestamps();

});
