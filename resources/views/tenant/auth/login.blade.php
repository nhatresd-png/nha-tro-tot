<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - NhaTroTot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-primary: #159a9c;
            --brand-hover: #0d7f81;
            --brand-light: #e6f7f7;
            --dark-surface: #0f172a;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #f0fdfa 0%, #e2e8f0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .login-card {
            background: #ffffff;
            border-radius: 28px;
            box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.12), 0 0 1px rgba(15, 23, 42, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.8);
            overflow: hidden;
            width: 100%;
            max-width: 480px;
        }
        .login-header {
            background: linear-gradient(135deg, #159a9c 0%, #002333 100%);
            padding: 36px 32px 30px;
            color: #ffffff;
            text-align: center;
            position: relative;
        }
        .login-header::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 0;
            right: 0;
            height: 30px;
            background: #ffffff;
            border-radius: 28px 28px 0 0;
        }
        .logo-text {
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .logo-text span {
            color: #4df3e6;
        }
        .login-body {
            padding: 24px 36px 36px;
        }
        .form-floating > .form-control {
            border-radius: 14px;
            border: 1.5px solid #e2e8f0;
            padding-right: 48px;
            font-size: 0.95rem;
            height: calc(3.5rem + 2px);
        }
        .form-floating > .form-control:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 4px rgba(21, 154, 156, 0.15);
        }
        .password-toggle-btn {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #94a3b8;
            font-size: 1.2rem;
            cursor: pointer;
            z-index: 10;
            padding: 4px;
            transition: color 0.2s;
        }
        .password-toggle-btn:hover {
            color: var(--brand-primary);
        }
        .btn-brand-submit {
            background: linear-gradient(135deg, var(--brand-primary) 0%, var(--brand-hover) 100%);
            color: #ffffff;
            font-weight: 700;
            font-size: 1rem;
            padding: 14px;
            border-radius: 14px;
            border: none;
            box-shadow: 0 10px 20px -5px rgba(21, 154, 156, 0.35);
            transition: all 0.25s ease;
        }
        .btn-brand-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 25px -5px rgba(21, 154, 156, 0.45);
            color: #ffffff;
        }
        .demo-box {
            background: #f8fafc;
            border: 1.5px dashed #cbd5e1;
            border-radius: 18px;
            padding: 16px;
            margin-top: 24px;
        }
        .demo-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #334155;
            transition: all 0.2s;
        }
        .demo-pill:hover {
            border-color: var(--brand-primary);
            color: var(--brand-primary);
            background: var(--brand-light);
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <a href="{{ route('home') }}" class="text-decoration-none text-white d-inline-block mb-1">
                <div class="logo-text">NhaTro<span>Tot</span></div>
            </a>
            <p class="mb-0 opacity-75 small fw-semibold">Cổng Đăng Nhập Chung - Toàn Bộ Hệ Thống</p>
        </div>

        <div class="login-body">
            <div class="mb-3 text-center px-2 py-2 rounded-3" style="background: rgba(21, 154, 156, 0.08); border: 1px solid rgba(21, 154, 156, 0.2); font-size: 0.82rem; color: #0d7f81;">
                <i class="bi bi-shield-check me-1"></i> Quản trị viên, Chủ phòng trọ & Người thuê đều đăng nhập tại đây. Hệ thống tự động chuyển đúng quyền!
            </div>

            @if(session('success'))
                <div class="alert alert-success border-0 rounded-3 py-2 px-3 small d-flex align-items-center mb-3">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger border-0 rounded-3 py-2 px-3 small d-flex align-items-center mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form action="{{ route('tenant.login.store') }}" method="POST" id="loginForm">
                @csrf
                <input type="hidden" name="redirect_to" value="{{ $redirectTo ?? old('redirect_to', '') }}">

                <div class="form-floating mb-3">
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="loginEmail" name="email" value="{{ old('email') }}" placeholder="name@example.com" required autofocus>
                    <label for="loginEmail"><i class="bi bi-envelope me-1 text-muted"></i> Địa chỉ Email</label>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-floating mb-3 position-relative">
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="loginPassword" name="password" placeholder="Mật khẩu" required>
                    <label for="loginPassword"><i class="bi bi-lock me-1 text-muted"></i> Mật khẩu</label>
                    <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('loginPassword', this)" title="Ẩn/Hiện mật khẩu">
                        <i class="bi bi-eye"></i>
                    </button>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" value="1" id="rememberMe" checked>
                        <label class="form-check-label small text-muted user-select-none" for="rememberMe">
                            Ghi nhớ
                        </label>
                    </div>
                    <a href="{{ route('password.request') }}" class="small text-decoration-none fw-semibold" style="color: var(--brand-primary)">
                        Quên mật khẩu?
                    </a>
                </div>

                <button type="submit" class="btn btn-brand-submit w-100 mb-3">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Đăng nhập vào hệ thống
                </button>

                <div class="text-center small text-muted">
                    Chưa có tài khoản?
                    <a href="{{ route('tenant.register') }}" class="fw-bold text-decoration-none" style="color: var(--brand-primary)">
                        Đăng ký ngay <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </form>

            <!-- 3 CANONICAL TEST ACCOUNTS FOR EVALUATION -->
            <div class="demo-box">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-bold text-secondary">
                        <i class="bi bi-lightning-charge-fill text-warning me-1"></i> 3 Tài khoản mẫu chính thức:
                    </span>
                    <span class="badge bg-light text-muted border">1-Click Test</span>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="demo-pill" onclick="fillCredentials('admin@nhatrotot.test', 'password', '🛡️ Quản trị viên', 'Tự động vào Bảng Quản Trị (/admin)')">
                        <span>🛡️</span> Quản trị viên
                    </button>
                    <button type="button" class="demo-pill" onclick="fillCredentials('chutro@nhatrotot.test', 'password', '🏠 Chủ phòng trọ', 'Tự động vào Kênh Quản Lý (/landlord/posts)')">
                        <span>🏠</span> Chủ phòng trọ
                    </button>
                    <button type="button" class="demo-pill" onclick="fillCredentials('nguoithue@nhatrotot.test', 'password', '👤 Khách tìm phòng', 'Tự động về Trang chủ tìm phòng')">
                        <span>👤</span> Khách tìm phòng
                    </button>
                </div>
                <div id="demoHint" class="small text-success mt-2 fw-semibold" style="display: none;"></div>
            </div>

            <div class="text-center mt-3 pt-2 border-top">
                <a href="{{ route('home') }}" class="small text-secondary text-decoration-none fw-semibold">
                    <i class="bi bi-house-door me-1"></i> Quay về Trang chủ NhaTroTot
                </a>
            </div>
        </div>
    </div>

    <script>
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }

        function fillCredentials(email, password, roleName, destNote) {
            document.getElementById('loginEmail').value = email;
            document.getElementById('loginPassword').value = password;
            const hint = document.getElementById('demoHint');
            hint.innerHTML = `<i class="bi bi-check2-circle me-1"></i> Đã điền: <strong>${roleName}</strong> (${email})<br><span class="text-muted small">→ ${destNote}</span>`;
            hint.style.display = 'block';
            document.getElementById('loginPassword').focus();
        }
    </script>
</body>
</html>