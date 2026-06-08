<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wallets', function (Blueprint $table) {
            if (! Schema::hasColumn('wallets', 'wallet_number')) {
                $table->string('wallet_number', 50)
                    ->nullable()
                    ->unique()
                    ->after('id');
            }

            if (! Schema::hasColumn('wallets', 'name')) {
                $table->string('name')
                    ->nullable()
                    ->after('wallet_number');
            }

            if (! Schema::hasColumn('wallets', 'company_id')) {
                $table->unsignedBigInteger('company_id')
                    ->nullable()
                    ->after('user_id');

                $table->index('company_id');
            }
        });

        Schema::table('wallet_recharges', function (Blueprint $table) {
            if (! Schema::hasColumn('wallet_recharges', 'recharge_number')) {
                $table->string('recharge_number', 50)
                    ->nullable()
                    ->unique()
                    ->after('id');
            }
        });

        Schema::table('wallet_transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('wallet_transactions', 'transaction_number')) {
                $table->string('transaction_number', 50)
                    ->nullable()
                    ->unique()
                    ->after('id');
            }
        });

        Schema::table('quotes', function (Blueprint $table) {
            if (! Schema::hasColumn('quotes', 'quote_number')) {
                $table->string('quote_number', 50)
                    ->nullable()
                    ->unique()
                    ->after('id');
            }
        });

        Schema::table('shipments', function (Blueprint $table) {
            if (! Schema::hasColumn('shipments', 'shipment_number')) {
                $table->string('shipment_number', 50)
                    ->nullable()
                    ->unique()
                    ->after('id');
            }

            if (! Schema::hasColumn('shipments', 'tracking_number')) {
                $table->string('tracking_number', 80)
                    ->nullable()
                    ->unique()
                    ->after('shipment_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            if (Schema::hasColumn('shipments', 'tracking_number')) {
                $table->dropUnique('shipments_tracking_number_unique');
                $table->dropColumn('tracking_number');
            }

            if (Schema::hasColumn('shipments', 'shipment_number')) {
                $table->dropUnique('shipments_shipment_number_unique');
                $table->dropColumn('shipment_number');
            }
        });

        Schema::table('quotes', function (Blueprint $table) {
            if (Schema::hasColumn('quotes', 'quote_number')) {
                $table->dropUnique('quotes_quote_number_unique');
                $table->dropColumn('quote_number');
            }
        });

        Schema::table('wallet_transactions', function (Blueprint $table) {
            if (Schema::hasColumn('wallet_transactions', 'transaction_number')) {
                $table->dropUnique('wallet_transactions_transaction_number_unique');
                $table->dropColumn('transaction_number');
            }
        });

        Schema::table('wallet_recharges', function (Blueprint $table) {
            if (Schema::hasColumn('wallet_recharges', 'recharge_number')) {
                $table->dropUnique('wallet_recharges_recharge_number_unique');
                $table->dropColumn('recharge_number');
            }
        });

        Schema::table('wallets', function (Blueprint $table) {
            if (Schema::hasColumn('wallets', 'company_id')) {
                $table->dropIndex(['company_id']);
                $table->dropColumn('company_id');
            }

            if (Schema::hasColumn('wallets', 'name')) {
                $table->dropColumn('name');
            }

            if (Schema::hasColumn('wallets', 'wallet_number')) {
                $table->dropUnique('wallets_wallet_number_unique');
                $table->dropColumn('wallet_number');
            }
        });
    }
};
