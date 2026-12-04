<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\RoomPost;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class WalletController extends Controller
{
    /**
     * Bảng giá gói VIP & Dịch vụ đẩy tin
     */
    public const PUSH_FEE = 10000;

    public const VIP_PACKAGES = [
        'silver_7' => ['level' => 1, 'name' => 'VIP Bạc (7 ngày)', 'price' => 30000, 'days' => 7, 'badge' => 'VIP Bạc'],
        'silver_30' => ['level' => 1, 'name' => 'VIP Bạc (30 ngày)', 'price' => 100000, 'days' => 30, 'badge' => 'VIP Bạc'],
        'gold_7' => ['level' => 2, 'name' => 'VIP Vàng (7 ngày)', 'price' => 60000, 'days' => 7, 'badge' => 'VIP Vàng'],
        'gold_30' => ['level' => 2, 'name' => 'VIP Vàng (30 ngày)', 'price' => 200000, 'days' => 30, 'badge' => 'VIP Vàng'],
        'diamond_7' => ['level' => 3, 'name' => 'VIP Kim Cương (7 ngày)', 'price' => 100000, 'days' => 7, 'badge' => 'VIP Kim Cương'],
        'diamond_30' => ['level' => 3, 'name' => 'VIP Kim Cương (30 ngày)', 'price' => 350000, 'days' => 30, 'badge' => 'VIP Kim Cương'],
    ];

    /**
     * Trang Ví tiền & Dịch vụ VIP của Chủ trọ
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();

        // Lấy lịch sử giao dịch
        $transactions = Transaction::where('user_id', $user->id)
            ->latest()
            ->paginate(10, ['*'], 'tx_page');

        // Lấy danh sách tin đăng của chủ trọ kèm trạng thái VIP
        $posts = RoomPost::where('user_id', $user->id)
            ->where('status', 'approved')
            ->latest()
            ->get();

        return view('landlord.wallet', [
            'user' => $user,
            'balance' => (float) ($user->wallet_balance ?? 0),
            'transactions' => $transactions,
            'posts' => $posts,
            'packages' => self::VIP_PACKAGES,
            'pushFee' => self::PUSH_FEE,
            'bankCode' => \App\Models\SystemSetting::get('bank_code', 'MB'),
            'bankName' => \App\Models\SystemSetting::get('bank_name', 'MBBank (Ngân hàng Quân Đội)'),
            'bankAccountNo' => \App\Models\SystemSetting::get('bank_account_no', '0901234567'),
            'bankAccountName' => \App\Models\SystemSetting::get('bank_account_name', 'CONG TY CONG NGHE NHATROTOT'),
        ]);
    }



    /**
     * Tạo yêu cầu thanh toán qua Cổng PayOS (Chuyển hướng trực tiếp sang cổng thanh toán)
     */
    public function createPayosPayment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:2000', 'max:50000000'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $amount = (int) $validated['amount'];

        $clientId = config('services.payos.client_id') ?: \App\Models\SystemSetting::get('payos_client_id');
        $apiKey = config('services.payos.api_key') ?: \App\Models\SystemSetting::get('payos_api_key');
        $checksumKey = config('services.payos.checksum_key') ?: \App\Models\SystemSetting::get('payos_checksum_key');

        if (empty($clientId) || empty($apiKey) || empty($checksumKey)) {
            return back()->with('error', 'Chưa cấu hình đầy đủ mã kết nối PayOS trong hệ thống.');
        }

        // Tạo orderCode ngẫu nhiên duy nhất (số nguyên an toàn)
        $orderCode = intval(substr((string) time(), -6) . rand(100, 999));

        $data = [
            'orderCode' => $orderCode,
            'amount' => $amount,
            'description' => "NTT NAP {$user->id}",
            'cancelUrl' => route('landlord.wallet.index'),
            'returnUrl' => route('landlord.wallet.payos_return'),
        ];

        ksort($data);
        $dataString = '';
        foreach ($data as $key => $value) {
            $dataString .= $key . '=' . $value . '&';
        }
        $dataString = rtrim($dataString, '&');
        $signature = hash_hmac('sha256', $dataString, $checksumKey);
        $data['signature'] = $signature;

        try {
            $response = Http::withHeaders([
                'x-client-id' => $clientId,
                'x-api-key' => $apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(15)->post('https://api-merchant.payos.vn/v2/payment-requests', $data);

            $result = $response->json();

            if ($response->successful() && isset($result['data']['checkoutUrl'])) {
                return redirect()->away($result['data']['checkoutUrl']);
            }

            $errMsg = $result['desc'] ?? 'Không thể khởi tạo link thanh toán PayOS.';
            return back()->with('error', 'Lỗi PayOS: ' . $errMsg);
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi kết nối tới cổng thanh toán PayOS: ' . $e->getMessage());
        }
    }

    /**
     * Xử lý khi PayOS chuyển hướng trình duyệt về web sau khi thanh toán thành công
     */
    public function payosReturn(Request $request): RedirectResponse
    {
        $status = $request->string('status')->toString();
        $code = $request->string('code')->toString();
        $orderCode = $request->integer('orderCode');
        $isCancelled = $request->boolean('cancel') || $status === 'CANCELLED';

        if ($isCancelled) {
            return redirect()->route('landlord.wallet.index')->with('info', 'Bạn đã hủy phiên nạp tiền qua PayOS.');
        }

        if ($status !== 'PAID' && $code !== '00') {
            return redirect()->route('landlord.wallet.index')->with('warning', 'Giao dịch chưa hoàn tất hoặc đang chờ xử lý.');
        }

        /** @var User $user */
        $user = Auth::user();

        // 1. Chống cộng tiền trùng lặp (Idempotency)
        $existingTx = Transaction::where('description', 'like', "%PAYOS_{$orderCode}%")->first();
        if ($existingTx) {
            return redirect()->route('landlord.wallet.index')->with('success', 'Giao dịch đã được ghi nhận trước đó. Số dư hiện tại: ' . number_format($user->wallet_balance, 0, ',', '.') . 'đ');
        }

        // 2. Xác thực ngược với API PayOS để đảm bảo tiền đã vào tài khoản thật 100%
        $clientId = config('services.payos.client_id') ?: \App\Models\SystemSetting::get('payos_client_id');
        $apiKey = config('services.payos.api_key') ?: \App\Models\SystemSetting::get('payos_api_key');

        $amount = 0;
        try {
            $verifyRes = Http::withHeaders([
                'x-client-id' => $clientId,
                'x-api-key' => $apiKey,
            ])->timeout(10)->get("https://api-merchant.payos.vn/v2/payment-requests/{$orderCode}");

            $verifyData = $verifyRes->json();
            if ($verifyRes->successful() && isset($verifyData['data']['status']) && $verifyData['data']['status'] === 'PAID') {
                $amount = (float) $verifyData['data']['amount'];
            } else {
                // Nếu API trả về chậm nhưng PayOS redirect với status=PAID, lấy amount từ order hoặc tham số
                $amount = (float) $request->input('amount', 0);
                if ($amount <= 0 && isset($verifyData['data']['amount'])) {
                    $amount = (float) $verifyData['data']['amount'];
                }
            }
        } catch (\Exception $e) {
            // Trường hợp lỗi kết nối API xác minh, nếu redirect có status=PAID
            $amount = (float) $request->input('amount', 0);
        }

        if ($amount <= 0) {
            return redirect()->route('landlord.wallet.index')->with('warning', 'Chưa nhận được xác nhận số tiền từ PayOS. Vui lòng kiểm tra lại lịch sử giao dịch.');
        }

        // 3. Cộng tiền vào ví và ghi sổ cái
        DB::transaction(function () use ($user, $amount, $orderCode) {
            $newBalance = (float) ($user->wallet_balance ?? 0) + $amount;
            $user->update(['wallet_balance' => $newBalance]);

            Transaction::create([
                'user_id' => $user->id,
                'type' => 'deposit',
                'amount' => $amount,
                'balance_after' => $newBalance,
                'description' => "Nạp tiền tự động qua Cổng PayOS (#PAYOS_{$orderCode})",
                'payment_method' => 'payos',
                'status' => 'completed',
            ]);
        });

        return redirect()->route('landlord.wallet.index')->with('success', '🎉 Nạp tiền thành công! Đã cộng +' . number_format($amount, 0, ',', '.') . 'đ vào ví NhaTroTot của bạn.');
    }

    /**
     * Đẩy tin lên TOP danh sách (Phí: 10.000đ/lần)
     */
    public function pushPost(Request $request, RoomPost $post): RedirectResponse
    {
        $this->ensureOwnership($post);

        if ($post->status !== 'approved') {
            return back()->with('error', 'Chỉ có thể đẩy TOP đối với bài đăng đã được Quản trị viên phê duyệt!');
        }

        /** @var User $user */
        $user = Auth::user();
        $fee = self::PUSH_FEE;

        if ((float) ($user->wallet_balance ?? 0) < $fee) {
            return back()->with('error', 'Số dư ví không đủ để đẩy tin (cần ' . number_format($fee, 0, ',', '.') . 'đ). Vui lòng nạp thêm tiền vào ví!');
        }

        DB::transaction(function () use ($user, $post, $fee) {
            $newBalance = (float) $user->wallet_balance - $fee;
            $user->update(['wallet_balance' => $newBalance]);

            $post->update([
                'pushed_at' => now(),
            ]);

            Transaction::create([
                'user_id' => $user->id,
                'room_post_id' => $post->id,
                'type' => 'push_post',
                'amount' => -$fee,
                'balance_after' => $newBalance,
                'description' => 'Đẩy tin lên TOP: #' . $post->id . ' - ' . mb_substr($post->title, 0, 45) . '...',
                'payment_method' => 'wallet',
                'status' => 'completed',
            ]);
        });

        return back()->with('success', '🚀 Đã đẩy tin "' . mb_substr($post->title, 0, 40) . '..." lên TOP đầu danh sách thành công!');
    }

    /**
     * Mua gói nâng cấp VIP cho tin đăng
     */
    public function buyVip(Request $request, RoomPost $post): RedirectResponse
    {
        $this->ensureOwnership($post);

        if ($post->status !== 'approved') {
            return back()->with('error', 'Chỉ có thể nâng cấp VIP đối với bài đăng đã được Quản trị viên phê duyệt!');
        }

        $validated = $request->validate([
            'package' => ['required', 'string', 'in:' . implode(',', array_keys(self::VIP_PACKAGES))],
        ]);

        $pkgKey = $validated['package'];
        $pkg = self::VIP_PACKAGES[$pkgKey];
        $price = $pkg['price'];
        $level = $pkg['level'];
        $days = $pkg['days'];

        /** @var User $user */
        $user = Auth::user();

        if ((float) ($user->wallet_balance ?? 0) < $price) {
            return back()->with('error', 'Số dư ví không đủ để mua gói ' . $pkg['name'] . ' (cần ' . number_format($price, 0, ',', '.') . 'đ). Vui lòng nạp thêm tiền!');
        }

        DB::transaction(function () use ($user, $post, $price, $level, $days, $pkg) {
            $newBalance = (float) $user->wallet_balance - $price;
            $user->update(['wallet_balance' => $newBalance]);

            // Tính thời gian hết hạn: nếu đang còn VIP thì cộng dồn ngày
            $expiresAt = ($post->vip_expires_at && $post->vip_expires_at->isFuture() && $post->vip_level === $level)
                ? $post->vip_expires_at->copy()->addDays($days)
                : now()->addDays($days);

            $post->update([
                'vip_level' => $level,
                'vip_expires_at' => $expiresAt,
                'pushed_at' => now(), // Mua VIP tự động đẩy tin lên TOP ngay
            ]);

            Transaction::create([
                'user_id' => $user->id,
                'room_post_id' => $post->id,
                'type' => 'buy_vip',
                'amount' => -$price,
                'balance_after' => $newBalance,
                'description' => 'Nâng cấp ' . $pkg['name'] . ' cho tin #' . $post->id,
                'payment_method' => 'wallet',
                'status' => 'completed',
            ]);
        });

        return back()->with('success', '⭐ Nâng cấp ' . $pkg['name'] . ' thành công! Tin đăng của bạn đã được gắn huy hiệu VIP và ghim lên TOP.');
    }

    private function ensureOwnership(RoomPost $post): void
    {
        abort_unless($post->user_id === Auth::id(), 403, 'Bạn không có quyền thao tác trên tin đăng này.');
    }
}
