<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'id_pallet')) {
                $table->string('id_pallet', 50)->nullable()->after('pallet_id');
            }

            if (!Schema::hasColumn('products', 'product_description')) {
                $table->text('product_description')->nullable()->after('description');
            }

            if (!Schema::hasColumn('products', 'batch_id')) {
                $table->string('batch_id')->nullable()->after('batch_number');
            }

            if (!Schema::hasColumn('products', 'owner_goods')) {
                $table->string('owner_goods')->nullable()->after('owner_of_goods');
            }

            if (!Schema::hasColumn('products', 'ddt_of_entry')) {
                $table->string('ddt_of_entry')->nullable()->after('ddt_entry');
            }

            if (!Schema::hasColumn('products', 'warehouse_depot')) {
                $table->string('warehouse_depot')->nullable()->after('warehouse');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $columns = [
                'id_pallet',
                'product_description',
                'batch_id',
                'owner_goods',
                'ddt_of_entry',
                'warehouse_depot',
            ];

            $existingColumns = array_filter($columns, fn ($column) => Schema::hasColumn('products', $column));

            if (!empty($existingColumns)) {
                $table->dropColumn($existingColumns);
            }
        });
    }
};
