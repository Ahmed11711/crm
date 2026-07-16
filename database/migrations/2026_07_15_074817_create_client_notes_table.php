<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_notes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->text('text');

            $table->enum('status', [
                'DEAD',
                'NOT_INTERESTED',
                'INTERESTED',
                'FOLLOW_UP',
                'MEETING',
                'DEAL',
                'PREPARING_PROPOSAL',
                'PROPOSAL_SENT',
                'NO_ANSWER',
            ]);

            $table->enum('next_action', [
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
            ])->nullable();

            $table->timestamps();

            $table->index('client_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_notes');
    }
};
