<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('phone')->unique();
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->string('company_name')->nullable();
            $table->string('city')->nullable();

            $table->enum('category', [
                'RESTAURANT',
                'REAL_ESTATE',
                'MEDICAL',
                'BEAUTY_CLINIC',
                'E_COMMERCE',
                'RETAIL',
                'FASHION',
                'FOOD_BEVERAGE',
                'TRAVEL',
                'EDUCATION',
                'CORPORATE',
                'STARTUP',
                'OTHER',
            ]);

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
            ])->default('NOT_INTERESTED');

            $table->string('source')->nullable();
            $table->string('campaign_name')->nullable();
            $table->string('interested_service')->nullable();

            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();

            $table->enum('lead_next_action', [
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

            $table->timestamp('last_contact_date')->nullable();
            $table->timestamp('next_follow_up_date')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
