<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->date('expense_date')->nullable()->after('amount');
        });

        Schema::table('revenues', function (Blueprint $table) {
            $table->date('revenue_date')->nullable()->after('amount');
        });

        DB::table('expenses')
            ->whereNull('expense_date')
            ->update(['expense_date' => DB::raw('DATE(created_at)')]);

        DB::table('revenues')
            ->whereNull('revenue_date')
            ->update(['revenue_date' => DB::raw('DATE(created_at)')]);

        Schema::table('expenses', function (Blueprint $table) {
            $table->date('expense_date')->nullable(false)->change();
            $table->index('expense_date', 'expenses_expense_date_index');
        });

        Schema::table('revenues', function (Blueprint $table) {
            $table->date('revenue_date')->nullable(false)->change();
            $table->index('revenue_date', 'revenues_revenue_date_index');
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropIndex('expenses_expense_date_index');
            $table->dropColumn('expense_date');
        });

        Schema::table('revenues', function (Blueprint $table) {
            $table->dropIndex('revenues_revenue_date_index');
            $table->dropColumn('revenue_date');
        });
    }
};
