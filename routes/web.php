<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\AuditController as AdminAuditController;
use App\Http\Controllers\AuthController as UserAuthController;
use App\Http\Controllers\Landlord\AuthController as LandlordAuthController;
use App\Http\Controllers\Landlord\PostController as LandlordPostController;
use App\Http\Controllers\Landlord\WalletController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\TimPhongController;
use App\Models\RoomPost;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $rooms = Schema::hasTable('room_posts')
        ? RoomPost::with(['category', 'user'])->where('status', 'approved')->where('availability', 'available')->prioritized()->take(8)->get()
        : collect();

    $hotRooms = Schema::hasTable('room_posts')
        ? RoomPost::with(['category', 'user'])->where('status', 'approved')->where('availability', 'available')->prioritized()->take(12)->get()
        : collect();

    $totalPosts = RoomPost::where('status', 'approved')->count();
    $availablePosts = RoomPost::where('status', 'approved')->where('availability', 'available')->count();
    $categories = \App\Models\Category::where('is_active', true)->orderBy('name')->get();
    $areasCount = RoomPost::where('status', 'approved')->whereNotNull('district')->where('district', '!=', '')->distinct()->count('district');
    if ($areasCount < 1) {
        $areasCount = 15;
    }

    $data = [
        'rooms' => $rooms,
        'hotRooms' => $hotRooms,
        'totalPosts' => $totalPosts,
        'availablePosts' => $availablePosts,
        'areasCount' => $areasCount,
        'categories' => $categories,
    ];

    return view('welcome', $data);
})->name('home');

Route::get('/demo-home', function () {
    $rooms = \Illuminate\Support\Facades\Schema::hasTable('room_posts')
        ? \App\Models\RoomPost::with(['category', 'user'])->where('status', 'approved')->where('availability', 'available')->latest()->take(8)->get()
        : collect();

    $totalPosts = \App\Models\RoomPost::where('status', 'approved')->count();
    $availablePosts = \App\Models\RoomPost::where('status', 'approved')->where('availability', 'available')->count();
    $categories = \App\Models\Category::where('is_active', true)->orderBy('name')->get();
    $areasCount = \App\Models\RoomPost::where('status', 'approved')->whereNotNull('district')->where('district', '!=', '')->distinct()->count('district');
    if ($areasCount < 1) {
        $areasCount = 15;
    }

    $data = [
        'rooms' => $rooms,
        'totalPosts' => $totalPosts,
        'availablePosts' => $availablePosts,
        'areasCount' => $areasCount,
        'categories' => $categories,
    ];

    return view('demo-home', $data);
})->name('demo.home');

Route::get('/demo-tags', function () {
    return view('demo-tags');
})->name('demo.tags');

Route::get('/tim-phong', [TimPhongController::class, 'index'])->name('tim-phong');
Route::get('/demo-tim-phong', [TimPhongController::class, 'demo'])->name('demo.tim-phong');
Route::get('/api/geocode', [TimPhongController::class, 'geocode'])->name('api.geocode');
Route::get('/api/reverse-geocode', [TimPhongController::class, 'reverseGeocode'])->name('api.reverse-geocode');
Route::get('/api/location/current', [TimPhongController::class, 'currentLocation'])->name('api.location.current');
Route::match(['get', 'post'], '/api/ai-search', [TimPhongController::class, 'aiSearch'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
    ->name('api.ai-search');
Route::get('/phong-tro/{post}', [TimPhongController::class, 'show'])->name('room.show');
Route::post('/phong-tro/{post}/report', [ReportController::class, 'store'])->name('room.report');

// Quản lý Phòng trọ Yêu thích (Lưu riêng theo từng tài khoản vào Database, hỗ trợ khách vãng lai)
Route::get('/yeu-thich', [\App\Http\Controllers\FavoriteController::class, 'index'])->name('yeu-thich');
Route::post('/api/favorites/toggle', [\App\Http\Controllers\FavoriteController::class, 'toggle'])->name('favorites.toggle');
Route::get('/api/favorites/ids', [\App\Http\Controllers\FavoriteController::class, 'getIds'])->name('favorites.ids');
Route::post('/api/favorites/sync', [\App\Http\Controllers\FavoriteController::class, 'sync'])->name('favorites.sync');

Route::view('/lien-he', 'lien-he')->name('lien-he');

// Tin nhắn nội bộ (In-app Messaging) - hỗ trợ cả Người thuê và Chủ trọ
Route::middleware('auth')->get('/tin-nhan', function () {
    if (Auth::user()->isLandlord()) {
        return view('landlord.messages');
    }
    return view('tin-nhan');
})->name('tin-nhan');

// Đăng nhập / Đăng ký Người thuê
Route::get('/dang-nhap', [UserAuthController::class, 'create'])->name('tenant.login');
Route::post('/dang-nhap', [UserAuthController::class, 'store'])->name('tenant.login.store');
Route::get('/dang-ky', [UserAuthController::class, 'register'])->name('tenant.register');
Route::post('/dang-ky', [UserAuthController::class, 'storeRegistration'])->name('tenant.register.store');
Route::get('/xac-thuc-dang-ky', [UserAuthController::class, 'showVerifyRegistrationOtp'])->name('tenant.register.verify');
Route::post('/xac-thuc-dang-ky', [UserAuthController::class, 'verifyRegistrationOtp'])->name('tenant.register.verify.submit');
Route::post('/xac-thuc-dang-ky/gui-lai', [UserAuthController::class, 'resendRegistrationOtp'])->name('tenant.register.resend_otp');
Route::redirect('/login', '/dang-nhap')->name('login');
Route::redirect('/register', '/dang-ky')->name('register');
Route::match(['get', 'post'], '/dang-xuat', [UserAuthController::class, 'destroy'])->name('logout');

// Quên mật khẩu & Đặt lại mật khẩu (Email / Phone OTP - Chuẩn 3 bước)
Route::get('/quen-mat-khau', [\App\Http\Controllers\ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
Route::post('/quen-mat-khau', [\App\Http\Controllers\ForgotPasswordController::class, 'sendOtp'])->name('password.send_otp');
Route::get('/xac-thuc-otp', [\App\Http\Controllers\ForgotPasswordController::class, 'showVerifyOtpForm'])->name('password.verify');
Route::post('/xac-thuc-otp', [\App\Http\Controllers\ForgotPasswordController::class, 'verifyOtp'])->name('password.verify.submit');
Route::post('/quen-mat-khau/gui-lai', [\App\Http\Controllers\ForgotPasswordController::class, 'resendOtp'])->name('password.resend_otp');
Route::get('/dat-lai-mat-khau', [\App\Http\Controllers\ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/dat-lai-mat-khau', [\App\Http\Controllers\ForgotPasswordController::class, 'resetPassword'])->name('password.update');

// Đăng nhập / Đăng ký Chủ trọ
Route::prefix('landlord')->name('landlord.')->group(function () {
    Route::get('/login', [LandlordAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [LandlordAuthController::class, 'login'])->name('login.store');
    Route::get('/register', [LandlordAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [LandlordAuthController::class, 'register'])->name('register.store');
    Route::match(['get', 'post'], '/logout', [LandlordAuthController::class, 'logout'])->name('logout');
});

// Trang Quản lý Chủ trọ
Route::middleware('landlord')->prefix('landlord')->name('landlord.')->group(function () {
    Route::get('/', fn () => redirect()->route('landlord.posts.index'))->name('dashboard');
    Route::resource('posts', LandlordPostController::class)->except(['show']);
    Route::post('/posts/{post}/availability', [LandlordPostController::class, 'updateAvailability'])->name('posts.availability');
    Route::post('/posts/{post}/push', [WalletController::class, 'pushPost'])->name('posts.push');
    Route::post('/posts/{post}/buy-vip', [WalletController::class, 'buyVip'])->name('posts.buy_vip');
    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::post('/wallet/payos-create', [WalletController::class, 'createPayosPayment'])->name('wallet.payos_create');
    Route::get('/wallet/payos-return', [WalletController::class, 'payosReturn'])->name('wallet.payos_return');
    Route::view('/tin-nhan', 'landlord.messages')->name('messages');
    Route::get('/kham-pha', function () {
        $rooms = \App\Models\RoomPost::with(['category', 'user'])->where('status', 'approved')->where('availability', 'available')->latest()->get();
        return view('landlord.home', ['rooms' => $rooms]);
    })->name('explore');
});

// Admin Login, Logout & Trang Quản trị
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.store');
Route::match(['get', 'post'], '/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/moderation', [PostController::class, 'moderation'])->name('moderation');
    Route::resource('posts', PostController::class);
    Route::post('/posts/{post}/status', [PostController::class, 'status'])->name('posts.status');
    Route::resource('categories', CategoryController::class)->except(['show', 'create']);
    Route::resource('users', UserController::class)->only(['index']);
    Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

    // Quản lý Báo cáo & Kiểm duyệt Tin giả
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/{report}/resolve', [AdminReportController::class, 'resolve'])->name('reports.resolve');

    // Nhật ký Giám sát Tin nhắn & Chống giao dịch ngoài nền tảng (Audit Trail)
    Route::get('/audit', [AdminAuditController::class, 'index'])->name('audit.index');

    // Báo cáo Doanh thu & Cấu hình Ngân hàng nhận tiền thật
    Route::get('/revenue', [\App\Http\Controllers\Admin\RevenueController::class, 'index'])->name('revenue.index');
    Route::get('/revenue/bank-settings', [\App\Http\Controllers\Admin\RevenueController::class, 'bankSettings'])->name('revenue.bank_settings');
    Route::post('/revenue/bank-settings', [\App\Http\Controllers\Admin\RevenueController::class, 'updateBankSettings'])->name('revenue.bank_settings.update');
});

// API Webhook nhận tiền chuyển khoản thật (SePay / PayOS / Casso)
Route::post('/api/payment/webhook', [\App\Http\Controllers\PaymentWebhookController::class, 'handle'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
    ->name('api.payment.webhook');

// API Hệ thống Nhắn tin Nội bộ (In-app Messaging)
Route::middleware('auth')->prefix('api/chat')->name('chat.')->group(function () {
    Route::get('/conversations', [ChatController::class, 'getConversations'])->name('conversations');
    Route::get('/conversations/{conversation}/messages', [ChatController::class, 'getMessages'])->name('messages');
    Route::post('/start/{post}', [ChatController::class, 'startWithPost'])->name('start');
    Route::post('/send', [ChatController::class, 'sendMessage'])->name('send');
});
