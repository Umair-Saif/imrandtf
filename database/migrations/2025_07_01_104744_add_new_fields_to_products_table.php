<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewFieldsToProductsTable extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'net_weight')) {
                $table->double('net_weight')->nullable()->after('description');
            }
            if (!Schema::hasColumn('products', 'gross_weight')) {
                $table->double('gross_weight')->nullable()->after('net_weight');
            }
            if (!Schema::hasColumn('products', 'batch_number')) {
                $table->string('batch_number')->nullable()->after('gross_weight');
            }
            if (!Schema::hasColumn('products', 'expiration_date')) {
                $table->date('expiration_date')->nullable()->after('batch_number');
            }
            if (!Schema::hasColumn('products', 'packaging_type')) {
                $table->string('packaging_type')->nullable()->after('expiration_date');
            }
            if (!Schema::hasColumn('products', 'transport_temperature')) {
                $table->string('transport_temperature')->nullable()->after('packaging_type');
            }
            if (!Schema::hasColumn('products', 'origin_certifications')) {
                $table->string('origin_certifications')->nullable()->after('transport_temperature');
            }
            if (!Schema::hasColumn('products', 'special_notes')) {
                $table->text('special_notes')->nullable()->after('origin_certifications');
            }
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $columns = [
                'net_weight',
                'gross_weight',
                'batch_number',
                'expiration_date',
                'packaging_type',
                'transport_temperature',
                'origin_certifications',
                'special_notes'
            ];

            $existingColumns = array_filter($columns, function ($column) {
                return Schema::hasColumn('products', $column);
            });

            if (!empty($existingColumns)) {
                $table->dropColumn($existingColumns);
            }
        });
    }
}