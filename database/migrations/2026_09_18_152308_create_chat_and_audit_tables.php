<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('landlord_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('room_post_id')->nullable()->constrained('room_posts')->nullOnDelete();
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'landlord_id', 'room_post_id'], 'conv_tenant_landlord_room_unique');
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('conversations')->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->text('original_content');
            $table->text('filtered_content');
            $table->boolean('has_violation')->default(false);
            $table->json('violation_types')->nullable();
            $table->boolean('is_system_warning')->default(false);
            $table->timestamps();

            $table->index(['conversation_id', 'created_at']);
            $table->index('has_violation');
        });

        Schema::create('message_audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('message_id')->constrained('messages')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('violation_type'); // phone_leak, social_app_leak, banking_leak, url_leak
            $table->string('detected_pattern')->nullable();
            $table->string('action_taken')->default('masked_and_warned');
            $table->timestamps();

            $table->index(['user_id', 'violation_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('message_audits');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
    }
};