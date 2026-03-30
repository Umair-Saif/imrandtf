<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->double('price', 16, 2)->nullable();
            $table->string('code', 50)->nullable();
            $table->foreignId('unit_id')->nullable()
                ->constrained()
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->foreignId('category_id')->nullable()
                ->constrained('categories')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->text('description')->nullable();

            $table->double('net_weight', 16, 3)->nullable();
            $table->double('gross_weight', 16, 3)->nullable();
            $table->string('batch_number')->nullable();
            $table->date('expiration_date')->nullable();
            //  $table->string('expiration_date')->nullable();
            $table->string('packaging_type')->nullable();
            $table->string('ddt_date_text')->nullable();
            $table->string('transport_temperature')->nullable();
            $table->string('origin_certifications')->nullable();
            $table->text('special_notes')->nullable();
            $table->string('owner_of_goods')->nullable();
            $table->string('ddt_entry')->nullable();
            $table->date('ddt_date')->nullable();
            $table->string('warehouse')->nullable();
            $table->string('reference_item')->nullable();
            $table->decimal('quantity_kg', 10, 2)->nullable();
            $table->integer('num_colli')->nullable();

            $table->string('temperature')->nullable();
            $table->string('unit_of_measure')->nullable();
            $table->string('format')->nullable();
           $table->string('pallet_id', 50)->nullable()->unique();
            $table->timestamps();

            $table->index(['category_id', 'unit_id'], 'product_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
