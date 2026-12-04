<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedSmallInteger('reputation_score')->default(80)->after('is_active');
            $table->unsignedSmallInteger('violation_count')->default(0)->after('reputation_score');

            $table->index('reputation_score');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['reputation_score']);
            $table->dropColumn(['reputation_score', 'violation_count']);
        });
    }
};