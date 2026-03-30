<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('unload_operations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unloaded_by')->nullable()->constrained('users')->nullOnDelete();

            $table->string('owner_of_goods')->nullable();
            $table->string('customer_recipient_of_goods')->nullable();
            $table->string('pallet_id', 50)->nullable();
            $table->string('batch_id')->nullable();
            $table->string('ddt_of_exit')->nullable();
            $table->date('ddt_date')->nullable();
            $table->integer('current_num_colli')->nullable();
            $table->decimal('current_quantity_kg', 10, 2)->nullable();
            $table->integer('remaning_num_colli')->nullable(); // ✅ correct
$table->decimal('remaning_quantity_kg', 10, 2)->nullable(); // ✅ correct

$table->string('ddt_date_text')->nullable();
            $table->integer('totall_num_colli')->nullable();
            $table->decimal('totall_quantity_kg', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unload_operations');
    }
};
