<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transport_document_signatures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transport_document_id');
           
            $table->string('role'); // driver, recipient, etc.
            $table->string('signature_path');
            $table->timestamp('signed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->foreign('transport_document_id')->references('id')->on('transport_documents')->onDelete('cascade');
            
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transport_document_signatures');
    }
}; 