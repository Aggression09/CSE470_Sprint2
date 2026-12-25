<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'recurring_rule_id')) {
                $table->foreignId('recurring_rule_id')
                    ->nullable()
                    ->after('category_id')
                    ->constrained('recurring_rules')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('transactions', 'bill_id')) {
                $table->foreignId('bill_id')
                    ->nullable()
                    ->after('recurring_rule_id')
                    ->constrained('bills')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'recurring_rule_id')) {
                $table->dropConstrainedForeignId('recurring_rule_id');
            }
            if (Schema::hasColumn('transactions', 'bill_id')) {
                $table->dropConstrainedForeignId('bill_id');
            }
        });
    }
};
