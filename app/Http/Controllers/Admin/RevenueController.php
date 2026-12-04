<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomPost;
use App\Models\SystemSetting;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RevenueController extends Controller
{
    /**
     * Danh sách ngân hàng hỗ trợ VietQR tại Việt Nam
     */
    public const SUPPORTED_BANKS = [
        'MB' => 'MBBank - Ngân hàng Quân Đội',
        'VCB' => 'Vietcombank - Ngoại thương VN',
        'ICB' => 'VietinBank - Công thương VN',
        'BIDV' => 'BIDV - Đầu tư và Phát triển VN',
        'TCB' => 'Techcombank - Kỹ Thương VN',
        'ACB' => 'ACB - Á Châu',
        'VPB' => 'VPBank - Việt Nam Thịnh Vượng',
        'TPB' => 'TPBank - Tiên Phong',
        'STB' => 'Sacombank - Sài Gòn Thương Tín',
        'HDB' => 'HDBank - Phát triển TP.HCM',
        'VIB' => 'VIB - Quốc Tế',
        'MSB' => 'MSB - Hàng Hải',
        'SHB' => 'SHB - Sài Gòn Hà Nội',
        'OCB' => 'OCB - Phương Đông',
        'LPB' => 'LPBank - Bưu điện Liên Việt',
        'VBA' => 'Agribank - Nông nghiệp VN',
    ];

    /**
     * Báo cáo Doanh thu & Danh sách Giao dịch toàn hệ thống
     */
    public function index(Request $request): View
    {
        // 1. Thống kê tài chính
        $totalDeposited = (float) Transaction::where('type', 'deposit')->where('status', 'completed')->sum('amount');
        $totalVipRevenue = (float) abs(Transaction::where('type', 'buy_vip')->where('status', 'completed')->sum('amount'));
        $totalPushRevenue = (float) abs(Transaction::where('type', 'push_post')->where('status', 'completed')->sum('amount'));
        $totalCirculatingBalance = (float) User::sum('wallet_balance');

        // 2. Thống kê theo loại gói VIP
        $diamondVipCount = RoomPost::where('vip_level', 3)->where('status', 'approved')->count();
        $goldVipCount = RoomPost::where('vip_level', 2)->where('status', 'approved')->count();
        $silverVipCount = RoomPost::where('vip_level', 1)->where('status', 'approved')->count();

        // 3. Lọc danh sách giao dịch
        $query = Transaction::with(['user', 'roomPost'])->latest();

        if ($request->filled('type')) {
            $query->where('type', $request->string('type')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        $transactions = $query->paginate(15)->withQueryString();

        return view('admin.revenue.index', [
            'totalDeposited' => $totalDeposited,
            'totalVipRevenue' => $totalVipRevenue,
            'totalPushRevenue' => $totalPushRevenue,
            'totalCirculatingBalance' => $totalCirculatingBalance,
            'diamondVipCount' => $diamondVipCount,
            'goldVipCount' => $goldVipCount,
            'silverVipCount' => $silverVipCount,
            'transactions' => $transactions,
            'currentType' => $request->string('type')->toString(),
            'search' => $request->string('search')->toString(),
        ]);
    }

    /**
     * Trang Cấu hình Tài khoản Ngân hàng nhận tiền thật của Admin
     */
    public function bankSettings(): View
    {
        return view('admin.revenue.bank-settings', [
            'banks' => self::SUPPORTED_BANKS,
            'bankCode' => SystemSetting::get('bank_code', 'MB'),
            'bankName' => SystemSetting::get('bank_name', 'MBBank (Ngân hàng Quân Đội)'),
            'bankAccountNo' => SystemSetting::get('bank_account_no', '0901234567'),
            'bankAccountName' => SystemSetting::get('bank_account_name', 'CONG TY CONG NGHE NHATROTOT'),
            'webhookToken' => SystemSetting::get('sepay_webhook_token', 'nhatrotot_secret_token_2026'),
        ]);
    }

    /**
     * Cập nhật thông tin tài khoản ngân hàng nhận tiền thật
     */
    public function updateBankSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bank_code' => ['required', 'string'],
            'bank_account_no' => ['required', 'string', 'max:50'],
            'bank_account_name' => ['required', 'string', 'max:100'],
            'sepay_webhook_token' => ['nullable', 'string', 'max:100'],
        ]);

        $bankName = self::SUPPORTED_BANKS[$validated['bank_code']] ?? $validated['bank_code'];

        SystemSetting::set('bank_code', $validated['bank_code'], 'Mã ngân hàng nhận tiền');
        SystemSetting::set('bank_name', $bankName, 'Tên ngân hàng');
        SystemSetting::set('bank_account_no', trim($validated['bank_account_no']), 'Số tài khoản thật của Admin');
        SystemSetting::set('bank_account_name', mb_strtoupper(trim($validated['bank_account_name'])), 'Tên chủ tài khoản in hoa');
        
        if (!empty($validated['sepay_webhook_token'])) {
            SystemSetting::set('sepay_webhook_token', trim($validated['sepay_webhook_token']), 'Mã token webhook');
        }

        return back()->with('success', 'Cập nhật tài khoản ngân hàng nhận tiền thật thành công! Tất cả mã VietQR trên hệ thống đã được đồng bộ.');
    }
}
