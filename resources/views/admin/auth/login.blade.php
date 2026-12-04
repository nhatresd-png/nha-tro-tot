<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cổng Đăng Nhập Quản Trị - NhaTroTot</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .admin-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 440px;
            padding: 36px;
            color: #f8fafc;
        }
        .form-control {
            background: rgba(15, 23, 42, 0.6);
            border: 1.5px solid rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border-radius: 12px;
            padding: 12px 16px;
        }
        .form-control:focus {
            background: rgba(15, 23, 42, 0.8);
            border-color: #38bdf8;
            color: #ffffff;
            box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.2);
        }
        .btn-admin-submit {
            background: linear-gradient(135deg, #38bdf8 0%, #0284c7 100%);
            color: #ffffff;
            font-weight: 700;
            padding: 12px;
            border-radius: 12px;
            border: none;
            box-shadow: 0 10px 20px -5px rgba(2, 132, 199, 0.4);
            transition: all 0.2s;
        }
        .btn-admin-submit:hover {
            transform: translateY(-2px);
            color: #ffffff;
        }
        .quick-fill-btn {
            background: rgba(255, 255, 255, 0.08);
            border: 1px dashed rgba(255, 255, 255, 0.2);
            color: #94a3b8;
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .quick-fill-btn:hover {
            background: rgba(56, 189, 248, 0.15);
            border-color: #38bdf8;
            color: #38bdf8;
        }
    </style>
</head>
<body>
    <div class="admin-card">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-info bg-opacity-10 text-info rounded-circle mb-3" style="width: 56px; height: 56px;">
                <i class="bi bi-shield-lock-fill fs-2"></i>
            </div>
            <h3 class="fw-bold mb-1">NhaTro<span class="text-info">Tot</span> Admin</h3>
            <p class="text-secondary small mb-0">Hệ Thống Quản Trị & Kiểm Duyệt An Toàn</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success bg-success bg-opacity-15 border-success border-opacity-25 text-success-emphasis rounded-3 py-2 px-3 small mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                <span class="text-white">{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-25 text-danger rounded-3 py-2 px-3 small mb-3">
                <i class="bi bi-exclamation-octagon-fill me-1"></i> {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-25 text-danger rounded-3 py-2 px-3 small mb-3">
                <i class="bi bi-exclamation-octagon-fill me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        @auth
            <div class="alert alert-warning bg-warning bg-opacity-10 border-warning border-opacity-25 text-warning rounded-3 py-2 px-3 small mb-3 d-flex align-items-center justify-content-between">
                <div>
                    <i class="bi bi-person-circle me-1"></i> Đang đăng nhập: <strong>{{ Auth::user()->name }}</strong>
                </div>
                <a href="{{ route('admin.logout') }}" class="btn btn-sm btn-outline-warning py-0 px-2 text-decoration-none">Đăng xuất</a>
            </div>
        @endauth

        <form action="{{ route('admin.login.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small text-secondary fw-semibold">Email Quản Trị</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0 text-secondary" style="border-color: rgba(255,255,255,0.15)">
                        <i class="bi bi-person-fill"></i>
                    </span>
                    <input type="email" name="email" id="adminEmail" value="{{ old('email') }}" class="form-control border-start-0 ps-0" placeholder="admin@nhatrotot.test" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small text-secondary fw-semibold">Mật khẩu</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0 text-secondary" style="border-color: rgba(255,255,255,0.15)">
                        <i class="bi bi-key-fill"></i>
                    </span>
                    <input type="password" name="password" id="adminPassword" class="form-control border-start-0 ps-0" placeholder="••••••••" required>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember" checked>
                    <label class="form-check-label small text-secondary" for="remember">Ghi nhớ phiên</label>
                </div>
                <a href="{{ route('home') }}" class="small text-decoration-none text-secondary">Về trang chủ</a>
            </div>

            <button class="btn btn-admin-submit w-100 mb-3">
                <i class="bi bi-box-arrow-in-right me-1"></i> Đăng nhập Quản trị
            </button>

            <button type="button" class="quick-fill-btn w-100 text-center" onclick="fillAdmin()">
                ⚡ Điền nhanh tài khoản Admin Demo (1-Click)
            </button>
        </form>
    </div>

    <script>
        function fillAdmin() {
            document.getElementById('adminEmail').value = 'admin@nhatrotot.test';
            document.getElementById('adminPassword').value = 'password';
            document.getElementById('adminPassword').focus();
        }
    </script>
</body>
</html>