<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->boolean('is_verified_interaction')->default(false)->after('reporter_reputation');
            $table->boolean('is_competitor')->default(false)->after('is_verified_interaction');
            $table->string('proof_image')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn(['is_verified_interaction', 'is_competitor', 'proof_image']);
        });
    }
};
