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
        Schema::create('clients', function (Blueprint $table) {

            $table->id();

            $table->string('client_code',50)
                ->unique();

            $table->enum(
                'person_type',
                [
                    'individual',
                    'company'
                ]
            );

            $table->string(
                'business_name'
            )->nullable();

            $table->string(
                'first_name'
            )->nullable();

            $table->string(
                'last_name'
            )->nullable();

            $table->string(
                'rfc',
                20
            )->nullable();

            $table->string('email');

            $table->string(
                'phone',
                30
            )->nullable();

            $table->enum(
                'client_type',
                [
                    'public',
                    'corporate',
                    'agent',
                    'partner'
                ]
            )->default('public');

            $table->enum(
                'status',
                [
                    'active',
                    'inactive',
                    'suspended'
                ]
            )->default('active');

            $table->decimal(
                'current_balance',
                14,
                2
            )->default(0);

            $table->decimal(
                'credit_limit',
                14,
                2
            )->default(0);

            $table->timestamps();

            $table->softDeletes();

        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
