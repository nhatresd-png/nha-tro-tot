<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\OtpService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class ForgotPasswordController extends Controller
{
    /**
     * Hiển thị giao diện Quên mật khẩu
     */
    public function showForgotForm(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Xử lý gửi OTP qua Email hoặc Số điện thoại
     */
    public function sendOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'account' => ['required', 'string'],
        ], [
            'account.required' => 'Vui lòng nhập địa chỉ Email hoặc Số điện thoại đã đăng ký.',
        ]);

        $account = trim($request->input('account'));

        // Kiểm tra xem là Email hay Số điện thoại
        $isEmail = filter_var($account, FILTER_VALIDATE_EMAIL);
        $user = $isEmail
            ? User::where('email', $account)->first()
            : User::where('phone', $account)->first();

        if (! $user) {
            return back()->withInput()->withErrors([
                'account' => 'Không tìm thấy tài khoản nào khớp với Email hoặc Số điện thoại này.',
            ]);
        }

        // Tạo mã OTP ngẫu nhiên 6 chữ số
        $otp = OtpService::generateOtp();

        // Lưu vào bảng password_reset_tokens
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($otp),
                'created_at' => now(),
            ]
        );

        // Gửi qua Gmail bằng OtpService
        OtpService::sendPasswordResetOtp($user->email, $user->name, $otp);

        $methodText = $isEmail ? "Email ({$user->email})" : "Số điện thoại ({$user->phone})";
        session()->put('reset_email', $user->email);
        session()->put('reset_account', $account);

        return redirect()->route('password.verify')->with('success', "Mã OTP đã được gửi thành công đến {$methodText}!");
    }

    /**
     * Hiển thị giao diện Nhập mã OTP xác thực
     */
    public function showVerifyOtpForm(Request $request): View|RedirectResponse
    {
        $email = session('reset_email') ?? $request->query('email');
        if (! $email) {
            return redirect()->route('password.request')->with('error', 'Vui lòng nhập Email hoặc SĐT để nhận mã OTP.');
        }

        return view('auth.verify-otp', [
            'email' => $email,
        ]);
    }

    /**
     * Xử lý xác thực mã OTP quên mật khẩu
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ], [
            'otp.required' => 'Vui lòng nhập mã OTP 6 số.',
            'otp.size' => 'Mã OTP phải gồm đúng 6 chữ số.',
        ]);

        $email = session('reset_email') ?? $request->input('email');
        if (! $email) {
            return redirect()->route('password.request')->with('error', 'Phiên đặt lại mật khẩu đã hết hạn.');
        }

        $otp = trim($request->input('otp'));
        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $record) {
            return back()->withInput()->withErrors(['otp' => 'Yêu cầu không hợp lệ hoặc đã hết hạn.']);
        }

        // Kiểm tra thời hạn 15 phút
        if (now()->diffInMinutes($record->created_at) > 15) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return redirect()->route('password.request')->with('error', 'Mã OTP đã hết hiệu lực (quá 15 phút). Vui lòng yêu cầu mã mới.');
        }

        // Kiểm tra mã OTP
        if (! Hash::check($otp, $record->token)) {
            return back()->withInput()->withErrors(['otp' => 'Mã OTP không chính xác. Vui lòng kiểm tra lại.']);
        }

        // Đánh dấu đã xác thực OTP thành công (giống ShopCaCanh $_SESSION['otp_verified'] = true)
        session()->put('password_reset_verified', true);
        session()->put('reset_email', $email);

        return redirect()->route('password.reset')->with('success', 'Xác thực mã OTP thành công! Vui lòng thiết lập mật khẩu mới.');
    }

    /**
     * Gửi lại mã OTP đặt lại mật khẩu
     */
    public function resendOtp(Request $request): RedirectResponse
    {
        $email = $request->input('email') ?? session('reset_email');
        if (! $email) {
            return redirect()->route('password.request')->with('error', 'Vui lòng nhập Email hoặc SĐT để nhận mã OTP.');
        }

        $user = User::where('email', $email)->first();
        if (! $user) {
            return redirect()->route('password.request')->withErrors(['account' => 'Không tìm thấy tài khoản với email này.']);
        }

        $otp = OtpService::generateOtp();

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($otp),
                'created_at' => now(),
            ]
        );

        OtpService::sendPasswordResetOtp($user->email, $user->name, $otp);

        session()->put('reset_email', $user->email);

        return back()->with('success', "Mã OTP mới đã được gửi lại vào email {$user->email}!");
    }

    /**
     * Hiển thị giao diện Đặt mật khẩu mới (sau khi đã xác thực OTP thành công)
     */
    public function showResetForm(Request $request): View|RedirectResponse
    {
        $email = session('reset_email') ?? $request->query('email');
        $isVerified = session('password_reset_verified', false);

        if (! $email) {
            return redirect()->route('password.request')->with('error', 'Vui lòng nhập Email hoặc SĐT để nhận mã OTP trước.');
        }

        // Nếu chưa qua bước xác thực OTP, quay về trang nhập OTP
        if (! $isVerified) {
            return redirect()->route('password.verify');
        }

        return view('auth.reset-password', [
            'email' => $email,
        ]);
    }

    /**
     * Xử lý Cập nhật mật khẩu mới
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $email = session('reset_email') ?? $request->input('email');
        $isVerified = session('password_reset_verified', false);

        $rules = [
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];

        // Nếu form có gửi kèm OTP trực tiếp
        if (! $isVerified) {
            $rules['otp'] = ['required', 'string', 'size:6'];
        }

        $request->validate($rules, [
            'otp.required' => 'Vui lòng nhập mã OTP 6 số.',
            'otp.size' => 'Mã OTP phải đúng 6 chữ số.',
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.min' => 'Mật khẩu mới tối thiểu 8 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
        ]);

        if (! $isVerified) {
            $otp = trim($request->input('otp'));
            $record = DB::table('password_reset_tokens')->where('email', $email)->first();
            if (! $record || ! Hash::check($otp, $record->token)) {
                return back()->withInput()->withErrors(['otp' => 'Mã OTP không chính xác hoặc đã hết hạn.']);
            }
        }

        // Cập nhật mật khẩu mới
        $user = User::where('email', $email)->first();
        if (! $user) {
            return redirect()->route('password.request')->withErrors(['account' => 'Tài khoản không tồn tại.']);
        }

        $user->password = Hash::make($request->input('password'));
        $user->save();

        // Xóa token sau khi dùng thành công
        DB::table('password_reset_tokens')->where('email', $email)->delete();
        session()->forget(['password_reset_verified', 'reset_email', 'reset_account']);

        // Tự động đăng nhập
        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('role', $user->role);
        if ($user->isAdmin()) {
            $request->session()->put('admin_id', $user->id);
            return redirect()->route('admin.dashboard')->with('success', 'Đặt lại mật khẩu thành công! Chào mừng Quản trị viên.');
        }

        if ($user->isLandlord()) {
            return redirect()->route('landlord.posts.index')->with('success', 'Đặt lại mật khẩu thành công! Chào mừng Chủ trọ.');
        }

        return redirect()->route('home')->with('success', 'Đặt lại mật khẩu thành công! Chào mừng bạn trở lại NhaTroTot.');
    }
}