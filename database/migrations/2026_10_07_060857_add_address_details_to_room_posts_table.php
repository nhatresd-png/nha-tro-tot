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
            if (!Schema::hasColumn('room_posts', 'city')) {
                $table->string('city', 100)->nullable()->after('address');
            }
            if (!Schema::hasColumn('room_posts', 'district')) {
                $table->string('district', 100)->nullable()->after('city');
            }
            if (!Schema::hasColumn('room_posts', 'ward')) {
                $table->string('ward', 100)->nullable()->after('district');
            }
            if (!Schema::hasColumn('room_posts', 'street_address')) {
                $table->string('street_address')->nullable()->after('ward');
            }
            if (!Schema::hasColumn('room_posts', 'landmark_note')) {
                $table->string('landmark_note')->nullable()->after('street_address');
            }
            if (!Schema::hasColumn('room_posts', 'location_privacy')) {
                $table->string('location_privacy', 20)->default('exact')->after('landmark_note');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('room_posts', function (Blueprint $table) {
            $table->dropColumn(['city', 'district', 'ward', 'street_address', 'landmark_note', 'location_privacy']);
        });
    }
};
