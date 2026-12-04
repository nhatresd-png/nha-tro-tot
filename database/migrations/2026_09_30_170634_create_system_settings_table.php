<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('system_settings')) {
            Schema::create('system_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->string('description')->nullable();
                $table->timestamps();
            });

            // Seed default bank settings
            DB::table('system_settings')->insert([
                ['key' => 'bank_code', 'value' => 'MB', 'description' => 'Mã ngân hàng nhận tiền (MB, VCB, TCB, ACB, VPB, ICB, BIDV...)', 'created_at' => now(), 'updated_at' => now()],
                ['key' => 'bank_name', 'value' => 'MBBank (Ngân hàng Quân Đội)', 'description' => 'Tên đầy đủ ngân hàng', 'created_at' => now(), 'updated_at' => now()],
                ['key' => 'bank_account_no', 'value' => '0901234567', 'description' => 'Số tài khoản nhận tiền thật của Admin', 'created_at' => now(), 'updated_at' => now()],
                ['key' => 'bank_account_name', 'value' => 'CONG TY CONG NGHE NHATROTOT', 'description' => 'Tên chủ tài khoản in trên thẻ', 'created_at' => now(), 'updated_at' => now()],
                ['key' => 'sepay_webhook_token', 'value' => 'nhatrotot_secret_token_2026', 'description' => 'Mã bí mật xác thực webhook từ SePay / PayOS', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
