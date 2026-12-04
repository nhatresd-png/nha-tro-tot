<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_post_id')->constrained('room_posts')->cascadeOnDelete();
            $table->foreignId('reporter_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->string('reason'); // fake_price, non_existent, misleading_photos, scam_deposit, unreachable_phone, other
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('reporter_reputation')->default(80);
            $table->unsignedTinyInteger('weight_applied')->default(15);
            $table->enum('status', ['pending', 'investigating', 'resolved_valid', 'dismissed'])->default('pending');
            $table->text('admin_note')->nullable();
            $table->timestamps();

            $table->index(['room_post_id', 'status']);
            $table->index('reason');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};