<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'residual_quantity_kg')) {
                $table->decimal('residual_quantity_kg', 10, 2)->nullable()->after('quantity_kg');
            }
        });

        DB::table('products')
            ->whereNull('residual_quantity_kg')
            ->update([
                'residual_quantity_kg' => DB::raw('quantity_kg')
            ]);
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'residual_quantity_kg')) {
                $table->dropColumn('residual_quantity_kg');
            }
        });
    }
};
