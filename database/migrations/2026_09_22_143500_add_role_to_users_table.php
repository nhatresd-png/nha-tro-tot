<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 20)->default('tenant')->after('email');
            });
        }

        // Cập nhật role cho các tài khoản hiện có
        DB::table('users')->where('is_admin', true)->update(['role' => 'admin']);
        DB::table('users')->where('email', 'like', '%landlord%')
            ->orWhere('email', 'minhanh@nhatrotot.test')
            ->where('is_admin', false)
            ->update(['role' => 'landlord']);
        DB::table('users')->whereNull('role')->orWhere('role', '')->update(['role' => 'tenant']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }
};