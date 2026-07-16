<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('title');
            $table->text('message');

            $table->enum('type', [
                'TODAY_ACTION',
                'TOMORROW_ACTION',
                'OVERDUE_ACTION',
                'MEETING',
                'FOLLOW_UP',
                'PROPOSAL',
                'SYSTEM',
            ]);

            $table->foreignId('related_client_id')->nullable()->constrained('clients')->nullOnDelete();
            $table->foreignId('related_action_id')->nullable()->constrained('next_actions')->nullOnDelete();

            $table->boolean('is_read')->default(false);

            $table->timestamp('created_at')->nullable();

            $table->index(['user_id', 'is_read']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
