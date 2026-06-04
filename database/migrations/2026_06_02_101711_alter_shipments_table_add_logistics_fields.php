<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Vacía porque estos campos ya existen en create_shipments_table.
    }

    public function down(): void
    {
        // Vacía para evitar borrar columnas existentes.
    }
};
