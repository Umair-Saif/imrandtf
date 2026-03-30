<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transport_document_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transport_document_id');
             $table->unsignedBigInteger('product_id');
            $table->string('item_code')->nullable();
            $table->string('description');
           
            $table->decimal('quantity_kg', 10, 2)->nullable();
            $table->integer('num_colli')->nullable();

            $table->string('batch_number');
            $table->date('expiration_date')->nullable();
            $table->float('weight')->nullable();
            $table->integer('num_packages')->nullable();
            $table->string('packaging_type')->nullable();
            $table->float('departure_temperature')->nullable();
            $table->text('notes')->nullable();
           
            $table->timestamps();
            $table->foreign('transport_document_id')->references('id')->on('transport_documents')->onDelete('cascade');
             $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transport_document_products');
    }
}; 