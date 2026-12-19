<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->string('sender_rfc')->nullable();
            $table->text('sender_additional_info')->nullable();
            $table->string('receiver_rfc')->nullable();
            $table->text('receiver_additional_info')->nullable();
            $table->string('package_content')->nullable();
            $table->boolean('insured')->default(true);
        });

        Schema::create('user_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type')->default('sender');
            $table->string('name');
            $table->string('company')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('rfc', 20)->nullable();
            $table->string('delivery_type')->default('domicilio');
            $table->string('country', 2)->default('MX');
            $table->string('address')->nullable();
            $table->string('interior')->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('colony')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('references')->nullable();
            $table->text('additional_info')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'type']);
        });

        Schema::create('user_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('package_type')->nullable();
            $table->string('content')->nullable();
            $table->decimal('weight', 10, 2)->nullable();
            $table->decimal('length', 10, 2)->nullable();
            $table->decimal('width', 10, 2)->nullable();
            $table->decimal('height', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_packages');
        Schema::dropIfExists('user_addresses');

        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn([
                'sender_rfc',
                'sender_additional_info',
                'receiver_rfc',
                'receiver_additional_info',
                'package_content',
                'insured',
            ]);
        });
    }
};
