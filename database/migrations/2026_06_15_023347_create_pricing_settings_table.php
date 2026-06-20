        <?php

        use Illuminate\Database\Migrations\Migration;
        use Illuminate\Database\Schema\Blueprint;
        use Illuminate\Support\Facades\Schema;

        return new class extends Migration
        {
            /**
             * Run the migrations.
             */
            public function up(): void
            {
                Schema::create('pricing_settings', function (Blueprint $table) {

                    $table->id();

                    $table->string('default_currency', 3)->default('MXN');

                    $table->decimal('exchange_spread', 8, 4)
                        ->default(1.03);

                    $table->decimal('fuel_percent', 8, 4)
                        ->default(0);

                    $table->decimal('insurance_percent', 8, 4)
                        ->default(10);

                    $table->foreignId('default_rate_tier_id')
                        ->nullable()
                        ->constrained('rate_tiers')
                        ->nullOnDelete();

                    $table->boolean('active')
                        ->default(true);

                    $table->timestamps();
                });
            }

            /**
             * Reverse the migrations.
             */
            public function down(): void
            {
                Schema::dropIfExists('pricing_settings');
            }
        };
