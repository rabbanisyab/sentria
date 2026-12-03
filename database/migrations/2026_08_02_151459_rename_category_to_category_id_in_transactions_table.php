<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (
            Schema::hasColumn('transactions', 'category') &&
            !Schema::hasColumn('transactions', 'category_id')
        ) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->renameColumn('category', 'category_id');
            });
        }
    }

    public function down(): void
    {
        if (
            Schema::hasColumn('transactions', 'category_id') &&
            !Schema::hasColumn('transactions', 'category')
        ) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->renameColumn('category_id', 'category');
            });
        }
    }
};
