<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->foreignId('wallet_id')->after('id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->after('wallet_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type')->after('created_by')->index();
            $table->string('direction')->after('type');
            $table->decimal('amount', 12, 2)->after('direction');
            $table->decimal('balance_before', 12, 2)->after('amount');
            $table->decimal('balance_after', 12, 2)->after('balance_before');
            $table->string('currency', 3)->after('balance_after')->default('MXN');
            $table->string('method')->after('currency')->nullable();
            $table->string('reference')->after('method')->nullable();
            $table->text('notes')->after('reference')->nullable();
            $table->json('metadata')->after('notes')->nullable();

            $table->index(['wallet_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->dropIndex(['wallet_id', 'type']);
            $table->dropIndex(['type']);
            $table->dropConstrainedForeignId('wallet_id');
            $table->dropConstrainedForeignId('created_by');
            $table->dropColumn([
                'type',
                'direction',
                'amount',
                'balance_before',
                'balance_after',
                'currency',
                'method',
                'reference',
                'notes',
                'metadata',
            ]);
        });
    }
};
