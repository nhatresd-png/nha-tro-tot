<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\OtpService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            if ($user->isLandlord()) {
                return redirect()->route('landlord.posts.index');
            }
            return redirect()->route('home');
        }

        return view('tenant.auth.login', [
            'selectedRole' => $request->query('role', 'tenant'),
            'redirectTo' => $request->query('redirect', ''),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
            'redirect_to' => ['nullable', 'string'],
        ], [
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.email' => 'Địa chỉ email không đúng định dạng (ví dụ: name@gmail.com).',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $remember = $request->boolean('remember');

        // Tìm user theo email để kiểm tra trạng thái trước
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'Email hoặc mật khẩu không chính xác.']);
        }

        if (! $user->is_active) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ ban quản trị.']);
        }

        Auth::login($user, $remember);
        $request->session()->regenerate();
        $request->session()->put('role', $user->role ?? ($user->is_admin ? 'admin' : 'tenant'));

        if ($user->isAdmin()) {
            $request->session()->put('admin_id', $user->id);
        }

        // Tự động điều hướng thông minh theo vai trò
        if ($request->filled('redirect_to') && ! str_contains($request->input('redirect_to'), 'dang-nhap') && ! str_contains($request->input('redirect_to'), 'login')) {
            $target = $request->input('redirect_to');
            // Kiểm tra tính tương thích quyền hạn với URL đích
            if (str_contains($target, 'admin') && ! $user->isAdmin()) {
                // Không có quyền admin -> bỏ qua để chuyển hướng theo vai trò thực tế
            } elseif (str_contains($target, 'landlord') && ! $user->isLandlord() && ! $user->isAdmin()) {
                // Không có quyền landlord -> bỏ qua để chuyển hướng theo vai trò thực tế
            } else {
                return redirect($target)->with('success', "Đăng nhập thành công! Chào mừng {$user->name}.");
            }
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('success', "Đăng nhập Quản trị viên thành công. Chào mừng {$user->name}!");
        }

        if ($user->isLandlord()) {
            return redirect()->route('landlord.posts.index')->with('success', "Đăng nhập Kênh Chủ trọ thành công. Chào mừng {$user->name}!");
        }

        return redirect()->intended(route('home'))->with('success', "Đăng nhập thành công. Chào mừng {$user->name} đến với NhaTroTot!");
    }

    public function register(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('tenant.auth.register', [
            'selectedRole' => $request->query('role', 'tenant'),
        ]);
    }

    public function storeRegistration(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class)],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['nullable', 'string', Rule::in(['tenant', 'landlord'])],
        ], [
            'name.required' => 'Vui lòng nhập họ và tên của bạn.',
            'name.string' => 'Họ và tên không hợp lệ.',
            'name.max' => 'Họ và tên không được vượt quá 255 ký tự.',
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.email' => 'Địa chỉ email không đúng định dạng (ví dụ: name@gmail.com).',
            'email.max' => 'Địa chỉ email không được vượt quá 255 ký tự.',
            'email.unique' => 'Địa chỉ email này đã được sử dụng. Vui lòng chọn email khác hoặc đăng nhập.',
            'phone.max' => 'Số điện thoại không được vượt quá 20 ký tự.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải chứa tối thiểu 8 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không trùng khớp. Vui lòng kiểm tra lại.',
            'role.in' => 'Vai trò tài khoản không hợp lệ (Người thuê hoặc Chủ phòng trọ).',
        ]);

        $role = $data['role'] ?? 'tenant';
        $otp = OtpService::generateOtp();

        // Lưu thông tin đăng ký chờ xác thực vào Session
        $request->session()->put('pending_registration', [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role' => $role,
            'password' => Hash::make($data['password']),
            'otp' => $otp,
            'otp_created_at' => now()->timestamp,
        ]);

        // Gửi mã OTP xác thực qua Gmail
        OtpService::sendRegistrationOtp($data['email'], $data['name'], $otp);

        return redirect()->route('tenant.register.verify')
            ->with('success', "Mã xác thực OTP đã được gửi đến email {$data['email']}. Vui lòng kiểm tra hộp thư để hoàn tất đăng ký.");
    }

    /**
     * Hiển thị màn hình nhập mã OTP xác thực đăng ký
     */
    public function showVerifyRegistrationOtp(Request $request): View|RedirectResponse
    {
        $pending = $request->session()->get('pending_registration');
        if (! $pending) {
            return redirect()->route('tenant.register')->with('error', 'Phiên đăng ký đã kết thúc. Vui lòng thực hiện đăng ký lại.');
        }

        return view('tenant.auth.verify-otp', [
            'email' => $pending['email'],
        ]);
    }

    /**
     * Xử lý xác thực mã OTP đăng ký
     */
    public function verifyRegistrationOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ], [
            'otp.required' => 'Vui lòng nhập mã xác thực OTP 6 số.',
            'otp.size' => 'Mã xác thực OTP phải gồm đúng 6 chữ số.',
        ]);

        $pending = $request->session()->get('pending_registration');
        if (! $pending) {
            return redirect()->route('tenant.register')->with('error', 'Phiên đăng ký đã hết hạn. Vui lòng thử đăng ký lại.');
        }

        // Kiểm tra thời hạn 15 phút (900 giây)
        if (now()->timestamp - ($pending['otp_created_at'] ?? 0) > 900) {
            return back()->withInput()->with('error', 'Mã xác thực OTP đã hết hạn (quá 15 phút). Vui lòng nhấn "Gửi lại mã OTP".');
        }

        $inputOtp = trim($request->input('otp'));
        if ($inputOtp !== (string) $pending['otp']) {
            return back()->withInput()->withErrors(['otp' => 'Mã xác thực OTP không chính xác. Vui lòng kiểm tra lại.']);
        }

        // Tạo tài khoản User chính thức trong CSDL với trạng thái email đã xác thực
        $user = User::create([
            'name' => $pending['name'],
            'email' => $pending['email'],
            'phone' => $pending['phone'],
            'role' => $pending['role'],
            'password' => $pending['password'],
            'email_verified_at' => now(),
            'is_active' => true,
            'is_admin' => false,
            'reputation_score' => 100,
            'violation_count' => 0,
        ]);

        $request->session()->forget('pending_registration');

        // Tự động đăng nhập
        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('role', $user->role);

        if ($user->isLandlord()) {
            return redirect()->route('landlord.posts.index')->with('success', 'Xác thực tài khoản Chủ trọ thành công! Chào mừng bạn đến với NhaTroTot.');
        }

        return redirect()->route('home')->with('success', 'Xác thực email và tạo tài khoản thành công! Chào mừng bạn đến với NhaTroTot.');
    }

    /**
     * Gửi lại mã OTP xác thực đăng ký
     */
    public function resendRegistrationOtp(Request $request): RedirectResponse
    {
        $pending = $request->session()->get('pending_registration');
        if (! $pending) {
            return redirect()->route('tenant.register')->with('error', 'Phiên đăng ký đã hết hạn. Vui lòng thực hiện đăng ký lại.');
        }

        $newOtp = OtpService::generateOtp();
        $pending['otp'] = $newOtp;
        $pending['otp_created_at'] = now()->timestamp;
        $request->session()->put('pending_registration', $pending);

        OtpService::sendRegistrationOtp($pending['email'], $pending['name'], $newOtp);

        return back()->with('success', "Mã xác thực OTP mới đã được gửi lại vào email {$pending['email']}.");
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->forget(['admin_id', 'role']);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Flash cờ dọn dẹp sạch sẽ danh sách phòng yêu thích lưu tạm trên trình duyệt
        $request->session()->flash('purge_favorites', true);

        // Nếu request có chỉ định chuyển hướng và không phải trang admin/landlord cần auth
        if ($request->filled('redirect_to')) {
            $target = $request->input('redirect_to');
            if (! str_contains($target, 'admin') && ! str_contains($target, 'landlord')) {
                return redirect($target)->with('success', 'Bạn đã đăng xuất khỏi hệ thống thành công.');
            }
        }

        return redirect()->route('tenant.login')->with('success', 'Đã đăng xuất thành công khỏi hệ thống. Bạn có thể đăng nhập tài khoản khác bên dưới.');
    }
}