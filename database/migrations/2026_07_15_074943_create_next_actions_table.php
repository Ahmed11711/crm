<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('next_actions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assigned_to')->constrained('users')->cascadeOnDelete();

            $table->string('title');

            $table->enum('type', [
                'CALL',
                'WHATSAPP',
                'EMAIL',
                'SEND_PROPOSAL',
                'PREPARE_PROPOSAL',
                'FOLLOW_UP',
                'MEETING',
                'RECONTACT',
                'CLOSE_DEAL',
                'NONE',
            ]);

            $table->date('date');
            $table->time('time')->nullable();

            $table->enum('priority', ['LOW', 'MEDIUM', 'HIGH', 'URGENT'])->default('MEDIUM');

            $table->text('description')->nullable();

            $table->enum('status', ['PENDING', 'DONE', 'MISSED'])->default('PENDING');

            $table->timestamps();
            $table->timestamp('completed_at')->nullable();

            $table->index(['assigned_to', 'status']);
            $table->index(['date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('next_actions');
    }
};
