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
        Schema::table('room_posts', function (Blueprint $table) {
            $table->string('availability')->default('available')->after('status');
            $table->index('availability');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('room_posts', function (Blueprint $table) {
            $table->dropIndex('room_posts_availability_index');
            $table->dropColumn('availability');
        });
    }
};
