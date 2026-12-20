<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('company_name')->nullable();
            $table->string('color', 16)->nullable();
            $table->string('logo_path')->nullable();
            $table->string('favicon_path')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->json('socials')->nullable();
            $table->string('banner_path')->nullable();
            $table->string('banner_url')->nullable();
            $table->text('custom_css')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('brands'); }
};
