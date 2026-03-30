<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transport_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id');
           
            $table->string('delivery_address');
            $table->string('reason');
            $table->unsignedBigInteger('warehouse_id');
            $table->text('notes')->nullable();
            $table->string('pdf_path')->nullable();
            $table->string('status')->default('draft');
            $table->float('departure_temperature')->nullable();
            $table->string('ddt_number')->nullable();
$table->date('ddt_date')->nullable();
$table->text('entry_ddt_references')->nullable(); // for multiple refs
$table->string('product_type')->nullable();
$table->integer('pallet_number')->nullable();
$table->string('format')->nullable();
           
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transport_documents');
    }
}; 