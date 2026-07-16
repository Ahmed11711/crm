<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_documents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('client_id')->constrained()->cascadeOnDelete();

            $table->string('file_name');
            $table->string('file_type');
            $table->string('file_url');
            $table->unsignedBigInteger('file_size')->nullable();

            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();

            $table->enum('category', [
                'PROPOSAL',
                'CONTRACT',
                'QUOTATION',
                'PROOF',
                'IMAGE',
                'OTHER',
            ])->default('OTHER');

            $table->text('note')->nullable();

            $table->timestamps();

            $table->index('client_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_documents');
    }
};
