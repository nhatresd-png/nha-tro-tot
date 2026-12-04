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
        // 1. Thêm số dư ví vào bảng users
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'wallet_balance')) {
                $table->decimal('wallet_balance', 12, 2)->default(0)->after('reputation_score');
            }
        });

        // 2. Thêm cấp độ VIP và thời gian đẩy tin vào room_posts
        Schema::table('room_posts', function (Blueprint $table) {
            if (!Schema::hasColumn('room_posts', 'vip_level')) {
                $table->unsignedTinyInteger('vip_level')->default(0)->after('status'); // 0: Thường, 1: Bạc, 2: Vàng, 3: Kim Cương
            }
            if (!Schema::hasColumn('room_posts', 'vip_expires_at')) {
                $table->timestamp('vip_expires_at')->nullable()->after('vip_level');
            }
            if (!Schema::hasColumn('room_posts', 'pushed_at')) {
                $table->timestamp('pushed_at')->nullable()->after('vip_expires_at');
            }
        });

        // 3. Tạo bảng transactions lưu lịch sử nạp tiền và mua gói dịch vụ
        if (!Schema::hasTable('transactions')) {
            Schema::create('transactions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('room_post_id')->nullable()->constrained('room_posts')->nullOnDelete();
                $table->string('type', 30); // deposit, buy_vip, push_post
                $table->decimal('amount', 12, 2); // số tiền (+ hoặc -)
                $table->decimal('balance_after', 12, 2)->default(0);
                $table->string('description', 255);
                $table->string('payment_method', 50)->nullable(); // vietqr, wallet, manual
                $table->string('status', 20)->default('completed'); // completed, pending, failed
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');

        Schema::table('room_posts', function (Blueprint $table) {
            $table->dropColumn(['vip_level', 'vip_expires_at', 'pushed_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['wallet_balance']);
        });
    }
};
