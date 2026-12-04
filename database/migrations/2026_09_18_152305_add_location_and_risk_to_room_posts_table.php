<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('room_posts', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable()->after('address');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->unsignedTinyInteger('risk_score')->default(0)->after('status');
            $table->enum('risk_level', ['low', 'medium', 'high'])->default('low')->after('risk_score');
            $table->json('risk_factors')->nullable()->after('risk_level');
            $table->boolean('is_flagged')->default(false)->after('risk_factors');

            $table->index(['latitude', 'longitude']);
            $table->index('risk_level');
            $table->index('is_flagged');
        });
    }

    public function down(): void
    {
        Schema::table('room_posts', function (Blueprint $table) {
            $table->dropIndex(['latitude', 'longitude']);
            $table->dropIndex(['risk_level']);
            $table->dropIndex(['is_flagged']);

            $table->dropColumn([
                'latitude',
                'longitude',
                'risk_score',
                'risk_level',
                'risk_factors',
                'is_flagged',
            ]);
        });
    }
};