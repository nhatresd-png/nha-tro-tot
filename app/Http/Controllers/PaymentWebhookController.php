<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends Controller
{
    /**
     * Webhook nhận thông báo biến động số dư chuyển khoản thật (Chuẩn SePay, PayOS, Casso, MBBank)
     */
    public function handle(Request $request): JsonResponse
    {
        $payload = $request->all();
        Log::info('NhaTroTot Payment Webhook received:', $payload);

        // 0. Phản hồi xác thực Webhook URL từ PayOS (khi người dùng bấm "Xác nhận Webhook" trên PayOS dashboard)
        if (isset($payload['webhookUrl']) || (isset($payload['data']['description']) && str_contains($payload['data']['description'], 'webhook_test')) || (isset($payload['desc']) && $payload['desc'] === 'test')) {
            Log::info('PayOS Webhook: Ping test xác thực webhook URL thành công');
            return response()->json([
                'success' => true,
                'message' => 'Webhook URL verified successfully',
            ], 200);
        }

        // 1. Kiểm tra xác thực (Hỗ trợ cả Chữ ký số PayOS HMAC-SHA256 và SePay Token)
        $payosChecksumKey = config('services.payos.checksum_key') ?: SystemSetting::get('payos_checksum_key');
        $isPayOsRequest = isset($payload['signature']) && isset($payload['data']) && is_array($payload['data']);

        if ($isPayOsRequest) {
            // Xác thực chữ ký PayOS
            if (!empty($payosChecksumKey)) {
                $webhookData = $payload['data'];
                ksort($webhookData);
                $dataString = '';
                foreach ($webhookData as $key => $value) {
                    if (!is_array($value)) {
                        $dataString .= $key . '=' . $value . '&';
                    }
                }
                $dataString = rtrim($dataString, '&');
                $expectedSignature = hash_hmac('sha256', $dataString, $payosChecksumKey);

                if (!hash_equals($expectedSignature, (string) $payload['signature'])) {
                    Log::warning('PayOS Webhook: Chữ ký không khớp (Signature Mismatch)');
                    return response()->json([
                        'success' => false,
                        'message' => 'Chữ ký PayOS không hợp lệ (Invalid PayOS Signature)',
                    ], 401);
                }
                Log::info('PayOS Webhook: Xác thực chữ ký số HMAC-SHA256 thành công 100%');
            }
        } else {
            // Xác thực Token SePay / Casso (nếu có cấu hình)
            $configuredToken = SystemSetting::get('sepay_webhook_token');
            if (!empty($configuredToken) && $configuredToken !== 'SEPAY_SECURE_TOKEN_DEMO') {
                $authHeader = (string) $request->header('Authorization', '');
                $apiKeyHeader = (string) $request->header('X-Api-Key', '');
                $queryToken = (string) $request->query('token', '');

                $isTokenValid = str_contains($authHeader, $configuredToken)
                    || $apiKeyHeader === $configuredToken
                    || $queryToken === $configuredToken;

                if (!$isTokenValid) {
                    Log::warning('Payment Webhook: Sai Token xác thực');
                    return response()->json([
                        'success' => false,
                        'message' => 'Xác thực Webhook không hợp lệ (Invalid Webhook Token)',
                    ], 401);
                }
            }
        }

        // 2. Lấy nội dung chuyển khoản và số tiền (Hỗ trợ SePay, PayOS, Casso)
        $content = $payload['content'] ?? $payload['description'] ?? null;
        $amount = (float) ($payload['transferAmount'] ?? $payload['amount'] ?? 0);
        $referenceCode = $payload['referenceCode'] ?? null;

        // Nếu payload theo chuẩn PayOS ($payload['data']) hoặc Casso ($payload['data'][0])
        if (isset($payload['data']) && is_array($payload['data'])) {
            if (isset($payload['data'][0]) && is_array($payload['data'][0])) {
                // Chuẩn Casso
                $item = $payload['data'][0];
                $content = $content ?: ($item['description'] ?? '');
                $amount = $amount ?: (float) ($item['amount'] ?? 0);
                $referenceCode = $referenceCode ?: ($item['tid'] ?? $item['id'] ?? null);
            } else {
                // Chuẩn PayOS
                $item = $payload['data'];
                $content = $content ?: ($item['description'] ?? '');
                $amount = $amount ?: (float) ($item['amount'] ?? 0);
                $referenceCode = $referenceCode ?: ($item['reference'] ?? null);
            }
        }

        $content = (string) $content;
        $referenceCode = (string) ($referenceCode ?: ('REF_' . time() . '_' . rand(100, 999)));

        if ($amount <= 0 || empty($content)) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu giao dịch không hợp lệ (số tiền hoặc nội dung trống)',
            ], 400);
        }

        // 2. Tìm ID người dùng từ cú pháp: NTT NAP {id} hoặc NTT{id}
        $userId = null;
        if (preg_match('/NTT\s*NAP\s*(\d+)/i', $content, $matches)) {
            $userId = (int) $matches[1];
        } elseif (preg_match('/NTT(\d+)/i', $content, $matches)) {
            $userId = (int) $matches[1];
        }

        if (!$userId) {
            Log::warning('Payment Webhook: Không tìm thấy mã User trong nội dung: ' . $content);
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy User ID trong nội dung chuyển khoản: ' . $content,
            ], 422);
        }

        $user = User::find($userId);
        if (!$user) {
            Log::error('Payment Webhook: Không tồn tại User ID ' . $userId);
            return response()->json([
                'success' => false,
                'message' => 'Tài khoản người dùng không tồn tại',
            ], 404);
        }

        // 3. Chống cộng tiền trùng lặp (Idempotency check)
        $existingTx = Transaction::where('description', 'like', "%{$referenceCode}%")->first();
        if ($existingTx) {
            return response()->json([
                'success' => true,
                'message' => 'Giao dịch đã được ghi nhận trước đó',
                'transaction_id' => $existingTx->id,
            ]);
        }

        // 4. Cộng tiền vào ví và ghi nhật ký
        DB::transaction(function () use ($user, $amount, $referenceCode, $content) {
            $newBalance = (float) ($user->wallet_balance ?? 0) + $amount;
            $user->update(['wallet_balance' => $newBalance]);

            Transaction::create([
                'user_id' => $user->id,
                'type' => 'deposit',
                'amount' => $amount,
                'balance_after' => $newBalance,
                'description' => "Nạp tiền tự động qua Chuyển khoản thật Napas247 (#{$referenceCode} - {$content})",
                'payment_method' => 'vietqr_real',
                'status' => 'completed',
            ]);
        });

        Log::info("Payment Webhook: Đã cộng {$amount}đ vào ví User #{$user->id} ({$user->name})");

        return response()->json([
            'success' => true,
            'message' => 'Cộng tiền vào ví thành công',
            'user_id' => $user->id,
            'amount' => $amount,
            'new_balance' => (float) $user->wallet_balance,
        ]);
    }
}
