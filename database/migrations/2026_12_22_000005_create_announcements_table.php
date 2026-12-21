<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('message');
            $table->string('type')->default('info'); // info | promo | aviso
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        DB::table('announcements')->insert([
            [
                'title' => 'Promoción',
                'message' => 'Cotiza hoy y compara tarifas de todas las paqueterías en segundos.',
                'type' => 'promo',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Aviso',
                'message' => 'Rastrea tus envíos en tiempo real desde la sección Rastreo.',
                'type' => 'info',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
