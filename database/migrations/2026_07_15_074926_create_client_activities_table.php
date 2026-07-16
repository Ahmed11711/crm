<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_activities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('client_id')->constrained()->cascadeOnDelete();

            $table->enum('action_type', [
                'LEAD_CREATED',
                'PHONE_CALL',
                'WHATSAPP_MESSAGE',
                'MEETING_SCHEDULED',
                'MEETING_DONE',
                'FOLLOW_UP_ADDED',
                'PROPOSAL_PREPARING',
                'PROPOSAL_SENT',
                'FILE_UPLOADED',
                'IMAGE_UPLOADED',
                'STATUS_CHANGED',
                'NOTE_ADDED',
                'DEAL_UPDATE',
                'CLIENT_ASSIGNED',
                'CLIENT_REASSIGNED',
                'SOCIAL_LINKS_UPDATED',
            ]);

            $table->string('action_title');
            $table->text('description')->nullable();

            $table->string('old_status')->nullable();
            $table->string('new_status')->nullable();

            $table->foreignId('sales_agent_id')->nullable()->constrained('users')->nullOnDelete();

            $table->json('attachments')->nullable();

            // سجل تايم لاين append-only، مفيش داعي لـ updated_at
            $table->timestamp('created_at')->nullable();

            $table->index('client_id');
            $table->index('action_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_activities');
    }
};
